<?php

namespace App\Models;

use CodeIgniter\Model;

class EventModel extends Model
{
    protected $table         = 'events';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['organizer_id', 'category_id', 'event_name', 'slug', 'description', 'poster',
                                'event_date', 'start_time', 'end_time', 'venue', 'address', 'status'];
    protected $useTimestamps = true;

    /** Daftar acara published beserta harga termurah (untuk pelanggan). */
    public function listPublished(?string $q = null, ?int $cat = null, int $limit = 0): array
    {
        $b = $this->db->table('events e')
            ->select('e.*, c.category_name, (SELECT MIN(price) FROM ticket_categories t WHERE t.event_id = e.id AND t.status = \'active\') AS min_price', false)
            ->join('event_categories c', 'c.id = e.category_id', 'left')
            ->where('e.status', 'published')
            ->orderBy('e.event_date', 'ASC');
        if ($q) {
            $b->groupStart()->like('e.event_name', $q)->orLike('e.venue', $q)->groupEnd();
        }
        if ($cat) {
            $b->where('e.category_id', $cat);
        }
        if ($limit) {
            $b->limit($limit);
        }

        return $b->get()->getResultArray();
    }
}
