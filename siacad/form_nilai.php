<?php
// Guru: input / edit nilai satu siswa pada satu mapel
require_once 'koneksi.php';
require_once 'auth.php';
require_login(['guru']);

$g = guru_saya($koneksi);
$mid = (int)($_GET['mapel'] ?? 0);
$sid = (int)($_GET['siswa'] ?? 0);
$kelas = trim($_GET['kelas'] ?? '');
$balik = 'kelola_nilai.php?mapel=' . $mid . '&kelas=' . urlencode($kelas);

$mapel = one(q($koneksi, "SELECT * FROM mapel WHERE id = ? AND guru_id = ?", 'ii', [$mid, (int)($g['id'] ?? 0)]));
$siswa = one(q($koneksi, "SELECT siswa.* FROM siswa JOIN mengajar ON mengajar.siswa_id = siswa.id WHERE siswa.id = ? AND mengajar.mapel_id = ?", 'ii', [$sid, $mid]));
if (!$mapel || !$siswa) { flash('danger', 'Data siswa/mapel tidak valid.'); redirect('nilai_siswa.php'); }

$n = one(q($koneksi, "SELECT * FROM nilai_rapor WHERE siswa_id = ? AND mapel_id = ?", 'ii', [$sid, $mid]));
$edit = (bool)$n;
$f = $n ?: ['nilai_kkm' => 75, 'nilai_pengetahuan' => '', 'nilai_keterampilan' => ''];

$galat = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $vals = [];
    foreach (['nilai_kkm', 'nilai_pengetahuan', 'nilai_keterampilan'] as $k) {
        $v = trim($_POST[$k] ?? '');
        $f[$k] = $v;
        if ($v === '' || !ctype_digit($v) || (int)$v > 100) $galat = 'Semua nilai harus berupa angka bulat 0 - 100.';
        $vals[$k] = (int)$v;
    }
    if (!$galat) {
        $ket = keterangan_nilai($vals['nilai_kkm'], $vals['nilai_pengetahuan'], $vals['nilai_keterampilan']);
        $ok = $edit
            ? q($koneksi, "UPDATE nilai_rapor SET nilai_kkm = ?, nilai_pengetahuan = ?, nilai_keterampilan = ?, Keterangan = ? WHERE id = ?",
                'iiisi', [$vals['nilai_kkm'], $vals['nilai_pengetahuan'], $vals['nilai_keterampilan'], $ket, $n['id']])
            : q($koneksi, "INSERT INTO nilai_rapor (siswa_id, mapel_id, nilai_kkm, nilai_pengetahuan, nilai_keterampilan, Keterangan) VALUES (?, ?, ?, ?, ?, ?)",
                'iiiiis', [$sid, $mid, $vals['nilai_kkm'], $vals['nilai_pengetahuan'], $vals['nilai_keterampilan'], $ket]);
        if ($ok) { flash('success', 'Nilai ' . $siswa['nama'] . ' berhasil disimpan (' . $ket . ').'); redirect($balik); }
        $galat = 'Gagal menyimpan: ' . db_error();
    }
}

$judul = ($edit ? 'Edit' : 'Input') . ' Nilai';
$lebar = 620;
require 'header.php';
?>
<h1 class="text-center fw-semibold mb-1"><?= e($judul) ?></h1>
<p class="text-center text-muted mb-4"><?= e($siswa['nama']) ?> (<?= e($siswa['nis']) ?>) &middot; <?= e($mapel['nama_mapel']) ?></p>
<div class="card shadow-sm border-0"><div class="card-body p-4">
  <?php if ($galat): ?><div class="alert alert-danger"><?= e($galat) ?></div><?php endif; ?>
  <form method="post">
    <?= csrf_field() ?>
    <div class="mb-3"><label class="form-label">Nilai KKM</label>
      <input type="number" name="nilai_kkm" class="form-control" min="0" max="100" value="<?= e($f['nilai_kkm']) ?>" required></div>
    <div class="row">
      <div class="col-md-6 mb-3"><label class="form-label">Nilai Pengetahuan</label>
        <input type="number" name="nilai_pengetahuan" class="form-control" min="0" max="100" value="<?= e($f['nilai_pengetahuan']) ?>" required autofocus></div>
      <div class="col-md-6 mb-3"><label class="form-label">Nilai Keterampilan</label>
        <input type="number" name="nilai_keterampilan" class="form-control" min="0" max="100" value="<?= e($f['nilai_keterampilan']) ?>" required></div>
    </div>
    <div class="form-text mb-3">Keterangan dihitung otomatis: rata-rata (pengetahuan + keterampilan) / 2 &ge; KKM = <strong>Lulus</strong>.</div>
    <div class="d-flex gap-2 mt-3">
      <button class="btn btn-primary px-4">Simpan</button>
      <a href="<?= e($balik) ?>" class="btn btn-secondary px-4">Batal</a>
    </div>
  </form>
</div></div>
<?php require 'footer.php'; ?>
