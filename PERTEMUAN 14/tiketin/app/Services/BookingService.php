<?php

namespace App\Services;

/**
 * Logika bisnis booking, stok, pembayaran, dan penerbitan e-ticket.
 * Semua perubahan stok memakai DB transaction + SELECT ... FOR UPDATE (anti overselling).
 */
class BookingService
{
    public const ADMIN_FEE   = 5000;
    public const PAY_MINUTES = 15;

    private function fail($db, string $msg): array
    {
        $db->transRollback();

        return ['ok' => false, 'message' => $msg];
    }

    public function create(int $userId, int $ticketCategoryId, int $qty, string $buyerName, string $buyerEmail): array
    {
        $this->releaseExpired();
        $db = db_connect();
        $db->transBegin();

        try {
            $tc = $db->query('SELECT * FROM ticket_categories WHERE id = ? FOR UPDATE', [$ticketCategoryId])->getRowArray();
            if (! $tc || $tc['status'] !== 'active') {
                return $this->fail($db, 'Kategori tiket tidak tersedia.');
            }
            $event = $db->table('events')->where('id', $tc['event_id'])->get()->getRowArray();
            if (! $event || $event['status'] !== 'published') {
                return $this->fail($db, 'Acara tidak tersedia.');
            }
            $now = date('Y-m-d H:i:s');
            if ($tc['sale_start'] && $now < $tc['sale_start']) {
                return $this->fail($db, 'Penjualan tiket belum dibuka.');
            }
            if ($tc['sale_end'] && $now > $tc['sale_end']) {
                return $this->fail($db, 'Penjualan tiket sudah ditutup.');
            }
            if ($qty < 1 || $qty > (int) $tc['max_per_order']) {
                return $this->fail($db, 'Jumlah tiket harus 1 sampai ' . $tc['max_per_order'] . '.');
            }
            $available = (int) $tc['quota'] - (int) $tc['reserved_qty'] - (int) $tc['sold_qty'];
            if ($qty > $available) {
                return $this->fail($db, 'Stok tidak mencukupi. Sisa tiket: ' . max($available, 0) . '.');
            }

            $db->query('UPDATE ticket_categories SET reserved_qty = reserved_qty + ? WHERE id = ?', [$qty, $ticketCategoryId]);

            $subtotal = (float) $tc['price'] * $qty;
            $total    = $subtotal + self::ADMIN_FEE;
            $code     = 'TKT-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));

            $db->table('bookings')->insert([
                'booking_code' => $code, 'user_id' => $userId, 'event_id' => $tc['event_id'],
                'buyer_name' => $buyerName, 'buyer_email' => $buyerEmail,
                'subtotal' => $subtotal, 'admin_fee' => self::ADMIN_FEE, 'discount' => 0, 'total_amount' => $total,
                'status' => 'pending', 'expired_at' => date('Y-m-d H:i:s', time() + self::PAY_MINUTES * 60),
                'created_at' => $now, 'updated_at' => $now,
            ]);
            $bookingId = $db->insertID();

            $db->table('booking_items')->insert([
                'booking_id' => $bookingId, 'ticket_category_id' => $ticketCategoryId,
                'quantity' => $qty, 'unit_price' => $tc['price'], 'subtotal' => $subtotal,
            ]);

            if ($db->transStatus() === false) {
                return $this->fail($db, 'Gagal menyimpan booking.');
            }
            $db->transCommit();

            return ['ok' => true, 'code' => $code];
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Booking error: ' . $e->getMessage());

            return ['ok' => false, 'message' => 'Terjadi kesalahan sistem.'];
        }
    }

    /** Batalkan booking pending yang lewat batas waktu & kembalikan stok. */
    public function releaseExpired(): void
    {
        $db  = db_connect();
        $ids = $db->table('bookings')->select('id')->where('status', 'pending')
            ->where('expired_at <', date('Y-m-d H:i:s'))->get()->getResultArray();
        foreach ($ids as $r) {
            $this->expireOne((int) $r['id']);
        }
    }

    private function expireOne(int $bookingId): void
    {
        $db = db_connect();
        $db->transBegin();
        try {
            $b = $db->query('SELECT * FROM bookings WHERE id = ? FOR UPDATE', [$bookingId])->getRowArray();
            if (! $b || $b['status'] !== 'pending') {
                $db->transRollback();

                return;
            }
            foreach ($db->table('booking_items')->where('booking_id', $bookingId)->get()->getResultArray() as $it) {
                $db->query('UPDATE ticket_categories SET reserved_qty = GREATEST(reserved_qty - ?, 0) WHERE id = ?',
                    [$it['quantity'], $it['ticket_category_id']]);
            }
            $db->table('bookings')->where('id', $bookingId)->update(['status' => 'expired', 'updated_at' => date('Y-m-d H:i:s')]);
            $db->table('payments')->where('booking_id', $bookingId)->where('payment_status', 'pending')->update(['payment_status' => 'expired']);
            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Expire error: ' . $e->getMessage());
        }
    }

    /**
     * Tandai booking lunas: reserved -> sold, catat payment, terbitkan e-ticket.
     * Idempotent: dipanggil dua kali tidak menerbitkan tiket ganda.
     */
    public function markPaid(int $bookingId, string $method, ?string $reference = null, ?float $amount = null): array
    {
        $db = db_connect();
        $db->transBegin();

        try {
            $b = $db->query('SELECT * FROM bookings WHERE id = ? FOR UPDATE', [$bookingId])->getRowArray();
            if (! $b) {
                return $this->fail($db, 'Booking tidak ditemukan.');
            }
            if ($b['status'] === 'paid') {
                $db->transRollback();

                return ['ok' => true, 'message' => 'Sudah dibayar sebelumnya.', 'duplicate' => true];
            }
            if ($b['status'] !== 'pending') {
                return $this->fail($db, 'Booking sudah ' . $b['status'] . '.');
            }
            if ($amount !== null && (float) $b['total_amount'] !== $amount) {
                return $this->fail($db, 'Nominal pembayaran tidak sesuai.');
            }

            $now = date('Y-m-d H:i:s');
            $pay = null;
            if ($reference) {
                $pay = $db->table('payments')->where('payment_reference', $reference)->where('booking_id', $bookingId)->get()->getRowArray();
            }
            if ($pay) {
                $db->table('payments')->where('id', $pay['id'])->update(['payment_status' => 'paid', 'paid_at' => $now, 'payment_method' => $method]);
            } else {
                $db->table('payments')->insert([
                    'booking_id' => $bookingId, 'payment_reference' => $reference ?: 'PAY-' . strtoupper(bin2hex(random_bytes(5))),
                    'payment_method' => $method, 'amount' => $b['total_amount'], 'payment_status' => 'paid',
                    'paid_at' => $now, 'created_at' => $now,
                ]);
            }

            foreach ($db->table('booking_items')->where('booking_id', $bookingId)->get()->getResultArray() as $it) {
                $db->query('UPDATE ticket_categories SET reserved_qty = GREATEST(reserved_qty - ?, 0), sold_qty = sold_qty + ? WHERE id = ?',
                    [$it['quantity'], $it['quantity'], $it['ticket_category_id']]);
                for ($i = 0; $i < (int) $it['quantity']; $i++) {
                    $db->table('e_tickets')->insert([
                        'booking_item_id' => $it['id'], 'ticket_code' => 'ETK-' . strtoupper(bin2hex(random_bytes(4))),
                        'attendee_name' => $b['buyer_name'], 'attendee_email' => $b['buyer_email'],
                        'qr_token' => bin2hex(random_bytes(16)), 'status' => 'valid', 'issued_at' => $now,
                    ]);
                }
            }
            $db->table('bookings')->where('id', $bookingId)->update(['status' => 'paid', 'updated_at' => $now]);

            if ($db->transStatus() === false) {
                return $this->fail($db, 'Gagal memproses pembayaran.');
            }
            $db->transCommit();

            return ['ok' => true, 'message' => 'Pembayaran berhasil. E-ticket diterbitkan.'];
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Pay error: ' . $e->getMessage());

            return ['ok' => false, 'message' => 'Terjadi kesalahan sistem.'];
        }
    }

    public function createPendingPayment(int $bookingId, string $method, float $amount): string
    {
        $ref = 'PAY-' . strtoupper(bin2hex(random_bytes(5)));
        db_connect()->table('payments')->insert([
            'booking_id' => $bookingId, 'payment_reference' => $ref, 'payment_method' => $method,
            'amount' => $amount, 'payment_status' => 'pending', 'created_at' => date('Y-m-d H:i:s'),
        ]);

        return $ref;
    }
}
