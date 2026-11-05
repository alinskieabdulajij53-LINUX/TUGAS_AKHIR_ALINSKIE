<?php
require_once 'koneksi.php';
require_once 'auth.php';
require_login(['admin']);

// Mengambil jumlah data untuk kartu ringkasan.
$total_user = (int) one(q($koneksi, "SELECT COUNT(*) AS total FROM users"))['total'];
$total_siswa = (int) one(q($koneksi, "SELECT COUNT(*) AS total FROM siswa"))['total'];
$total_guru = (int) one(q($koneksi, "SELECT COUNT(*) AS total FROM guru"))['total'];
$total_mapel = (int) one(q($koneksi, "SELECT COUNT(*) AS total FROM mapel"))['total'];
$total_mengajar = (int) one(q($koneksi, "SELECT COUNT(*) AS total FROM mengajar"))['total'];

$judul = 'Dashboard Admin';
require 'header.php';
?>

<div class="mb-4">
    <h3 class="fw-bold mb-1">Dashboard</h3>
    <p class="text-secondary mb-0">Selamat datang, <?= e(nama_tampil()) ?>. Berikut ringkasan data akademik.</p>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl">
        <div class="card stat-card h-100"><div class="card-body">
            <div class="text-secondary small">Total User</div>
            <div class="fs-2 fw-bold"><?= $total_user ?></div>
            <a href="daftar_user.php" class="small text-decoration-none">Lihat data <i class="bi bi-arrow-right"></i></a>
        </div></div>
    </div>
    <div class="col-sm-6 col-xl">
        <div class="card stat-card h-100"><div class="card-body">
            <div class="text-secondary small">Total Siswa</div>
            <div class="fs-2 fw-bold"><?= $total_siswa ?></div>
            <a href="tabel_siswa.php" class="small text-decoration-none">Lihat data <i class="bi bi-arrow-right"></i></a>
        </div></div>
    </div>
    <div class="col-sm-6 col-xl">
        <div class="card stat-card h-100"><div class="card-body">
            <div class="text-secondary small">Total Guru</div>
            <div class="fs-2 fw-bold"><?= $total_guru ?></div>
            <a href="tabel_guru.php" class="small text-decoration-none">Lihat data <i class="bi bi-arrow-right"></i></a>
        </div></div>
    </div>
    <div class="col-sm-6 col-xl">
        <div class="card stat-card h-100"><div class="card-body">
            <div class="text-secondary small">Mata Pelajaran</div>
            <div class="fs-2 fw-bold"><?= $total_mapel ?></div>
            <a href="tabel_mapel.php" class="small text-decoration-none">Lihat data <i class="bi bi-arrow-right"></i></a>
        </div></div>
    </div>
    <div class="col-sm-6 col-xl">
        <div class="card stat-card h-100"><div class="card-body">
            <div class="text-secondary small">Data Mengajar</div>
            <div class="fs-2 fw-bold"><?= $total_mengajar ?></div>
            <a href="tabel_mengajar.php" class="small text-decoration-none">Lihat data <i class="bi bi-arrow-right"></i></a>
        </div></div>
    </div>
</div>

<div class="card stat-card">
    <div class="card-body p-4">
        <h5 class="fw-bold mb-3">Akses Cepat</h5>
        <div class="d-flex flex-wrap gap-2">
            <a href="form_user.php" class="btn btn-primary"><i class="bi bi-person-plus me-1"></i>Tambah User</a>
            <a href="form_siswa.php" class="btn btn-outline-primary"><i class="bi bi-mortarboard me-1"></i>Tambah Siswa</a>
            <a href="form_guru.php" class="btn btn-outline-primary"><i class="bi bi-person-workspace me-1"></i>Tambah Guru</a>
            <a href="form_mapel.php" class="btn btn-outline-primary"><i class="bi bi-book me-1"></i>Tambah Mapel</a>
        </div>
    </div>
</div>

<?php require 'footer.php'; ?>
