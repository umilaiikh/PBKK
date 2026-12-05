<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<h4 class="mb-3">Daftar Acara</h4>
<form class="row g-2 mb-4" method="get">
  <div class="col-md-6"><input name="q" value="<?= esc($q) ?>" class="form-control" placeholder="Cari nama acara / lokasi"></div>
  <div class="col-md-4"><select name="category" class="form-select"><option value="">Semua kategori</option>
    <?php foreach ($categories as $c): ?><option value="<?= $c['id'] ?>" <?= $cat == $c['id'] ? 'selected' : '' ?>><?= esc($c['category_name']) ?></option><?php endforeach; ?></select></div>
  <div class="col-md-2"><button class="btn btn-primary w-100">Filter</button></div>
</form>
<?= view('events/_cards', ['events' => $events]) ?>
<?= $this->endSection() ?>
