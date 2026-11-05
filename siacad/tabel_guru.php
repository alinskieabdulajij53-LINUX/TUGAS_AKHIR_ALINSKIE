<?php
require_once 'koneksi.php';
require_once 'auth.php';
require_login(['admin']);

$data = rows(q($koneksi,
    "SELECT guru.*, users.username,
            (SELECT COUNT(*) FROM mapel WHERE mapel.guru_id = guru.id) AS jml_mapel
     FROM guru LEFT JOIN users ON users.id = guru.user_id ORDER BY guru.id"));

$judul = 'Daftar Guru';
require 'header.php';
?>
<h1 class="text-center fw-semibold mb-4">Daftar Guru</h1>
<div class="text-end mb-2"><a href="form_guru.php" class="btn btn-primary btn-sm">+ Tambah Guru</a></div>
<table class="table table-striped table-hover align-middle datatable">
  <thead><tr><th>No</th><th>NIP</th><th>Nama</th><th>JK</th><th>Username</th><th>Jumlah Mapel</th><th class="no-sort">Aksi</th></tr></thead>
  <tbody>
  <?php $no = 1; foreach ($data as $g): ?>
    <tr>
      <td class="fw-bold"><?= $no++ ?></td>
      <td><?= e($g['nip']) ?></td>
      <td><?= e($g['nama']) ?></td>
      <td><?= e($g['jenis_kelamin']) ?></td>
      <td><?= e($g['username'] ?? '-') ?></td>
      <td><?= (int)$g['jml_mapel'] ?></td>
      <td class="text-nowrap">
        <a href="form_guru.php?id=<?= (int)$g['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
        <?= btn_hapus('hapus_guru.php', $g['id'], 'Yakin menghapus guru ' . $g['nama'] . '?') ?>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php require 'footer.php'; ?>
