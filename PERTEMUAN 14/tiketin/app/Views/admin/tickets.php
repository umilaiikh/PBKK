<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<h4 class="mb-1"><?= esc($event['event_name']) ?></h4>
<p class="text-muted">Kelola kategori tiket, harga, kuota, dan petugas.</p>
<div class="table-responsive"><table class="table table-striped bg-white align-middle">
<thead><tr><th>Kategori</th><th>Harga</th><th>Kuota</th><th>Reserved</th><th>Sold</th><th>Tersedia</th><th>Maks/Order</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach ($tickets as $t): ?>
<tr><td><?= esc($t['ticket_name']) ?></td><td><?= rupiah($t['price']) ?></td><td><?= $t['quota'] ?></td><td><?= $t['reserved_qty'] ?></td><td><?= $t['sold_qty'] ?></td>
<td><?= max($t['quota'] - $t['reserved_qty'] - $t['sold_qty'], 0) ?></td><td><?= $t['max_per_order'] ?></td><td><?= status_badge($t['status']) ?></td>
<td><form method="post" action="<?= site_url('admin/tickets/' . $t['id'] . '/toggle') ?>"><?= csrf_field() ?><button class="btn btn-sm btn-outline-secondary">Aktif/Nonaktif</button></form></td></tr>
<?php endforeach; ?>
</tbody></table></div>

<div class="row g-4">
<div class="col-lg-7"><div class="card card-body shadow-sm"><h6>Tambah Kategori Tiket</h6>
<form method="post" action="<?= site_url('admin/events/' . $event['id'] . '/tickets') ?>" class="row g-2"><?= csrf_field() ?>
  <div class="col-md-6"><input name="ticket_name" class="form-control" placeholder="Early Bird / Regular / VIP" required></div>
  <div class="col-md-3"><input type="number" name="price" min="0" class="form-control" placeholder="Harga" required></div>
  <div class="col-md-3"><input type="number" name="quota" min="1" class="form-control" placeholder="Kuota" required></div>
  <div class="col-md-4"><input type="number" name="max_per_order" min="1" value="5" class="form-control" title="Maks per pesanan" required></div>
  <div class="col-md-4"><input type="datetime-local" name="sale_start" class="form-control" title="Mulai jual"></div>
  <div class="col-md-4"><input type="datetime-local" name="sale_end" class="form-control" title="Akhir jual"></div>
  <div class="col-12"><button class="btn btn-primary">Tambah</button></div>
</form></div></div>
<div class="col-lg-5"><div class="card card-body shadow-sm"><h6>Petugas Check-in</h6>
  <ul class="small"><?php foreach ($officers as $o): ?><li><?= esc($o['name']) ?> (<?= esc($o['email']) ?>)</li><?php endforeach; ?><?php if (! $officers): ?><li class="text-muted">Belum ada petugas.</li><?php endif; ?></ul>
  <form method="post" action="<?= site_url('admin/events/' . $event['id'] . '/officers') ?>" class="d-flex gap-2"><?= csrf_field() ?>
    <input type="email" name="email" class="form-control" placeholder="Email petugas" required><button class="btn btn-outline-primary">Tugaskan</button></form>
</div></div></div>
<?= $this->endSection() ?>
