<?php
// Guru: Daftar Kelas yang Diajar (per mapel + kelas)
require_once 'koneksi.php';
require_once 'auth.php';
require_login(['guru']);

$g = guru_saya($koneksi);
$data = rows(q($koneksi,
    "SELECT mapel.id AS mapel_id, mapel.nama_mapel, siswa.kelas, COUNT(*) AS jml
     FROM mapel
     JOIN mengajar ON mengajar.mapel_id = mapel.id
     JOIN siswa ON siswa.id = mengajar.siswa_id
     WHERE mapel.guru_id = ?
     GROUP BY mapel.id, mapel.nama_mapel, siswa.kelas
     ORDER BY siswa.kelas, mapel.nama_mapel", 'i', [(int)($g['id'] ?? 0)]));

$judul = 'Daftar Kelas yang Diajar';
require 'header.php';
?>
<h1 class="text-center fw-semibold mb-4">Daftar Kelas yang Diajar</h1>
<table class="table table-striped table-hover align-middle datatable">
  <thead><tr><th>No</th><th>Kelas</th><th>Mata Pelajaran</th><th>Jumlah Siswa</th><th class="no-sort">Aksi</th></tr></thead>
  <tbody>
  <?php $no = 1; foreach ($data as $r): ?>
    <tr>
      <td class="fw-bold"><?= $no++ ?></td>
      <td><?= e($r['kelas']) ?></td>
      <td><?= e($r['nama_mapel']) ?></td>
      <td><?= (int)$r['jml'] ?> siswa</td>
      <td><a href="kelola_nilai.php?mapel=<?= (int)$r['mapel_id'] ?>&kelas=<?= urlencode($r['kelas']) ?>" class="btn btn-primary btn-sm">Lihat</a></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php require 'footer.php'; ?>
