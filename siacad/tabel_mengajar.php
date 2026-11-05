<?php
require_once 'koneksi.php';
require_once 'auth.php';
require_login(['admin']);

$data = rows(q($koneksi,
    "SELECT mengajar.id, mapel.kode_mapel, mapel.nama_mapel, guru.nama AS guru, siswa.nama AS siswa, siswa.nis, siswa.kelas
     FROM mengajar
     JOIN mapel ON mapel.id = mengajar.mapel_id
     LEFT JOIN guru ON guru.id = mapel.guru_id
     JOIN siswa ON siswa.id = mengajar.siswa_id
     ORDER BY mengajar.id"));

$judul = 'Daftar Mengajar';
$lebar = 1100;
require 'header.php';
?>
<h1 class="text-center fw-semibold mb-4">Daftar Mengajar</h1>
<div class="text-end mb-2"><a href="form_mengajar.php" class="btn btn-primary btn-sm">+ Tambah Mengajar</a></div>
<table class="table table-striped table-hover align-middle datatable">
  <thead><tr><th>No</th><th>Mata Pelajaran</th><th>Guru</th><th>Siswa</th><th>NIS</th><th>Kelas</th><th class="no-sort">Aksi</th></tr></thead>
  <tbody>
  <?php $no = 1; foreach ($data as $r): ?>
    <tr>
      <td class="fw-bold"><?= $no++ ?></td>
      <td><?= e($r['nama_mapel']) ?> <small class="text-muted"><?= e($r['kode_mapel']) ?></small></td>
      <td><?= e($r['guru'] ?? '-') ?></td>
      <td><?= e($r['siswa']) ?></td>
      <td><?= e($r['nis']) ?></td>
      <td><?= e($r['kelas']) ?></td>
      <td class="text-nowrap">
        <a href="form_mengajar.php?id=<?= (int)$r['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
        <?= btn_hapus('hapus_mengajar.php', $r['id'], 'Hapus ' . $r['siswa'] . ' dari mapel ' . $r['nama_mapel'] . '? Nilainya pada mapel ini ikut terhapus.') ?>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php require 'footer.php'; ?>
