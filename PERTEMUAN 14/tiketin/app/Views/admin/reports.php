<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<style>@media print{nav,footer,.no-print{display:none!important}body{background:#fff}}</style>
<div class="d-flex justify-content-between mb-3"><h4>Laporan Penjualan</h4>
  <div class="no-print"><a class="btn btn-success" href="<?= site_url('admin/reports/csv') ?>"><i class="bi bi-file-earmark-excel"></i> Unduh Excel (CSV)</a>
  <button class="btn btn-outline-primary" onclick="window.print()"><i class="bi bi-printer"></i> Cetak / PDF</button></div></div>
<div class="table-responsive"><table class="table table-striped bg-white">
<thead><tr><th>Acara</th><th>Kategori</th><th>Kuota</th><th>Terjual (lunas)</th><th class="text-end">Pendapatan</th></tr></thead><tbody>
<?php $tot = 0; foreach ($sales as $r): $tot += $r['revenue']; ?>
<tr><td><?= esc($r['event_name']) ?></td><td><?= esc($r['ticket_name']) ?></td><td><?= $r['quota'] ?></td><td><?= $r['qty_paid'] ?></td><td class="text-end"><?= rupiah($r['revenue']) ?></td></tr>
<?php endforeach; ?>
<tr class="fw-bold"><td colspan="4">Total (tanpa biaya admin)</td><td class="text-end"><?= rupiah($tot) ?></td></tr>
</tbody></table></div>
<h5 class="mt-4">Kehadiran Peserta</h5>
<div class="table-responsive"><table class="table table-striped bg-white">
<thead><tr><th>Acara</th><th>Tiket Terbit</th><th>Sudah Check-in</th><th>Persentase</th></tr></thead><tbody>
<?php foreach ($attendance as $a): ?>
<tr><td><?= esc($a['event_name']) ?></td><td><?= $a['issued'] ?></td><td><?= (int) $a['used'] ?></td><td><?= $a['issued'] ? round($a['used'] / $a['issued'] * 100) : 0 ?>%</td></tr>
<?php endforeach; ?>
<?php if (! $attendance): ?><tr><td colspan="4" class="text-center text-muted">Belum ada tiket terbit.</td></tr><?php endif; ?>
</tbody></table></div>
<?= $this->endSection() ?>
