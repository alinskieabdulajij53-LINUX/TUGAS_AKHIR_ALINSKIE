<?php
// Home Guru = Daftar Guru (beserta mapel yang diampu)
require_once 'koneksi.php';
require_once 'auth.php';
require_login(['guru']);

$data = rows(q($koneksi,
    "SELECT users.username, users.role, guru.nama, mapel.nama_mapel
     FROM guru
     JOIN users ON users.id = guru.user_id
     LEFT JOIN mapel ON mapel.guru_id = guru.id
     ORDER BY mapel.nama_mapel, guru.nama"));

$judul = 'Daftar Guru';
require 'header.php';
?>
<h1 class="text-center fw-semibold mb-4">Daftar Guru</h1>
<table class="table table-striped table-hover align-middle datatable">
  <thead><tr><th>No</th><th>Username</th><th>Role</th><th>Nama</th><th>Mapel</th></tr></thead>
  <tbody>
  <?php $no = 1; foreach ($data as $g): ?>
    <tr>
      <td class="fw-bold"><?= $no++ ?></td>
      <td><?= e($g['username']) ?></td>
      <td><?= e($g['role']) ?></td>
      <td><?= e($g['nama']) ?></td>
      <td><?= e($g['nama_mapel'] ?? '-') ?></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php require 'footer.php'; ?>
