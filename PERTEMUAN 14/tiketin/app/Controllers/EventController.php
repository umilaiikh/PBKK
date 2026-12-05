<?php

namespace App\Controllers;

use App\Models\EventCategoryModel;
use App\Models\EventModel;
use App\Services\BookingService;

class EventController extends TiketController
{
    public function index()
    {
        $q   = trim((string) $this->request->getGet('q'));
        $cat = (int) $this->request->getGet('category');

        return view('events/index', [
            'title'      => 'Daftar Acara',
            'events'     => (new EventModel())->listPublished($q ?: null, $cat ?: null),
            'categories' => (new EventCategoryModel())->findAll(),
            'q'          => $q,
            'cat'        => $cat,
        ]);
    }

    public function show(string $slug)
    {
        (new BookingService())->releaseExpired();
        $db    = db_connect();
        $event = $db->table('events e')->select('e.*, c.category_name, u.name AS organizer')
            ->join('event_categories c', 'c.id = e.category_id', 'left')
            ->join('users u', 'u.id = e.organizer_id', 'left')
            ->where('e.slug', $slug)->where('e.status', 'published')->get()->getRowArray();
        if (! $event) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $tickets = $db->table('ticket_categories')->where('event_id', $event['id'])->where('status', 'active')->get()->getResultArray();

        return view('events/show', ['title' => $event['event_name'], 'event' => $event, 'tickets' => $tickets]);
    }
}
