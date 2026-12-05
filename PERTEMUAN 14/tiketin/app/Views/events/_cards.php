<div class="row g-3">
<?php foreach ($events as $e): ?>
  <div class="col-md-4 col-lg-3">
    <div class="card h-100 shadow-sm">
      <?php if ($e['poster']): ?><img class="card-img-top poster" src="<?= base_url($e['poster']) ?>" alt="poster"><?php else: ?><div class="poster d-flex align-items-center justify-content-center text-secondary fs-1"><i class="bi bi-image"></i></div><?php endif; ?>
      <div class="card-body">
        <span class="badge text-bg-primary mb-1"><?= esc($e['category_name']) ?></span>
        <h6 class="card-title"><?= esc($e['event_name']) ?></h6>
        <div class="small text-muted"><i class="bi bi-calendar-event"></i> <?= tgl($e['event_date']) ?><br><i class="bi bi-geo-alt"></i> <?= esc($e['venue']) ?></div>
        <div class="mt-2 fw-semibold"><?= $e['min_price'] !== null ? 'Mulai ' . rupiah($e['min_price']) : 'Belum ada tiket' ?></div>
      </div>
      <div class="card-footer bg-white border-0"><a class="btn btn-primary btn-sm w-100" href="<?= site_url('events/' . $e['slug']) ?>">Lihat Detail</a></div>
    </div>
  </div>
<?php endforeach; ?>
<?php if (! $events): ?><p class="text-muted">Belum ada acara.</p><?php endif; ?>
</div>
