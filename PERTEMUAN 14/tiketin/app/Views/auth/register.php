<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="row justify-content-center"><div class="col-md-6"><div class="card shadow-sm"><div class="card-body p-4">
  <h4 class="mb-3">Registrasi Customer</h4>
  <form method="post" action="<?= site_url('auth/register') ?>"><?= csrf_field() ?>
    <div class="mb-3"><label class="form-label">Nama</label><input name="name" value="<?= esc(old('name')) ?>" class="form-control" required></div>
    <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" value="<?= esc(old('email')) ?>" class="form-control" required></div>
    <div class="mb-3"><label class="form-label">No. HP</label><input name="phone" value="<?= esc(old('phone')) ?>" class="form-control"></div>
    <div class="row"><div class="col mb-3"><label class="form-label">Password (min 8)</label><input type="password" name="password" class="form-control" required></div>
    <div class="col mb-3"><label class="form-label">Ulangi Password</label><input type="password" name="password_confirm" class="form-control" required></div></div>
    <button class="btn btn-primary w-100">Daftar</button>
  </form>
</div></div></div></div>
<?= $this->endSection() ?>
