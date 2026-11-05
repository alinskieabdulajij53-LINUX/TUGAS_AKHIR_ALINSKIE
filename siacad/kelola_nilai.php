<?php
// Guru: daftar siswa satu kelas pada satu mapel + CRUD nilainya
require_once 'koneksi.php';
require_once 'auth.php';
require_login(['guru']);

$g = guru_saya($koneksi);
$mid = (int)($_GET['mapel'] ?? 0);
$kelas = trim($_GET['kelas'] ?? '');
$mapel = one(q($koneksi, "SELECT * FROM mapel WHERE id = ? AND guru_id = ?", 'ii', [$mid, (int)($g['id'] ?? 0)]));
if (!$mapel) { flash('danger', 'Mapel tidak ditemukan atau bukan mapel Anda.'); redirect('nilai_siswa.php'); }

$data = rows(q($koneksi,
    "SELECT siswa.id AS siswa_id, siswa.nis, siswa.nama, n.id AS nilai_id, n.nilai_kkm, n.nilai_pengetahuan, n.nilai_keterampilan, n.Keterangan
     FROM mengajar
     JOIN siswa ON siswa.id = mengajar.siswa_id
     LEFT JOIN nilai_rapor n ON n.siswa_id = siswa.id AND n.mapel_id = mengajar.mapel_id
     WHERE mengajar.mapel_id = ? AND siswa.kelas = ?
     ORDER BY siswa.nama", 'is', [$mid, $kelas]));

$judul = 'Nilai ' . $mapel['nama_mapel'] . ' ' . $kelas;
$lebar = 1100;
require 'header.php';
?>
<h1 class="text-center fw-semibold mb-1">Daftar Siswa Kelas <?= e($kelas) ?></h1>
<p class="text-center text-muted mb-4">Mata Pelajaran: <strong><?= e($mapel['nama_mapel']) ?></strong></p>
<div class="mb-2"><a href="nilai_siswa.php" class="btn btn-outline-secondary btn-sm">&larr; Kembali</a></div>
<table class="table table-striped table-hover align-middle datatable">
  <thead><tr><th>No</th><th>NIS</th><th>Nama</th><th>KKM</th><th>Pengetahuan</th><th>Keterampilan</th><th>Rata-rata</th><th>Keterangan</th><th class="no-sort">Aksi</th></tr></thead>
  <tbody>
  <?php $no = 1; foreach ($data as $r): $sudah = $r['nilai_id'] !== null;
        $url = 'form_nilai.php?mapel=' . $mid . '&siswa=' . (int)$r['siswa_id'] . '&kelas=' . urlencode($kelas); ?>
    <tr>
      <td class="fw-bold"><?= $no++ ?></td>
      <td><?= e($r['nis']) ?></td>
      <td><?= e($r['nama']) ?></td>
      <?php if ($sudah): ?>
        <td><?= (int)$r['nilai_kkm'] ?></td><td><?= (int)$r['nilai_pengetahuan'] ?></td><td><?= (int)$r['nilai_keterampilan'] ?></td>
        <td class="fw-bold"><?= number_format(rata2($r['nilai_pengetahuan'], $r['nilai_keterampilan']), 2) ?></td>
        <td><span class="badge <?= $r['Keterangan'] === 'Lulus' ? 'text-bg-success' : 'text-bg-danger' ?>"><?= e($r['Keterangan']) ?></span></td>
        <td class="text-nowrap">
          <a href="<?= e($url) ?>" class="btn btn-warning btn-sm">Edit</a>
          <?= btn_hapus('hapus_nilai.php', $r['nilai_id'], 'Hapus nilai ' . $r['nama'] . '?') ?>
        </td>
      <?php else: ?>
        <td>-</td><td>-</td><td>-</td><td>-</td>
        <td><span class="badge text-bg-secondary">Belum dinilai</span></td>
        <td><a href="<?= e($url) ?>" class="btn btn-primary btn-sm">Input Nilai</a></td>
      <?php endif; ?>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php require 'footer.php'; ?>
