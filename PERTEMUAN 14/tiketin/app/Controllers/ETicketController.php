<?php

namespace App\Controllers;

class ETicketController extends TiketController
{
    private function base()
    {
        return db_connect()->table('e_tickets t')
            ->select('t.*, b.booking_code, e.event_name, e.event_date, e.start_time, e.venue, e.address, tc.ticket_name')
            ->join('booking_items i', 'i.id = t.booking_item_id')
            ->join('bookings b', 'b.id = i.booking_id')
            ->join('events e', 'e.id = b.event_id')
            ->join('ticket_categories tc', 'tc.id = i.ticket_category_id')
            ->where('b.user_id', session('user_id'))->where('b.status', 'paid');
    }

    public function index()
    {
        return view('customer/tickets', ['title' => 'Tiket Saya', 'tickets' => $this->base()->orderBy('t.id', 'DESC')->get()->getResultArray()]);
    }

    public function show(string $code)
    {
        $t = $this->base()->where('t.ticket_code', $code)->get()->getRowArray();
        if (! $t) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('customer/ticket_show', ['title' => 'E-Ticket ' . $code, 't' => $t]);
    }
}
