<?php
// Home Siswa = Daftar Siswa sekelas
require_once 'koneksi.php';
require_once 'auth.php';
require_login(['siswa']);

$s = one(q($koneksi, "SELECT * FROM siswa WHERE user_id = ?", 'i', [$_SESSION['id']]));
$kelas = $s['kelas'] ?? '';
$data = rows(q($koneksi,
    "SELECT users.username, users.role, siswa.nama, siswa.kelas
     FROM siswa JOIN users ON users.id = siswa.user_id
     WHERE siswa.kelas = ? ORDER BY siswa.id", 's', [$kelas]));

$judul = 'Daftar Siswa Kelas ' . $kelas;
$lebar = 1000;
require 'header.php';
?>
<h1 class="text-center fw-semibold mb-4">Daftar Siswa Kelas <?= e($kelas) ?></h1>
<table class="table table-striped table-hover align-middle datatable">
  <thead><tr><th>No</th><th>Username</th><th>Role</th><th>Nama</th><th>Kelas</th></tr></thead>
  <tbody>
  <?php $no = 1; foreach ($data as $r): ?>
    <tr>
      <td class="fw-bold"><?= $no++ ?></td>
      <td><?= e($r['username']) ?></td>
      <td><?= e($r['role']) ?></td>
      <td><?= e($r['nama']) ?></td>
      <td><?= e($r['kelas']) ?></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php require 'footer.php'; ?>
