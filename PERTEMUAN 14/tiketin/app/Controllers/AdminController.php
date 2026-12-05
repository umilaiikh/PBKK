<?php

namespace App\Controllers;

use App\Models\EventCategoryModel;
use App\Models\EventModel;
use App\Models\TicketCategoryModel;
use App\Services\BookingService;
use CodeIgniter\Exceptions\PageNotFoundException;

/** Dashboard Admin & Organizer (organizer hanya melihat acaranya sendiri). */
class AdminController extends TiketController
{
    private function isAdmin(): bool
    {
        return session('role') === 'admin';
    }

    /** null = admin (semua acara); array = id acara milik organizer. */
    private function myEventIds(): ?array
    {
        if ($this->isAdmin()) {
            return null;
        }
        $rows = db_connect()->table('events')->select('id')->where('organizer_id', session('user_id'))->get()->getResultArray();

        return $rows ? array_map('intval', array_column($rows, 'id')) : [0];
    }

    private function scope($builder, string $col)
    {
        $ids = $this->myEventIds();
        if ($ids !== null) {
            $builder->whereIn($col, $ids);
        }

        return $builder;
    }

    private function ownedEvent(int $id): array
    {
        $e = (new EventModel())->find($id);
        if (! $e || (! $this->isAdmin() && (int) $e['organizer_id'] !== (int) session('user_id'))) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $e;
    }

    // ---------- Dashboard ----------
    public function dashboard()
    {
        (new BookingService())->releaseExpired();
        $db = db_connect();

        $events  = $this->scope($db->table('events e'), 'e.id')->countAllResults();
        $sold    = $this->scope($db->table('ticket_categories t')->selectSum('t.sold_qty', 's')->join('events e', 'e.id = t.event_id'), 'e.id')->get()->getRow()->s ?? 0;
        $paid    = $this->scope($db->table('bookings b')->select('COUNT(*) AS c, COALESCE(SUM(b.total_amount),0) AS rev')->where('b.status', 'paid'), 'b.event_id')->get()->getRow();
        $checkin = $this->scope($db->table('check_ins ci')->join('e_tickets t', 't.id = ci.e_ticket_id')->join('booking_items i', 'i.id = t.booking_item_id')->join('bookings b', 'b.id = i.booking_id'), 'b.event_id')->countAllResults();
        $recent  = $this->scope($db->table('bookings b')->select('b.*, e.event_name')->join('events e', 'e.id = b.event_id')->orderBy('b.id', 'DESC')->limit(8), 'b.event_id')->get()->getResultArray();

        return view('admin/dashboard', [
            'title' => 'Dashboard', 'events' => $events, 'sold' => (int) $sold, 'trx' => (int) $paid->c,
            'revenue' => $paid->rev, 'checkin' => $checkin, 'recent' => $recent,
        ]);
    }

    // ---------- Events ----------
    public function events()
    {
        $rows = $this->scope(db_connect()->table('events e')->select('e.*, c.category_name')
            ->join('event_categories c', 'c.id = e.category_id', 'left')->orderBy('e.id', 'DESC'), 'e.id')->get()->getResultArray();

        return view('admin/events', ['title' => 'Kelola Acara', 'events' => $rows]);
    }

    public function eventForm(?int $id = null)
    {
        $event = $id ? $this->ownedEvent($id) : null;

        return view('admin/event_form', ['title' => $id ? 'Edit Acara' : 'Tambah Acara', 'event' => $event, 'categories' => (new EventCategoryModel())->findAll()]);
    }

    public function eventSave()
    {
        $id    = (int) $this->request->getPost('id');
        $rules = [
            'event_name' => 'required|min_length[3]|max_length[200]',
            'category_id' => 'required|is_natural_no_zero',
            'event_date' => 'required|valid_date[Y-m-d]',
            'venue'      => 'required|max_length[200]',
            'status'     => 'required|in_list[draft,published,archived]',
            'poster'     => 'is_image[poster]|mime_in[poster,image/jpg,image/jpeg,image/png,image/webp]|max_size[poster,2048]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = new EventModel();
        $data  = [
            'category_id' => (int) $this->request->getPost('category_id'),
            'event_name'  => $this->request->getPost('event_name'),
            'description' => $this->request->getPost('description'),
            'event_date'  => $this->request->getPost('event_date'),
            'start_time'  => $this->request->getPost('start_time') ?: null,
            'end_time'    => $this->request->getPost('end_time') ?: null,
            'venue'       => $this->request->getPost('venue'),
            'address'     => $this->request->getPost('address'),
            'status'      => $this->request->getPost('status'),
        ];

        $file = $this->request->getFile('poster');
        if ($file && $file->isValid() && ! $file->hasMoved()) {
            $name = $file->getRandomName();
            $file->move(FCPATH . 'uploads/posters', $name);
            $data['poster'] = 'uploads/posters/' . $name;
        }

        if ($id) {
            $this->ownedEvent($id);
            $model->update($id, $data);
        } else {
            $slug = url_title($data['event_name'], '-', true);
            if ($model->where('slug', $slug)->countAllResults() > 0) {
                $slug .= '-' . substr(bin2hex(random_bytes(3)), 0, 5);
            }
            $data['slug']         = $slug;
            $data['organizer_id'] = (int) session('user_id');
            $model->insert($data);
        }

        return redirect()->to('/admin/events')->with('success', 'Acara disimpan.');
    }

    public function eventArchive(int $id)
    {
        $this->ownedEvent($id);
        (new EventModel())->update($id, ['status' => 'archived']);

        return redirect()->to('/admin/events')->with('success', 'Acara diarsipkan.');
    }

    // ---------- Tickets ----------
    public function tickets(int $eventId)
    {
        $event = $this->ownedEvent($eventId);
        $db    = db_connect();

        return view('admin/tickets', [
            'title'    => 'Tiket: ' . $event['event_name'], 'event' => $event,
            'tickets'  => $db->table('ticket_categories')->where('event_id', $eventId)->get()->getResultArray(),
            'officers' => $db->table('event_officers eo')->select('u.name, u.email')->join('users u', 'u.id = eo.officer_id')->where('eo.event_id', $eventId)->get()->getResultArray(),
        ]);
    }

    public function ticketSave(int $eventId)
    {
        $this->ownedEvent($eventId);
        $rules = [
            'ticket_name' => 'required|max_length[100]', 'price' => 'required|numeric|greater_than_equal_to[0]',
            'quota' => 'required|is_natural_no_zero', 'max_per_order' => 'required|is_natural_no_zero',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $clean = fn (?string $v) => $v ? str_replace('T', ' ', $v) . ':00' : null;
        (new TicketCategoryModel())->insert([
            'event_id' => $eventId, 'ticket_name' => $this->request->getPost('ticket_name'),
            'price' => $this->request->getPost('price'), 'quota' => $this->request->getPost('quota'),
            'max_per_order' => $this->request->getPost('max_per_order'),
            'sale_start' => $clean($this->request->getPost('sale_start')), 'sale_end' => $clean($this->request->getPost('sale_end')),
            'status' => 'active',
        ]);

        return redirect()->back()->with('success', 'Kategori tiket ditambahkan.');
    }

    public function ticketToggle(int $id)
    {
        $m = new TicketCategoryModel();
        $t = $m->find($id);
        if (! $t) {
            throw PageNotFoundException::forPageNotFound();
        }
        $this->ownedEvent((int) $t['event_id']);
        $m->update($id, ['status' => $t['status'] === 'active' ? 'inactive' : 'active']);

        return redirect()->back()->with('success', 'Status kategori tiket diubah.');
    }

    public function officerAssign(int $eventId)
    {
        $this->ownedEvent($eventId);
        $db   = db_connect();
        $user = $db->table('users u')->select('u.id')->join('roles r', 'r.id = u.role_id')
            ->where('u.email', $this->request->getPost('email'))->where('r.role_name', 'officer')->get()->getRowArray();
        if (! $user) {
            return redirect()->back()->with('error', 'Email petugas tidak ditemukan (user harus berperan officer).');
        }
        if ($db->table('event_officers')->where(['event_id' => $eventId, 'officer_id' => $user['id']])->countAllResults() === 0) {
            $db->table('event_officers')->insert(['event_id' => $eventId, 'officer_id' => $user['id'], 'assigned_at' => date('Y-m-d H:i:s')]);
        }

        return redirect()->back()->with('success', 'Petugas ditugaskan.');
    }

    // ---------- Bookings ----------
    public function bookings()
    {
        (new BookingService())->releaseExpired();
        $rows = $this->scope(db_connect()->table('bookings b')->select('b.*, e.event_name, u.name AS customer')
            ->join('events e', 'e.id = b.event_id')->join('users u', 'u.id = b.user_id')->orderBy('b.id', 'DESC')->limit(300), 'b.event_id')->get()->getResultArray();

        return view('admin/bookings', ['title' => 'Data Booking', 'bookings' => $rows]);
    }

    /** Konfirmasi pembayaran manual (transfer bank). */
    public function verify(int $id)
    {
        $b = db_connect()->table('bookings')->where('id', $id)->get()->getRowArray();
        if (! $b) {
            throw PageNotFoundException::forPageNotFound();
        }
        $this->ownedEvent((int) $b['event_id']);
        $res = (new BookingService())->markPaid($id, 'Konfirmasi Manual');

        return redirect()->back()->with($res['ok'] ? 'success' : 'error', $res['message']);
    }

    // ---------- Reports ----------
    private function salesReport(): array
    {
        $b = db_connect()->table('booking_items i')
            ->select('e.event_name, t.ticket_name, t.quota, t.sold_qty, COALESCE(SUM(i.quantity),0) AS qty_paid, COALESCE(SUM(i.subtotal),0) AS revenue')
            ->join('bookings b', "b.id = i.booking_id AND b.status = 'paid'", 'inner')
            ->join('ticket_categories t', 't.id = i.ticket_category_id')
            ->join('events e', 'e.id = t.event_id')
            ->groupBy('t.id')->orderBy('e.event_name');

        return $this->scope($b, 'e.id')->get()->getResultArray();
    }

    public function reports()
    {
        $att = $this->scope(db_connect()->table('e_tickets t')
            ->select("e.event_name, COUNT(t.id) AS issued, SUM(t.status = 'used') AS used")
            ->join('booking_items i', 'i.id = t.booking_item_id')->join('bookings b', 'b.id = i.booking_id')
            ->join('events e', 'e.id = b.event_id')->groupBy('e.id'), 'e.id')->get()->getResultArray();

        return view('admin/reports', ['title' => 'Laporan', 'sales' => $this->salesReport(), 'attendance' => $att]);
    }

    public function reportCsv()
    {
        $out = fopen('php://temp', 'r+');
        fwrite($out, "\xEF\xBB\xBF"); // BOM agar Excel membaca UTF-8
        fputcsv($out, ['Acara', 'Kategori Tiket', 'Kuota', 'Terjual', 'Pendapatan']);
        foreach ($this->salesReport() as $r) {
            fputcsv($out, [$r['event_name'], $r['ticket_name'], $r['quota'], $r['qty_paid'], $r['revenue']]);
        }
        rewind($out);
        $csv = stream_get_contents($out);
        fclose($out);

        return $this->response->download('laporan-penjualan-' . date('Ymd') . '.csv', $csv);
    }

    // ---------- Users (admin) ----------
    public function users()
    {
        $rows = db_connect()->table('users u')->select('u.*, r.role_name')->join('roles r', 'r.id = u.role_id')->orderBy('u.id')->get()->getResultArray();

        return view('admin/users', ['title' => 'Data Pengguna', 'users' => $rows]);
    }

    public function userToggle(int $id)
    {
        if ($id === (int) session('user_id')) {
            return redirect()->back()->with('error', 'Tidak dapat menonaktifkan akun sendiri.');
        }
        $db = db_connect();
        $u  = $db->table('users')->where('id', $id)->get()->getRowArray();
        if ($u) {
            $db->table('users')->where('id', $id)->update(['status' => $u['status'] === 'active' ? 'inactive' : 'active']);
        }

        return redirect()->back()->with('success', 'Status akun diubah.');
    }
}
