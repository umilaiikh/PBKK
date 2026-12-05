<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="row g-4">
<div class="col-lg-7"><div class="card shadow-sm"><div class="card-body">
  <h5>Booking <?= esc($b['booking_code']) ?> <?= status_badge($b['status']) ?></h5>
  <p class="mb-1"><strong><?= esc($b['event_name']) ?></strong> - <?= tgl($b['event_date']) ?> - <?= esc($b['venue']) ?></p>
  <p class="text-muted">Pemesan: <?= esc($b['buyer_name']) ?> (<?= esc($b['buyer_email']) ?>)</p>
  <table class="table table-sm"><thead><tr><th>Tiket</th><th>Qty</th><th>Harga</th><th class="text-end">Subtotal</th></tr></thead><tbody>
  <?php foreach ($items as $i): ?><tr><td><?= esc($i['ticket_name']) ?></td><td><?= $i['quantity'] ?></td><td><?= rupiah($i['unit_price']) ?></td><td class="text-end"><?= rupiah($i['subtotal']) ?></td></tr><?php endforeach; ?>
  <tr><td colspan="3">Biaya admin</td><td class="text-end"><?= rupiah($b['admin_fee']) ?></td></tr>
  <tr><td colspan="3">Diskon</td><td class="text-end">- <?= rupiah($b['discount']) ?></td></tr>
  <tr class="fw-bold"><td colspan="3">Total</td><td class="text-end"><?= rupiah($b['total_amount']) ?></td></tr></tbody></table>
  <?php if ($payments): ?><h6>Riwayat Pembayaran</h6><ul class="small"><?php foreach ($payments as $p): ?><li><?= esc($p['payment_reference']) ?> - <?= esc($p['payment_method']) ?> - <?= esc($p['payment_status']) ?></li><?php endforeach; ?></ul><?php endif; ?>
</div></div></div>
<div class="col-lg-5">
<?php if ($b['status'] === 'pending'): ?>
  <div class="card shadow-sm"><div class="card-header fw-semibold">Pembayaran</div><div class="card-body">
    <div class="alert alert-warning small">Bayar sebelum <strong><?= esc($b['expired_at']) ?></strong>. Lewat batas waktu, booking dibatalkan dan stok dilepas.</div>
    <form method="post" action="<?= site_url('customer/bookings/' . $b['booking_code'] . '/pay') ?>"><?= csrf_field() ?>
      <select name="payment_method" class="form-select mb-3" required>
        <option value="">Pilih metode</option><option>Virtual Account</option><option>QRIS</option><option>E-Wallet</option><option>Transfer Bank</option>
      </select>
      <button class="btn btn-accent w-100">Bayar <?= rupiah($b['total_amount']) ?> (Simulasi)</button>
      <small class="text-muted d-block mt-2">Mode sandbox: pembayaran langsung berhasil. Untuk produksi sambungkan payment gateway.</small>
    </form></div></div>
<?php elseif ($b['status'] === 'paid'): ?>
  <div class="alert alert-success">Pembayaran terverifikasi. <a href="<?= site_url('customer/tickets') ?>" class="alert-link">Lihat e-ticket Anda</a>.</div>
<?php else: ?>
  <div class="alert alert-secondary">Booking berstatus <?= esc($b['status']) ?>.</div>
<?php endif; ?>
</div></div>
<?= $this->endSection() ?>
