<?php
// Siswa: melihat nilai sendiri
require_once 'koneksi.php';
require_once 'auth.php';
require_login(['siswa']);

$s = one(q($koneksi, "SELECT * FROM siswa WHERE user_id = ?", 'i', [$_SESSION['id']]));
$nilai = rows(q($koneksi,
    "SELECT n.*, m.nama_mapel
     FROM nilai_rapor n JOIN mapel m ON m.id = n.mapel_id
     WHERE n.siswa_id = ? ORDER BY m.nama_mapel", 'i', [(int)($s['id'] ?? 0)]));

$total = 0;
foreach ($nilai as $n) $total += rata2($n['nilai_pengetahuan'], $n['nilai_keterampilan']);
$rata = $nilai ? $total / count($nilai) : 0;

$judul = 'Nilai Siswa';
$lebar = 1100;
require 'header.php';
?>
<div class="text-center mb-4">
  <h1 class="fw-semibold">Nilai Siswa</h1>
  <h4 class="fw-semibold"><?= e($s['nama'] ?? $_SESSION['nama']) ?></h4>
  <div class="small">NIS: <strong><?= e($s['nis'] ?? '-') ?></strong></div>
  <div class="small">Kelas: <strong><?= e($s['kelas'] ?? '-') ?></strong></div>
</div>
<div class="card shadow-sm mx-auto text-center mb-4" style="max-width: 375px;">
  <div class="card-body">
    <h5 class="card-title">Rata-rata Nilai</h5>
    <div class="display-3 fw-light"><?= number_format($rata, 2) ?></div>
  </div>
</div>
<div class="card shadow-sm"><div class="card-body">
  <h4 class="fw-semibold mb-3">Daftar Nilai</h4>
  <table class="table table-striped table-hover align-middle datatable">
    <thead><tr><th>No</th><th>Mata Pelajaran</th><th>KKM</th><th>Pengetahuan</th><th>Keterampilan</th><th>Rata-rata</th><th>Keterangan</th></tr></thead>
    <tbody>
    <?php $no = 1; foreach ($nilai as $n): ?>
      <tr>
        <td><?= $no++ ?></td>
        <td><?= e($n['nama_mapel']) ?></td>
        <td><?= (int)$n['nilai_kkm'] ?></td>
        <td><?= (int)$n['nilai_pengetahuan'] ?></td>
        <td><?= (int)$n['nilai_keterampilan'] ?></td>
        <td class="fw-bold"><?= number_format(rata2($n['nilai_pengetahuan'], $n['nilai_keterampilan']), 2) ?></td>
        <td><?= e($n['Keterangan']) ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div></div>
<?php require 'footer.php'; ?>
