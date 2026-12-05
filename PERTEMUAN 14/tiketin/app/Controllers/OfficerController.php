<?php

namespace App\Controllers;

class OfficerController extends TiketController
{
    /** Acara yang boleh diakses user saat ini. */
    private function allowedEvents(): array
    {
        $db   = db_connect();
        $role = session('role');
        $b    = $db->table('events e')->select('e.id, e.event_name, e.event_date')->where('e.status', 'published')->orderBy('e.event_date');
        if ($role === 'organizer') {
            $b->where('e.organizer_id', session('user_id'));
        } elseif ($role === 'officer') {
            $b->join('event_officers eo', 'eo.event_id = e.id')->where('eo.officer_id', session('user_id'));
        }

        return $b->get()->getResultArray();
    }

    public function index()
    {
        $events  = $this->allowedEvents();
        $history = db_connect()->table('check_ins c')->select('c.checkin_time, t.ticket_code, t.attendee_name, e.event_name')
            ->join('e_tickets t', 't.id = c.e_ticket_id')->join('booking_items i', 'i.id = t.booking_item_id')
            ->join('bookings b', 'b.id = i.booking_id')->join('events e', 'e.id = b.event_id')
            ->where('c.officer_id', session('user_id'))->orderBy('c.id', 'DESC')->limit(10)->get()->getResultArray();

        return view('officer/checkin', ['title' => 'Check-in Tiket', 'events' => $events, 'history' => $history]);
    }

    public function scan()
    {
        $token   = trim((string) $this->request->getPost('token'));
        $eventId = (int) $this->request->getPost('event_id');
        $fail    = fn (string $m) => $this->response->setJSON(['ok' => false, 'message' => $m]);

        if ($token === '' || ! in_array($eventId, array_map('intval', array_column($this->allowedEvents(), 'id')), true)) {
            return $fail('Pilih acara yang valid dan masukkan kode tiket.');
        }

        $db = db_connect();
        $db->transBegin();
        try {
            $t = $db->query(
                'SELECT t.*, b.status AS booking_status, b.event_id, tc.ticket_name
                 FROM e_tickets t
                 JOIN booking_items i ON i.id = t.booking_item_id
                 JOIN bookings b ON b.id = i.booking_id
                 JOIN ticket_categories tc ON tc.id = i.ticket_category_id
                 WHERE t.qr_token = ? OR t.ticket_code = ? FOR UPDATE',
                [$token, $token]
            )->getRowArray();

            if (! $t) {
                $db->transRollback();

                return $fail('Tiket TIDAK DITEMUKAN / tidak asli.');
            }
            if ((int) $t['event_id'] !== $eventId) {
                $db->transRollback();

                return $fail('Tiket ini bukan untuk acara yang dipilih.');
            }
            if ($t['booking_status'] !== 'paid') {
                $db->transRollback();

                return $fail('Tiket belum dibayar / tidak valid.');
            }
            if ($t['status'] === 'used') {
                $last = $db->table('check_ins')->where('e_ticket_id', $t['id'])->orderBy('id', 'DESC')->get()->getRowArray();
                $db->transRollback();

                return $fail('Tiket SUDAH DIGUNAKAN pada ' . ($last['checkin_time'] ?? '-') . '.');
            }
            if ($t['status'] !== 'valid') {
                $db->transRollback();

                return $fail('Tiket dibatalkan.');
            }

            $now = date('Y-m-d H:i:s');
            $db->table('e_tickets')->where('id', $t['id'])->update(['status' => 'used']);
            $db->table('check_ins')->insert(['e_ticket_id' => $t['id'], 'officer_id' => session('user_id'), 'checkin_time' => $now, 'status' => 'success']);
            $db->transCommit();

            return $this->response->setJSON([
                'ok' => true, 'message' => 'CHECK-IN BERHASIL', 'attendee' => $t['attendee_name'],
                'ticket' => $t['ticket_name'] . ' - ' . $t['ticket_code'], 'time' => $now,
            ]);
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Scan error: ' . $e->getMessage());

            return $fail('Terjadi kesalahan sistem.');
        }
    }
}
