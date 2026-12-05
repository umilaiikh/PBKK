<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class TiketinSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        foreach (['admin' => 'Super Admin', 'organizer' => 'Event Organizer', 'officer' => 'Ticket Officer', 'customer' => 'Customer'] as $r => $d) {
            $this->db->table('roles')->insert(['role_name' => $r, 'description' => $d]);
        }
        $roleId = fn (string $n) => $this->db->table('roles')->where('role_name', $n)->get()->getRow()->id;

        $users = [
            ['admin', 'Admin Tiketin', 'admin@tiketin.test', 'Admin123!'],
            ['organizer', 'Organizer Demo', 'organizer@tiketin.test', 'password123'],
            ['officer', 'Petugas Demo', 'officer@tiketin.test', 'password123'],
            ['customer', 'Customer Demo', 'customer@tiketin.test', 'password123'],
        ];
        foreach ($users as [$role, $name, $email, $pass]) {
            $this->db->table('users')->insert([
                'role_id' => $roleId($role), 'name' => $name, 'email' => $email,
                'password' => password_hash($pass, PASSWORD_DEFAULT), 'status' => 'active',
                'created_at' => $now, 'updated_at' => $now,
            ]);
        }

        foreach (['Seminar & Workshop', 'Konser & Pertunjukan', 'Pendidikan', 'Festival & Pameran', 'Komunitas'] as $c) {
            $this->db->table('event_categories')->insert(['category_name' => $c]);
        }

        $org = $this->db->table('users')->where('email', 'organizer@tiketin.test')->get()->getRow()->id;
        $off = $this->db->table('users')->where('email', 'officer@tiketin.test')->get()->getRow()->id;

        $this->db->table('events')->insert([
            'organizer_id' => $org, 'category_id' => 1, 'event_name' => 'Workshop CodeIgniter 4 Dasar',
            'slug' => 'workshop-codeigniter-4-dasar',
            'description' => 'Belajar membuat aplikasi web dengan CodeIgniter 4 dari nol sampai deploy.',
            'event_date' => date('Y-m-d', strtotime('+30 days')), 'start_time' => '09:00:00', 'end_time' => '15:00:00',
            'venue' => 'Gedung Serbaguna Surabaya', 'address' => 'Jl. Contoh No. 1, Surabaya',
            'status' => 'published', 'created_at' => $now, 'updated_at' => $now,
        ]);
        $eid = $this->db->insertID();

        foreach ([['Early Bird', 50000, 20, 5], ['Regular', 100000, 100, 5], ['VIP', 250000, 10, 4]] as [$n, $p, $q, $m]) {
            $this->db->table('ticket_categories')->insert([
                'event_id' => $eid, 'ticket_name' => $n, 'price' => $p, 'quota' => $q, 'max_per_order' => $m,
                'status' => 'active', 'created_at' => $now, 'updated_at' => $now,
            ]);
        }
        $this->db->table('event_officers')->insert(['event_id' => $eid, 'officer_id' => $off, 'assigned_at' => $now]);
    }
}
