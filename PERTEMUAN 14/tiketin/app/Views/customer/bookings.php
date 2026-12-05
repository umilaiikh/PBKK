<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<h4 class="mb-3">Riwayat Pemesanan</h4>
<div class="table-responsive"><table class="table table-striped bg-white align-middle">
  <thead><tr><th>Kode</th><th>Acara</th><th>Total</th><th>Status</th><th>Batas Bayar</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($bookings as $b): ?>
    <tr><td><?= esc($b['booking_code']) ?></td><td><?= esc($b['event_name']) ?></td><td><?= rupiah($b['total_amount']) ?></td>
    <td><?= status_badge($b['status']) ?></td><td><?= $b['status'] === 'pending' ? esc($b['expired_at']) : '-' ?></td>
    <td><a class="btn btn-sm btn-primary" href="<?= site_url('customer/bookings/' . $b['booking_code']) ?>">Detail</a></td></tr>
  <?php endforeach; ?>
  <?php if (! $bookings): ?><tr><td colspan="6" class="text-center text-muted">Belum ada pemesanan.</td></tr><?php endif; ?>
  </tbody></table></div>
<?= $this->endSection() ?>
