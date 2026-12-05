<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<h4 class="mb-3">Tiket Saya</h4>
<div class="row g-3">
<?php foreach ($tickets as $t): ?>
  <div class="col-md-6"><div class="card shadow-sm"><div class="card-body d-flex justify-content-between align-items-center">
    <div><h6 class="mb-1"><?= esc($t['event_name']) ?></h6>
    <div class="small text-muted"><?= esc($t['ticket_name']) ?> | <?= tgl($t['event_date']) ?><br><?= esc($t['ticket_code']) ?> | <?= esc($t['attendee_name']) ?></div></div>
    <div class="text-end"><?= status_badge($t['status']) ?><br><a class="btn btn-sm btn-primary mt-2" href="<?= site_url('customer/tickets/' . $t['ticket_code']) ?>">Lihat QR</a></div>
  </div></div></div>
<?php endforeach; ?>
<?php if (! $tickets): ?><p class="text-muted">Belum ada tiket. Tiket terbit setelah pembayaran terverifikasi.</p><?php endif; ?>
</div>
<?= $this->endSection() ?>
