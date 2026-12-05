<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<style>@media print{nav,footer,.no-print{display:none!important}body{background:#fff}}</style>
<div class="row justify-content-center"><div class="col-md-6"><div class="card shadow">
  <div class="card-header text-white" style="background:#123B72"><strong>E-TICKET</strong> <span class="float-end"><?= status_badge($t['status']) ?></span></div>
  <div class="card-body text-center">
    <h4><?= esc($t['event_name']) ?></h4>
    <p class="text-muted mb-1"><?= tgl($t['event_date']) ?>, <?= esc(substr((string) $t['start_time'], 0, 5)) ?> WIB</p>
    <p class="text-muted"><?= esc($t['venue']) ?><br><small><?= esc($t['address']) ?></small></p>
    <div id="qr" class="d-flex justify-content-center my-3"></div>
    <table class="table table-sm text-start">
      <tr><th>No. Tiket</th><td><?= esc($t['ticket_code']) ?></td></tr>
      <tr><th>No. Booking</th><td><?= esc($t['booking_code']) ?></td></tr>
      <tr><th>Peserta</th><td><?= esc($t['attendee_name']) ?></td></tr>
      <tr><th>Kategori</th><td><?= esc($t['ticket_name']) ?></td></tr>
    </table>
    <button onclick="window.print()" class="btn btn-accent no-print"><i class="bi bi-printer"></i> Cetak / Simpan PDF</button>
  </div></div></div></div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>new QRCode(document.getElementById('qr'), {text: <?= json_encode($t['qr_token']) ?>, width: 220, height: 220});</script>
<?= $this->endSection() ?>
