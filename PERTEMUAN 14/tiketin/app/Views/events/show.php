<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="row g-4">
  <div class="col-lg-7">
    <?php if ($event['poster']): ?><img class="img-fluid rounded mb-3" src="<?= base_url($event['poster']) ?>" alt="poster"><?php endif; ?>
    <span class="badge text-bg-primary"><?= esc($event['category_name']) ?></span>
    <h2 class="mt-2"><?= esc($event['event_name']) ?></h2>
    <p class="text-muted mb-1"><i class="bi bi-calendar-event"></i> <?= tgl($event['event_date']) ?>, <?= esc(substr((string) $event['start_time'], 0, 5)) ?> - <?= esc(substr((string) $event['end_time'], 0, 5)) ?> WIB</p>
    <p class="text-muted"><i class="bi bi-geo-alt"></i> <?= esc($event['venue']) ?> - <?= esc($event['address']) ?></p>
    <p><?= nl2br(esc($event['description'])) ?></p>
    <small class="text-muted">Penyelenggara: <?= esc($event['organizer']) ?></small>
  </div>
  <div class="col-lg-5">
    <div class="card shadow-sm"><div class="card-header fw-semibold">Pesan Tiket</div>
    <div class="card-body">
    <?php if (! session('user_id')): ?>
      <p>Silakan <a href="<?= site_url('login') ?>">login</a> atau <a href="<?= site_url('register') ?>">daftar</a> untuk memesan tiket.</p>
    <?php elseif (session('role') !== 'customer'): ?>
      <p class="text-muted">Hanya akun Customer yang dapat memesan tiket.</p>
    <?php endif; ?>
    <?php foreach ($tickets as $t): $avail = max($t['quota'] - $t['reserved_qty'] - $t['sold_qty'], 0); ?>
      <form method="post" action="<?= site_url('customer/bookings') ?>" class="border rounded p-3 mb-3">
        <?= csrf_field() ?>
        <input type="hidden" name="ticket_category_id" value="<?= $t['id'] ?>">
        <div class="d-flex justify-content-between"><strong><?= esc($t['ticket_name']) ?></strong><span class="fw-semibold"><?= rupiah($t['price']) ?></span></div>
        <div class="small text-muted mb-2">Sisa: <?= $avail ?> tiket | Maks <?= $t['max_per_order'] ?>/pesanan</div>
        <?php if ($avail < 1): ?>
          <span class="badge text-bg-danger">Stok Habis</span>
        <?php elseif (session('role') === 'customer'): ?>
          <div class="row g-2">
            <div class="col-4"><input type="number" name="quantity" min="1" max="<?= min($t['max_per_order'], $avail) ?>" value="1" class="form-control form-control-sm" required></div>
            <div class="col-8"><input name="buyer_name" value="<?= esc(session('name')) ?>" class="form-control form-control-sm" placeholder="Nama pemesan" required></div>
            <div class="col-12"><input type="email" name="buyer_email" class="form-control form-control-sm" placeholder="Email pemesan" required></div>
            <div class="col-12"><button class="btn btn-primary btn-sm w-100">Pesan</button></div>
          </div>
        <?php endif; ?>
      </form>
    <?php endforeach; ?>
    <?php if (! $tickets): ?><p class="text-muted">Tiket belum tersedia.</p><?php endif; ?>
    <small class="text-muted">Biaya admin Rp5.000 per booking. Batas pembayaran 15 menit.</small>
    </div></div>
  </div>
</div>
<?= $this->endSection() ?>
