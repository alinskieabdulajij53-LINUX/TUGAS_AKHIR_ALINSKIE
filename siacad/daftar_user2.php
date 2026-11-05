<?php
// Daftar User 2 = tampilan ringkasan per role dengan detail NIS/NIP, kelas, dan tanggal dibuat
require_once 'koneksi.php';
require_once 'auth.php';
require_login(['admin']);

$filter = $_GET['role'] ?? 'semua';
if (!in_array($filter, ['semua', 'admin', 'guru', 'siswa'], true)) $filter = 'semua';

$jumlah = ['semua' => 0, 'admin' => 0, 'guru' => 0, 'siswa' => 0];
foreach (rows(q($koneksi, "SELECT role, COUNT(*) AS n FROM users GROUP BY role")) as $r) {
    $jumlah[$r['role']] = (int)$r['n'];
    $jumlah['semua'] += (int)$r['n'];
}

$sql = "SELECT users.id, users.username, users.role, users.created_at,
               COALESCE(siswa.nama, guru.nama) AS nama,
               COALESCE(siswa.nis, guru.nip) AS nomor_induk,
               siswa.kelas, COALESCE(siswa.jenis_kelamin, guru.jenis_kelamin) AS jk
        FROM users
        LEFT JOIN siswa ON users.id = siswa.user_id
        LEFT JOIN guru  ON users.id = guru.user_id";
$data = $filter === 'semua'
    ? rows(q($koneksi, $sql . " ORDER BY users.id"))
    : rows(q($koneksi, $sql . " WHERE users.role = ? ORDER BY users.id", 's', [$filter]));

$judul = 'Daftar User 2';
$lebar = 1100;
require 'header.php';
?>
<h1 class="text-center fw-semibold mb-4">Daftar User 2</h1>
<ul class="nav nav-pills justify-content-center mb-4">
  <?php foreach (['semua' => 'Semua', 'admin' => 'Admin', 'guru' => 'Guru', 'siswa' => 'Siswa'] as $k => $lbl): ?>
    <li class="nav-item"><a class="nav-link <?= $filter === $k ? 'active' : '' ?>" href="?role=<?= $k ?>"><?= $lbl ?> <span class="badge text-bg-light"><?= $jumlah[$k] ?></span></a></li>
  <?php endforeach; ?>
</ul>
<table class="table table-striped table-hover align-middle datatable">
  <thead>
    <tr><th>No</th><th>Username</th><th>Role</th><th>Nama</th><th>NIS / NIP</th><th>Kelas</th><th>JK</th><th>Dibuat</th><th class="no-sort">Aksi</th></tr>
  </thead>
  <tbody>
  <?php $no = 1; foreach ($data as $u): ?>
    <tr>
      <td class="fw-bold"><?= $no++ ?></td>
      <td><?= e($u['username']) ?></td>
      <td><span class="badge <?= ['admin' => 'text-bg-dark', 'guru' => 'text-bg-success', 'siswa' => 'text-bg-primary'][$u['role']] ?>"><?= e($u['role']) ?></span></td>
      <td><?= e($u['nama'] ?? '-') ?></td>
      <td><?= e($u['nomor_induk'] ?? '-') ?></td>
      <td><?= e($u['kelas'] ?? '-') ?></td>
      <td><?= e($u['jk'] ?? '-') ?></td>
      <td class="text-nowrap"><?= e(substr((string)$u['created_at'], 0, 10)) ?></td>
      <td class="text-nowrap">
        <a href="form_user.php?id=<?= (int)$u['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
        <?php if ((int)$u['id'] !== (int)$_SESSION['id']): ?>
          <?= btn_hapus('hapus_user.php', $u['id'], 'Yakin ingin menghapus user ' . $u['username'] . '?') ?>
        <?php endif; ?>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php require 'footer.php'; ?>
