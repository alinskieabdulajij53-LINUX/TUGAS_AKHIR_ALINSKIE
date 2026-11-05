<?php
require_once 'koneksi.php';
require_once 'auth.php';
require_login(['admin']);

$id   = isset($_GET['id']) ? (int)$_GET['id'] : null;
$edit = $id !== null;
$m    = ['kode_mapel' => '', 'nama_mapel' => '', 'guru_id' => ''];
if ($edit) {
    $m = one(q($koneksi, "SELECT * FROM mapel WHERE id = ?", 'i', [$id]));
    if (!$m) { flash('danger', 'Mapel tidak ditemukan.'); redirect('tabel_mapel.php'); }
}
$guru = rows(q($koneksi, "SELECT id, nip, nama FROM guru ORDER BY nama"));

$galat = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $kode = trim($_POST['kode_mapel'] ?? '');
    $nama = trim($_POST['nama_mapel'] ?? '');
    $gid  = (int)($_POST['guru_id'] ?? 0);
    $m = ['kode_mapel' => $kode, 'nama_mapel' => $nama, 'guru_id' => $gid];
    if ($kode === '' || $nama === '' || strlen($kode) > 10 || strlen($nama) > 100) $galat = 'Kode (maks. 10 karakter) dan nama mapel wajib diisi.';
    elseif (!one(q($koneksi, "SELECT id FROM guru WHERE id = ?", 'i', [$gid]))) $galat = 'Pilih guru pengampu.';
    elseif (one(q($koneksi, "SELECT id FROM mapel WHERE kode_mapel = ? AND id <> ?", 'si', [$kode, (int)$id]))) $galat = 'Kode mapel sudah dipakai.';
    else {
        $ok = $edit
            ? q($koneksi, "UPDATE mapel SET kode_mapel = ?, nama_mapel = ?, guru_id = ? WHERE id = ?", 'ssii', [$kode, $nama, $gid, $id])
            : q($koneksi, "INSERT INTO mapel (kode_mapel, nama_mapel, guru_id) VALUES (?, ?, ?)", 'ssi', [$kode, $nama, $gid]);
        if ($ok) { flash('success', $edit ? 'Mapel berhasil diubah.' : 'Mapel berhasil ditambahkan.'); redirect('tabel_mapel.php'); }
        $galat = 'Gagal menyimpan: ' . db_error();
    }
}

$judul = $edit ? 'Edit Mapel' : 'Tambah Mapel';
$lebar = 680;
require 'header.php';
?>
<h1 class="text-center fw-semibold mb-4"><?= e($judul) ?></h1>
<div class="card shadow-sm border-0"><div class="card-body p-4">
  <?php if ($galat): ?><div class="alert alert-danger"><?= e($galat) ?></div><?php endif; ?>
  <form method="post">
    <?= csrf_field() ?>
    <div class="mb-3"><label class="form-label">Kode Mapel</label>
      <input type="text" name="kode_mapel" class="form-control" maxlength="10" placeholder="Contoh: MP001" value="<?= e($m['kode_mapel']) ?>" required></div>
    <div class="mb-3"><label class="form-label">Nama Mata Pelajaran</label>
      <input type="text" name="nama_mapel" class="form-control" maxlength="100" value="<?= e($m['nama_mapel']) ?>" required></div>
    <div class="mb-3"><label class="form-label">Guru Pengampu</label>
      <select name="guru_id" class="form-select" required>
        <option value="" disabled <?= $m['guru_id'] ? '' : 'selected' ?>>Pilih guru</option>
        <?php foreach ($guru as $g): ?><option value="<?= (int)$g['id'] ?>" <?= (int)$m['guru_id'] === (int)$g['id'] ? 'selected' : '' ?>><?= e($g['nama']) ?> (<?= e($g['nip']) ?>)</option><?php endforeach; ?>
      </select></div>
    <div class="d-flex gap-2 mt-4">
      <button class="btn btn-primary px-4">Simpan</button>
      <a href="tabel_mapel.php" class="btn btn-secondary px-4">Batal</a>
    </div>
  </form>
</div></div>
<?php require 'footer.php'; ?>
