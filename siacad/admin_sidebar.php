<?php
$halaman = basename($_SERVER['PHP_SELF']);
$menu = [
    ['Dashboard', 'admin_dashboard.php', 'bi-speedometer2'],
    ['Data User', 'daftar_user.php', 'bi-people'],
    ['Data Siswa', 'tabel_siswa.php', 'bi-mortarboard'],
    ['Data Guru', 'tabel_guru.php', 'bi-person-workspace'],
    ['Mata Pelajaran', 'tabel_mapel.php', 'bi-book'],
    ['Data Mengajar', 'tabel_mengajar.php', 'bi-journal-check'],
];
?>
<aside class="admin-sidebar">
    <div class="admin-brand">
        <i class="bi bi-mortarboard-fill me-2"></i>SIPN
        <small>ADMINISTRATOR PANEL</small>
    </div>

    <div class="menu-label">Menu Utama</div>
    <nav>
        <?php foreach ($menu as $item): ?>
            <a href="<?= e($item[1]) ?>" class="<?= $halaman === $item[1] ? 'active' : '' ?>">
                <i class="bi <?= e($item[2]) ?>"></i>
                <span><?= e($item[0]) ?></span>
            </a>
        <?php endforeach; ?>
    </nav>

    <div class="menu-label">Tambah Data</div>
    <nav>
        <a href="form_user.php"><i class="bi bi-person-plus"></i><span>Tambah User</span></a>
        <a href="form_siswa.php"><i class="bi bi-plus-circle"></i><span>Tambah Siswa</span></a>
        <a href="form_guru.php"><i class="bi bi-person-add"></i><span>Tambah Guru</span></a>
        <a href="form_mapel.php"><i class="bi bi-journal-plus"></i><span>Tambah Mapel</span></a>
        <a href="form_mengajar.php"><i class="bi bi-plus-square"></i><span>Tambah Mengajar</span></a>
    </nav>

    <div class="sidebar-bottom">
        <a href="profile.php"><i class="bi bi-person-circle"></i><span>Profil Saya</span></a>
        <a href="pengaturan.php"><i class="bi bi-gear"></i><span>Pengaturan</span></a>
        <a href="logout.php" class="text-warning"><i class="bi bi-box-arrow-right"></i><span>Logout</span></a>
    </div>
</aside>
