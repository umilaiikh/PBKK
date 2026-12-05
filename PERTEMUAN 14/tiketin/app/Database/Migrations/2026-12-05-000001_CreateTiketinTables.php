<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTiketinTables extends Migration
{
    private function pk(): array { return ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true]; }
    private function fk(bool $null = false): array { return ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => $null]; }
    private function str(int $n = 150, bool $null = false): array { return ['type' => 'VARCHAR', 'constraint' => $n, 'null' => $null]; }
    private function dt(): array { return ['type' => 'DATETIME', 'null' => true]; }
    private function num(int $default = 0): array { return ['type' => 'INT', 'constraint' => 11, 'default' => $default]; }
    private function money(): array { return ['type' => 'DECIMAL', 'constraint' => '12,0', 'default' => 0]; }
    private function enum(array $v, string $d): array { return ['type' => 'ENUM', 'constraint' => $v, 'default' => $d]; }

    public function up()
    {
        // roles
        $this->forge->addField(['id' => $this->pk(), 'role_name' => $this->str(50), 'description' => $this->str(255, true)]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('role_name');
        $this->forge->createTable('roles', true);

        // users
        $this->forge->addField([
            'id' => $this->pk(), 'role_id' => $this->fk(), 'name' => $this->str(100), 'email' => $this->str(150),
            'password' => $this->str(255), 'phone' => $this->str(30, true),
            'status' => $this->enum(['active', 'inactive'], 'active'),
            'created_at' => $this->dt(), 'updated_at' => $this->dt(),
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('email');
        $this->forge->addForeignKey('role_id', 'roles', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('users', true);

        // event_categories
        $this->forge->addField(['id' => $this->pk(), 'category_name' => $this->str(100), 'description' => $this->str(255, true)]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('event_categories', true);

        // events
        $this->forge->addField([
            'id' => $this->pk(), 'organizer_id' => $this->fk(), 'category_id' => $this->fk(),
            'event_name' => $this->str(200), 'slug' => $this->str(220), 'description' => ['type' => 'TEXT', 'null' => true],
            'poster' => $this->str(255, true), 'event_date' => ['type' => 'DATE'],
            'start_time' => ['type' => 'TIME', 'null' => true], 'end_time' => ['type' => 'TIME', 'null' => true],
            'venue' => $this->str(200), 'address' => $this->str(255, true),
            'status' => $this->enum(['draft', 'published', 'archived'], 'draft'),
            'created_at' => $this->dt(), 'updated_at' => $this->dt(),
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('slug');
        $this->forge->addKey('status');
        $this->forge->addForeignKey('organizer_id', 'users', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('category_id', 'event_categories', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('events', true);

        // ticket_categories
        $this->forge->addField([
            'id' => $this->pk(), 'event_id' => $this->fk(), 'ticket_name' => $this->str(100), 'price' => $this->money(),
            'quota' => $this->num(), 'reserved_qty' => $this->num(), 'sold_qty' => $this->num(), 'max_per_order' => $this->num(5),
            'sale_start' => $this->dt(), 'sale_end' => $this->dt(),
            'status' => $this->enum(['active', 'inactive'], 'active'),
            'created_at' => $this->dt(), 'updated_at' => $this->dt(),
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('event_id');
        $this->forge->addForeignKey('event_id', 'events', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('ticket_categories', true);

        // bookings
        $this->forge->addField([
            'id' => $this->pk(), 'booking_code' => $this->str(30), 'user_id' => $this->fk(), 'event_id' => $this->fk(),
            'buyer_name' => $this->str(100), 'buyer_email' => $this->str(150),
            'subtotal' => $this->money(), 'admin_fee' => $this->money(), 'discount' => $this->money(), 'total_amount' => $this->money(),
            'status' => $this->enum(['pending', 'paid', 'expired', 'cancelled', 'refunded'], 'pending'),
            'expired_at' => $this->dt(), 'created_at' => $this->dt(), 'updated_at' => $this->dt(),
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('booking_code');
        $this->forge->addKey('user_id');
        $this->forge->addKey('event_id');
        $this->forge->addKey('status');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('event_id', 'events', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('bookings', true);

        // booking_items (snapshot harga)
        $this->forge->addField([
            'id' => $this->pk(), 'booking_id' => $this->fk(), 'ticket_category_id' => $this->fk(),
            'quantity' => $this->num(1), 'unit_price' => $this->money(), 'subtotal' => $this->money(),
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('booking_id', 'bookings', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('ticket_category_id', 'ticket_categories', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('booking_items', true);

        // payments
        $this->forge->addField([
            'id' => $this->pk(), 'booking_id' => $this->fk(), 'payment_reference' => $this->str(60),
            'payment_method' => $this->str(50), 'amount' => $this->money(),
            'payment_status' => $this->enum(['pending', 'paid', 'failed', 'expired', 'refunded'], 'pending'),
            'paid_at' => $this->dt(), 'created_at' => $this->dt(),
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('payment_reference');
        $this->forge->addForeignKey('booking_id', 'bookings', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('payments', true);

        // e_tickets
        $this->forge->addField([
            'id' => $this->pk(), 'booking_item_id' => $this->fk(), 'ticket_code' => $this->str(30),
            'attendee_name' => $this->str(100), 'attendee_email' => $this->str(150), 'qr_token' => $this->str(64),
            'status' => $this->enum(['valid', 'used', 'cancelled'], 'valid'), 'issued_at' => $this->dt(),
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('ticket_code');
        $this->forge->addUniqueKey('qr_token');
        $this->forge->addForeignKey('booking_item_id', 'booking_items', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('e_tickets', true);

        // check_ins
        $this->forge->addField([
            'id' => $this->pk(), 'e_ticket_id' => $this->fk(), 'officer_id' => $this->fk(),
            'checkin_time' => $this->dt(), 'status' => $this->str(20),
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('e_ticket_id', 'e_tickets', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('officer_id', 'users', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('check_ins', true);

        // payment_logs
        $this->forge->addField([
            'id' => $this->pk(), 'payment_id' => $this->fk(true), 'gateway_event_id' => $this->str(100, true),
            'payload' => ['type' => 'TEXT', 'null' => true], 'signature_valid' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'processed_at' => $this->dt(),
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('gateway_event_id');
        $this->forge->createTable('payment_logs', true);

        // event_officers
        $this->forge->addField(['id' => $this->pk(), 'event_id' => $this->fk(), 'officer_id' => $this->fk(), 'assigned_at' => $this->dt()]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['event_id', 'officer_id']);
        $this->forge->addForeignKey('event_id', 'events', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('officer_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('event_officers', true);

        // activity_logs
        $this->forge->addField([
            'id' => $this->pk(), 'user_id' => $this->fk(true), 'activity' => $this->str(100),
            'description' => $this->str(255, true), 'ip_address' => $this->str(45, true), 'created_at' => $this->dt(),
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('activity_logs', true);
    }

    public function down()
    {
        foreach (['activity_logs', 'event_officers', 'payment_logs', 'check_ins', 'e_tickets', 'payments', 'booking_items',
                  'bookings', 'ticket_categories', 'events', 'event_categories', 'users', 'roles'] as $t) {
            $this->forge->dropTable($t, true);
        }
    }
}
