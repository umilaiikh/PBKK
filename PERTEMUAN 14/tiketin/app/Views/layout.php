<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= esc($title ?? 'TIKETIN') ?> | TIKETIN</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
  body{background:#F1F5F9;font-family:Inter,Poppins,system-ui,sans-serif}
  .navbar{background:#123B72}
  .btn-primary{background:#2563EB;border-color:#2563EB}
  .btn-accent{background:#F59E0B;border-color:#F59E0B;color:#111}
  .hero{background:linear-gradient(135deg,#123B72,#2563EB);color:#fff;border-radius:1rem}
  .poster{height:160px;object-fit:cover;background:#cbd5e1}
</style>
</head>
<body>
<?php $role = session('role'); ?>
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand fw-bold" href="<?= site_url('/') ?>"><i class="bi bi-ticket-perforated text-warning"></i> TIKETIN</a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
    <div id="nav" class="collapse navbar-collapse">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="<?= site_url('events') ?>">Acara</a></li>
        <?php if ($role === 'customer'): ?>
          <li class="nav-item"><a class="nav-link" href="<?= site_url('customer/bookings') ?>">Pemesanan</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= site_url('customer/tickets') ?>">Tiket Saya</a></li>
        <?php endif; ?>
        <?php if (in_array($role, ['admin', 'organizer'], true)): ?>
          <li class="nav-item"><a class="nav-link" href="<?= site_url('admin/dashboard') ?>">Dashboard</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= site_url('admin/events') ?>">Acara Saya</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= site_url('admin/bookings') ?>">Booking</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= site_url('admin/reports') ?>">Laporan</a></li>
        <?php endif; ?>
        <?php if ($role === 'admin'): ?>
          <li class="nav-item"><a class="nav-link" href="<?= site_url('admin/users') ?>">Pengguna</a></li>
        <?php endif; ?>
        <?php if (in_array($role, ['admin', 'organizer', 'officer'], true)): ?>
          <li class="nav-item"><a class="nav-link" href="<?= site_url('officer/checkin') ?>">Check-in</a></li>
        <?php endif; ?>
      </ul>
      <div class="d-flex align-items-center gap-2 text-white">
        <?php if (session('user_id')): ?>
          <span class="small"><i class="bi bi-person-circle"></i> <?= esc(session('name')) ?> (<?= esc($role) ?>)</span>
          <form method="post" action="<?= site_url('logout') ?>"><?= csrf_field() ?><button class="btn btn-sm btn-outline-light">Logout</button></form>
        <?php else: ?>
          <a class="btn btn-sm btn-outline-light" href="<?= site_url('login') ?>">Login</a>
          <a class="btn btn-sm btn-accent" href="<?= site_url('register') ?>">Daftar</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>
<main class="container py-4">
  <?php if (session('success')): ?><div class="alert alert-success"><?= esc(session('success')) ?></div><?php endif; ?>
  <?php if (session('error')): ?><div class="alert alert-danger"><?= esc(session('error')) ?></div><?php endif; ?>
  <?php if (session('errors')): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach ((array) session('errors') as $e): ?><li><?= esc($e) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
  <?= $this->renderSection('content') ?>
</main>
<footer class="text-center text-muted small py-4">&copy; <?= date('Y') ?> TIKETIN - Online Ticket Booking System</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
