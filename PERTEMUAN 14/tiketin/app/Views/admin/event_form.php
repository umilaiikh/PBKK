<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<?php $v = fn ($k, $d = '') => old($k, $event[$k] ?? $d); ?>
<h4 class="mb-3"><?= esc($title) ?></h4>
<form method="post" action="<?= site_url('admin/events/save') ?>" enctype="multipart/form-data" class="card card-body shadow-sm"><?= csrf_field() ?>
  <input type="hidden" name="id" value="<?= esc($event['id'] ?? '') ?>">
  <div class="row g-3">
    <div class="col-md-8"><label class="form-label">Nama Acara</label><input name="event_name" value="<?= esc($v('event_name')) ?>" class="form-control" required></div>
    <div class="col-md-4"><label class="form-label">Kategori</label><select name="category_id" class="form-select" required>
      <?php foreach ($categories as $c): ?><option value="<?= $c['id'] ?>" <?= $v('category_id') == $c['id'] ? 'selected' : '' ?>><?= esc($c['category_name']) ?></option><?php endforeach; ?></select></div>
    <div class="col-md-4"><label class="form-label">Tanggal</label><input type="date" name="event_date" value="<?= esc($v('event_date')) ?>" class="form-control" required></div>
    <div class="col-md-4"><label class="form-label">Mulai</label><input type="time" name="start_time" value="<?= esc($v('start_time')) ?>" class="form-control"></div>
    <div class="col-md-4"><label class="form-label">Selesai</label><input type="time" name="end_time" value="<?= esc($v('end_time')) ?>" class="form-control"></div>
    <div class="col-md-6"><label class="form-label">Lokasi / Venue</label><input name="venue" value="<?= esc($v('venue')) ?>" class="form-control" required></div>
    <div class="col-md-6"><label class="form-label">Alamat</label><input name="address" value="<?= esc($v('address')) ?>" class="form-control"></div>
    <div class="col-12"><label class="form-label">Deskripsi</label><textarea name="description" rows="4" class="form-control"><?= esc($v('description')) ?></textarea></div>
    <div class="col-md-6"><label class="form-label">Poster (jpg/png/webp, maks 2MB)</label><input type="file" name="poster" accept="image/*" class="form-control"></div>
    <div class="col-md-6"><label class="form-label">Status</label><select name="status" class="form-select">
      <?php foreach (['draft', 'published', 'archived'] as $s): ?><option <?= $v('status', 'draft') === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?></select></div>
  </div>
  <div class="mt-3"><button class="btn btn-primary">Simpan</button> <a class="btn btn-light" href="<?= site_url('admin/events') ?>">Batal</a></div>
</form>
<?= $this->endSection() ?>
