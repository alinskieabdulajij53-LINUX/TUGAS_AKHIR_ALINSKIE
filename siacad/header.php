<?php
// Dipakai semua halaman setelah login: set $judul (opsional $lebar) lalu require 'header.php'
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/auth.php';
$judul = $judul ?? 'SIPN';
$lebar = $lebar ?? 960;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($judul) ?> - SIPN</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/datatables.net-bs5@1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <style>
    .dropdown-menu { border-radius: .5rem; }
    table.dataTable thead th { white-space: nowrap; }
    .avatar { width:96px;height:96px;border-radius:50%;background:#0d6efd;color:#fff;display:flex;align-items:center;justify-content:center;font-size:44px;font-weight:700;margin:0 auto 1rem;box-shadow:0 4px 10px rgba(0,0,0,.12); }
    body { background:#f4f6fa; }
    .admin-main { min-height:100vh; margin-left:250px; }
    .admin-topbar { min-height:76px; background:#fff; border-bottom:1px solid #e9edf3; padding:14px 28px; display:flex; align-items:center; justify-content:space-between; position:sticky; top:0; z-index:10; }
    .admin-content { padding:28px; }
    .admin-sidebar { width:250px; position:fixed; inset:0 auto 0 0; background:#17243a; color:#fff; padding:24px 16px; overflow-y:auto; z-index:20; }
    .admin-brand { font-size:22px; font-weight:700; padding:0 12px 28px; border-bottom:1px solid #344157; margin-bottom:22px; }
    .admin-brand small { display:block; color:#aebbd0; font-size:11px; font-weight:400; letter-spacing:1px; margin-top:4px; }
    .admin-sidebar .menu-label { color:#9eacc2; font-size:11px; text-transform:uppercase; letter-spacing:1px; padding:12px; }
    .admin-sidebar a { display:flex; align-items:center; gap:12px; color:#dce4f0; text-decoration:none; padding:11px 12px; border-radius:8px; margin:4px 0; font-size:14px; }
    .admin-sidebar a:hover, .admin-sidebar a.active { background:#2c4262; color:#fff; }
    .admin-sidebar a.active { box-shadow:inset 3px 0 #70a5ff; }
    .admin-sidebar .sidebar-bottom { border-top:1px solid #344157; margin-top:28px; padding-top:16px; }
    .stat-card { border:0; border-radius:14px; box-shadow:0 3px 16px rgba(20,40,70,.06); }
    @media(max-width:767px) {
      .admin-sidebar { position:relative; width:100%; min-height:auto; padding:14px; }
      .admin-brand { padding:0 8px 12px; margin-bottom:8px; }
      .admin-sidebar nav { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:2px 8px; }
      .admin-sidebar .menu-label { grid-column:1/-1; padding:8px; }
      .admin-sidebar .sidebar-bottom { margin-top:10px; padding-top:8px; }
      .admin-main { margin-left:0; }
      .admin-topbar { padding:12px 16px; }
      .admin-content { padding:16px; }
    }
  </style>
</head>
<body>
<?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
  <?php require __DIR__ . '/admin_sidebar.php'; ?>
  <main class="admin-main">
    <div class="admin-topbar">
      <div>
        <div class="small text-secondary">Sistem Informasi Akademik</div>
        <strong><?= e($judul) ?></strong>
      </div>
      <div class="dropdown">
        <button class="btn btn-light border dropdown-toggle" data-bs-toggle="dropdown">
          <?= e(nama_tampil()) ?> <span class="badge bg-primary">Admin</span>
        </button>
        <ul class="dropdown-menu dropdown-menu-end">
          <li><a class="dropdown-item" href="profile.php">Profil</a></li>
          <li><a class="dropdown-item" href="pengaturan.php">Pengaturan</a></li>
          <li><hr class="dropdown-divider"></li>
          <li><a class="dropdown-item text-danger" href="logout.php">Logout</a></li>
        </ul>
      </div>
    </div>
    <div class="admin-content">
<?php else: ?>
  <?php require __DIR__ . '/navbar.php'; ?>
  <div class="container my-4" style="max-width: <?= (int)$lebar ?>px;">
<?php endif; ?>
<?php if (!empty($_SESSION['flash'])): [$ft, $fm] = $_SESSION['flash']; unset($_SESSION['flash']); ?>
  <div class="alert alert-<?= e($ft) ?> alert-dismissible fade show" role="alert">
    <?= e($fm) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
  </div>
<?php endif; ?>
