<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<h4 class="mb-3">Dashboard <?= session('role') === 'admin' ? 'Admin' : 'Organizer' ?></h4>
<div class="row g-3 mb-4">
  <?php foreach ([['Total Acara', $events, 'calendar-event'], ['Tiket Terjual', $sold, 'ticket-perforated'], ['Transaksi Lunas', $trx, 'receipt'], ['Pendapatan', rupiah($revenue), 'cash-stack'], ['Check-in', $checkin, 'qr-code-scan']] as [$l, $v, $i]): ?>
  <div class="col-6 col-lg"><div class="card shadow-sm"><div class="card-body"><div class="text-muted small"><i class="bi bi-<?= $i ?>"></i> <?= $l ?></div><div class="fs-4 fw-bold"><?= $v ?></div></div></div></div>
  <?php endforeach; ?>
</div>
<h6>Transaksi Terbaru</h6>
<div class="table-responsive"><table class="table table-sm bg-white">
<thead><tr><th>Kode</th><th>Acara</th><th>Total</th><th>Status</th><th>Dibuat</th></tr></thead><tbody>
<?php foreach ($recent as $r): ?><tr><td><?= esc($r['booking_code']) ?></td><td><?= esc($r['event_name']) ?></td><td><?= rupiah($r['total_amount']) ?></td><td><?= status_badge($r['status']) ?></td><td><?= esc($r['created_at']) ?></td></tr><?php endforeach; ?>
<?php if (! $recent): ?><tr><td colspan="5" class="text-center text-muted">Belum ada transaksi.</td></tr><?php endif; ?>
</tbody></table></div>
<?= $this->endSection() ?>
