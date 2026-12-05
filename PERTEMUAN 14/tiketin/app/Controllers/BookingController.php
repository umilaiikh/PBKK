<?php

namespace App\Controllers;

use App\Services\BookingService;

class BookingController extends TiketController
{
    private function mine(string $code): array
    {
        $b = db_connect()->table('bookings b')->select('b.*, e.event_name, e.slug, e.event_date, e.venue')
            ->join('events e', 'e.id = b.event_id')
            ->where('b.booking_code', $code)->where('b.user_id', session('user_id'))->get()->getRowArray();
        if (! $b) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return $b;
    }

    public function index()
    {
        (new BookingService())->releaseExpired();
        $rows = db_connect()->table('bookings b')->select('b.*, e.event_name')->join('events e', 'e.id = b.event_id')
            ->where('b.user_id', session('user_id'))->orderBy('b.id', 'DESC')->get()->getResultArray();

        return view('customer/bookings', ['title' => 'Riwayat Pemesanan', 'bookings' => $rows]);
    }

    public function store()
    {
        $rules = [
            'ticket_category_id' => 'required|is_natural_no_zero',
            'quantity'           => 'required|is_natural_no_zero',
            'buyer_name'         => 'required|min_length[3]|max_length[100]',
            'buyer_email'        => 'required|valid_email',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $res = (new BookingService())->create(
            (int) session('user_id'),
            (int) $this->request->getPost('ticket_category_id'),
            (int) $this->request->getPost('quantity'),
            (string) $this->request->getPost('buyer_name'),
            (string) $this->request->getPost('buyer_email')
        );
        if (! $res['ok']) {
            return redirect()->back()->withInput()->with('error', $res['message']);
        }

        return redirect()->to('/customer/bookings/' . $res['code'])->with('success', 'Booking dibuat. Selesaikan pembayaran sebelum batas waktu.');
    }

    public function show(string $code)
    {
        (new BookingService())->releaseExpired();
        $b     = $this->mine($code);
        $db    = db_connect();
        $items = $db->table('booking_items i')->select('i.*, t.ticket_name')->join('ticket_categories t', 't.id = i.ticket_category_id')
            ->where('i.booking_id', $b['id'])->get()->getResultArray();
        $pays  = $db->table('payments')->where('booking_id', $b['id'])->orderBy('id', 'DESC')->get()->getResultArray();

        return view('customer/booking_detail', ['title' => 'Booking ' . $code, 'b' => $b, 'items' => $items, 'payments' => $pays]);
    }

    /**
     * Pembayaran. Mode SIMULASI (sandbox): pembayaran langsung dianggap sukses.
     * Untuk gateway asli (Midtrans/Xendit), buat transaksi di gateway lalu biarkan
     * PaymentController::webhook yang memanggil markPaid().
     */
    public function pay(string $code)
    {
        $b      = $this->mine($code);
        $method = (string) $this->request->getPost('payment_method');
        if (! in_array($method, ['Virtual Account', 'QRIS', 'E-Wallet', 'Transfer Bank'], true)) {
            return redirect()->back()->with('error', 'Pilih metode pembayaran.');
        }
        if ($b['status'] !== 'pending') {
            return redirect()->back()->with('error', 'Booking tidak dapat dibayar (status: ' . $b['status'] . ').');
        }
        $svc = new BookingService();
        $ref = $svc->createPendingPayment((int) $b['id'], $method, (float) $b['total_amount']);
        $res = $svc->markPaid((int) $b['id'], $method, $ref, (float) $b['total_amount']);

        return redirect()->to('/customer/bookings/' . $code)->with($res['ok'] ? 'success' : 'error', $res['message']);
    }
}
