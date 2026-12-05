<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<h4 class="mb-3">Data Pengguna</h4>
<div class="table-responsive"><table class="table table-striped bg-white align-middle">
<thead><tr><th>Nama</th><th>Email</th><th>Role</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach ($users as $u): ?>
<tr><td><?= esc($u['name']) ?></td><td><?= esc($u['email']) ?></td><td><?= esc($u['role_name']) ?></td><td><?= status_badge($u['status']) ?></td>
<td><?php if ($u['id'] != session('user_id')): ?><form method="post" action="<?= site_url('admin/users/' . $u['id'] . '/toggle') ?>"><?= csrf_field() ?><button class="btn btn-sm btn-outline-secondary"><?= $u['status'] === 'active' ? 'Nonaktifkan' : 'Aktifkan' ?></button></form><?php endif; ?></td></tr>
<?php endforeach; ?>
</tbody></table></div>
<?= $this->endSection() ?>
