<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<h4 class="mb-3">Data Booking & Pembayaran</h4>
<div class="table-responsive"><table class="table table-striped table-sm bg-white align-middle">
<thead><tr><th>Kode</th><th>Customer</th><th>Acara</th><th>Total</th><th>Status</th><th>Dibuat</th><th></th></tr></thead><tbody>
<?php foreach ($bookings as $b): ?>
<tr><td><?= esc($b['booking_code']) ?></td><td><?= esc($b['customer']) ?></td><td><?= esc($b['event_name']) ?></td><td><?= rupiah($b['total_amount']) ?></td><td><?= status_badge($b['status']) ?></td><td><?= esc($b['created_at']) ?></td>
<td><?php if ($b['status'] === 'pending'): ?><form method="post" action="<?= site_url('admin/bookings/' . $b['id'] . '/verify') ?>" onsubmit="return confirm('Konfirmasi pembayaran manual?')"><?= csrf_field() ?><button class="btn btn-sm btn-success">Verifikasi</button></form><?php endif; ?></td></tr>
<?php endforeach; ?>
<?php if (! $bookings): ?><tr><td colspan="7" class="text-center text-muted">Belum ada data.</td></tr><?php endif; ?>
</tbody></table></div>
<?= $this->endSection() ?>
