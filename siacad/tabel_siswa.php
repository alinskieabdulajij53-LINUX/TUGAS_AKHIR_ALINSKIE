<?php
require_once 'koneksi.php';
require_once 'auth.php';
require_login(['admin']);

$data = rows(q($koneksi,
    "SELECT siswa.*, users.username FROM siswa LEFT JOIN users ON users.id = siswa.user_id ORDER BY siswa.id"));

$judul = 'Daftar Siswa';
require 'header.php';
?>
<h1 class="text-center fw-semibold mb-4">Daftar Siswa</h1>
<div class="text-end mb-2"><a href="form_siswa.php" class="btn btn-primary btn-sm">+ Tambah Siswa</a></div>
<table class="table table-striped table-hover align-middle datatable">
  <thead><tr><th>No</th><th>NIS</th><th>Nama</th><th>Kelas</th><th>JK</th><th>Username</th><th class="no-sort">Aksi</th></tr></thead>
  <tbody>
  <?php $no = 1; foreach ($data as $s): ?>
    <tr>
      <td class="fw-bold"><?= $no++ ?></td>
      <td><?= e($s['nis']) ?></td>
      <td><?= e($s['nama']) ?></td>
      <td><?= e($s['kelas']) ?></td>
      <td><?= e($s['jenis_kelamin']) ?></td>
      <td><?= e($s['username'] ?? '-') ?></td>
      <td class="text-nowrap">
        <a href="form_siswa.php?id=<?= (int)$s['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
        <?= btn_hapus('hapus_siswa.php', $s['id'], 'Yakin menghapus siswa ' . $s['nama'] . '? Nilai dan data mengajarnya ikut terhapus.') ?>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php require 'footer.php'; ?>
