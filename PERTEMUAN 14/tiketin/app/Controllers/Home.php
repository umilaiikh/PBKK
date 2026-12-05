<?php

namespace App\Controllers;

use App\Models\EventModel;
use App\Services\BookingService;

class Home extends TiketController
{
    public function index()
    {
        (new BookingService())->releaseExpired();

        return view('events/home', [
            'title'  => 'TIKETIN - Pemesanan Tiket Online',
            'events' => (new EventModel())->listPublished(null, null, 6),
        ]);
    }
}
