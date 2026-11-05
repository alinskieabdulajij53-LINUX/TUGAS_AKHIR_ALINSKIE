<?php
$role = $_SESSION['role'] ?? '';
$cur  = basename($_SERVER['PHP_SELF']);

// Menu per role. Item berbentuk [label, href] atau [label, [[label, href] | 'sep', ...]] (dropdown)
$menu = [['Home', beranda($role)]];
if ($role === 'admin') {
    $menu[] = ['User', [
        ['Daftar User',   'daftar_user.php'],
        ['Daftar User 2', 'daftar_user2.php'],
        'sep',
        ['Tambah User 1', 'form_user.php?v=1'],
        ['Tambah User 2', 'form_user.php?v=2'],
        ['Tambah User 3', 'form_user.php?v=3'],
    ]];
    $menu[] = ['Siswa',    [['Daftar Siswa',    'tabel_siswa.php'],    'sep', ['Tambah Siswa',    'form_siswa.php']]];
    $menu[] = ['Guru',     [['Daftar Guru',     'tabel_guru.php'],     'sep', ['Tambah Guru',     'form_guru.php']]];
    $menu[] = ['Mapel',    [['Daftar Mapel',    'tabel_mapel.php'],    'sep', ['Tambah Mapel',    'form_mapel.php']]];
    $menu[] = ['Mengajar', [['Daftar Mengajar', 'tabel_mengajar.php'], 'sep', ['Tambah Mengajar', 'form_mengajar.php']]];
} elseif ($role === 'guru') {
    $menu[] = ['Nilai Siswa', 'nilai_siswa.php'];
} elseif ($role === 'siswa') {
    $menu[] = ['Nilai Siswa', 'lihat_nilai.php'];
}
// Halaman anak ikut menandai menu induk sebagai aktif
$induk = ['kelola_nilai.php' => 'nilai_siswa.php', 'form_nilai.php' => 'nilai_siswa.php'];
$cur_aktif = $induk[$cur] ?? $cur;

function menu_aktif($href, $cur) {
    $f = basename(parse_url($href, PHP_URL_PATH));
    if ($f !== $cur) return false;
    if (strpos($href, 'v=') !== false) return strpos($href, 'v=' . ($_GET['v'] ?? '')) !== false;
    return true;
}
?>
<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand" href="<?= e(beranda($role)) ?>">SIPN</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuUtama" aria-controls="menuUtama" aria-expanded="false" aria-label="Buka menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="menuUtama">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <?php foreach ($menu as [$label, $tujuan]): ?>
          <?php if (is_array($tujuan)):
            $aktif = false;
            foreach ($tujuan as $it) if (is_array($it) && menu_aktif($it[1], $cur)) $aktif = true; ?>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle <?= $aktif ? 'active' : '' ?>" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"><?= e($label) ?></a>
              <ul class="dropdown-menu">
                <?php foreach ($tujuan as $it): ?>
                  <?php if ($it === 'sep'): ?><li><hr class="dropdown-divider"></li>
                  <?php else: ?><li><a class="dropdown-item" href="<?= e($it[1]) ?>"><?= e($it[0]) ?></a></li><?php endif; ?>
                <?php endforeach; ?>
              </ul>
            </li>
          <?php else: ?>
            <li class="nav-item"><a class="nav-link <?= basename($tujuan) === $cur_aktif ? 'active' : '' ?>" href="<?= e($tujuan) ?>"><?= e($label) ?></a></li>
          <?php endif; ?>
        <?php endforeach; ?>
      </ul>
      <form class="d-flex me-3" role="search" action="search.php" method="get">
        <input class="form-control me-2" type="search" name="q" placeholder="Search" aria-label="Search" value="<?= e($cur === 'search.php' ? ($_GET['q'] ?? '') : '') ?>">
        <button class="btn btn-outline-success" type="submit">Search</button>
      </form>
      <ul class="navbar-nav mb-2 mb-lg-0">
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"><?= e(nama_tampil()) ?> ( <?= e($role) ?> )</a>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="profile.php">Profile</a></li>
            <li><a class="dropdown-item" href="pengaturan.php">Pengaturan</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger" href="logout.php">Logout</a></li>
          </ul>
        </li>
      </ul>
    </div>
  </div>
</nav>
