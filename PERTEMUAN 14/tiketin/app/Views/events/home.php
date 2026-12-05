<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="hero p-5 mb-4">
  <h1 class="fw-bold">Temukan & Pesan Tiket Acara Favoritmu</h1>
  <p class="lead">Seminar, konser, festival, dan komunitas - e-ticket langsung dengan QR Code.</p>
  <form class="row g-2" action="<?= site_url('events') ?>" method="get">
    <div class="col-md-8"><input name="q" class="form-control form-control-lg" placeholder="Cari acara atau lokasi..."></div>
    <div class="col-md-4"><button class="btn btn-accent btn-lg w-100"><i class="bi bi-search"></i> Cari</button></div>
  </form>
</div>
<h5 class="mb-3">Acara Terbaru</h5>
<?= view('events/_cards', ['events' => $events]) ?>
<?= $this->endSection() ?>
