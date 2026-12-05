<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between mb-3"><h4>Kelola Acara</h4><a class="btn btn-primary" href="<?= site_url('admin/events/new') ?>"><i class="bi bi-plus-lg"></i> Tambah Acara</a></div>
<div class="table-responsive"><table class="table table-striped bg-white align-middle">
<thead><tr><th>Acara</th><th>Kategori</th><th>Tanggal</th><th>Lokasi</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
<?php foreach ($events as $e): ?>
<tr><td><?= esc($e['event_name']) ?></td><td><?= esc($e['category_name']) ?></td><td><?= tgl($e['event_date']) ?></td><td><?= esc($e['venue']) ?></td><td><?= status_badge($e['status']) ?></td>
<td class="text-nowrap">
  <a class="btn btn-sm btn-outline-primary" href="<?= site_url('admin/events/' . $e['id'] . '/tickets') ?>">Tiket</a>
  <a class="btn btn-sm btn-outline-secondary" href="<?= site_url('admin/events/' . $e['id'] . '/edit') ?>">Edit</a>
  <?php if ($e['status'] !== 'archived'): ?>
  <form class="d-inline" method="post" action="<?= site_url('admin/events/' . $e['id'] . '/archive') ?>" onsubmit="return confirm('Arsipkan acara ini?')"><?= csrf_field() ?><button class="btn btn-sm btn-outline-danger">Arsipkan</button></form>
  <?php endif; ?>
</td></tr>
<?php endforeach; ?>
<?php if (! $events): ?><tr><td colspan="6" class="text-center text-muted">Belum ada acara.</td></tr><?php endif; ?>
</tbody></table></div>
<?= $this->endSection() ?>
