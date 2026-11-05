<?php
require_once 'koneksi.php';
require_once 'auth.php';
require_login(['admin']);

$id   = isset($_GET['id']) ? (int)$_GET['id'] : null;   // id tabel siswa
$edit = $id !== null;
$det  = ['username' => ''];
if ($edit) {
    $det = one(q($koneksi, "SELECT siswa.*, users.username FROM siswa LEFT JOIN users ON users.id = siswa.user_id WHERE siswa.id = ?", 'i', [$id]));
    if (!$det) { flash('danger', 'Siswa tidak ditemukan.'); redirect('tabel_siswa.php'); }
}

$galat = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    [$ok, $pesan] = simpan_akun($koneksi, 'siswa', $edit ? (int)$det['user_id'] : null, $_POST);
    if ($ok) { flash('success', $edit ? 'Data siswa berhasil diubah.' : 'Siswa berhasil ditambahkan.'); redirect('tabel_siswa.php'); }
    $galat = $pesan;
    $det = $_POST;
}

$judul = $edit ? 'Edit Siswa' : 'Tambah Siswa';
$lebar = 680;
require 'header.php';
?>
<h1 class="text-center fw-semibold mb-4"><?= e($judul) ?></h1>
<div class="card shadow-sm border-0"><div class="card-body p-4">
  <?php if ($galat): ?><div class="alert alert-danger"><?= e($galat) ?></div><?php endif; ?>
  <form method="post" autocomplete="off">
    <?= csrf_field() ?>
    <h5 class="text-primary mb-3">Data Akun</h5>
    <div class="row">
      <div class="col-md-6 mb-3"><label class="form-label">Username</label>
        <input type="text" name="username" class="form-control" maxlength="50" value="<?= e($det['username'] ?? '') ?>" required></div>
      <div class="col-md-6 mb-3"><label class="form-label">Password <?= $edit ? '<small class="text-muted">(kosongkan jika tidak diubah)</small>' : '' ?></label>
        <input type="password" name="password" class="form-control" minlength="6" <?= $edit ? '' : 'required' ?> placeholder="Minimal 6 karakter"></div>
    </div>
    <hr><h5 class="text-primary mb-3">Data Siswa</h5>
    <?= field_detail('siswa', $det) ?>
    <div class="d-flex gap-2 mt-4">
      <button class="btn btn-primary px-4">Simpan</button>
      <a href="tabel_siswa.php" class="btn btn-secondary px-4">Batal</a>
    </div>
  </form>
</div></div>
<?php require 'footer.php'; ?>
