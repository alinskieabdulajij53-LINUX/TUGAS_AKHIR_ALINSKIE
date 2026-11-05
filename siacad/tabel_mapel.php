<?php
require_once 'koneksi.php';
require_once 'auth.php';
require_login(['admin']);

$data = rows(q($koneksi,
    "SELECT mapel.*, guru.nama AS guru,
            (SELECT COUNT(*) FROM mengajar WHERE mengajar.mapel_id = mapel.id) AS jml_siswa
     FROM mapel LEFT JOIN guru ON guru.id = mapel.guru_id ORDER BY mapel.id"));

$judul = 'Daftar Mapel';
require 'header.php';
?>
<h1 class="text-center fw-semibold mb-4">Daftar Mata Pelajaran</h1>
<div class="text-end mb-2"><a href="form_mapel.php" class="btn btn-primary btn-sm">+ Tambah Mapel</a></div>
<table class="table table-striped table-hover align-middle datatable">
  <thead><tr><th>No</th><th>Kode</th><th>Mata Pelajaran</th><th>Guru Pengampu</th><th>Jumlah Siswa</th><th class="no-sort">Aksi</th></tr></thead>
  <tbody>
  <?php $no = 1; foreach ($data as $m): ?>
    <tr>
      <td class="fw-bold"><?= $no++ ?></td>
      <td><?= e($m['kode_mapel']) ?></td>
      <td><?= e($m['nama_mapel']) ?></td>
      <td><?= e($m['guru'] ?? '-') ?></td>
      <td><?= (int)$m['jml_siswa'] ?></td>
      <td class="text-nowrap">
        <a href="form_mapel.php?id=<?= (int)$m['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
        <?= btn_hapus('hapus_mapel.php', $m['id'], 'Yakin menghapus mapel ' . $m['nama_mapel'] . '? Data mengajar dan nilainya ikut terhapus.') ?>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php require 'footer.php'; ?>
