<?php
require_once 'auth.php';
if (!empty($_SESSION['login'])) redirect('index.php');
$judul = 'Register';
$kolom = 'col-md-7 col-lg-5';
$f = $_SESSION['reg_old'] ?? []; unset($_SESSION['reg_old']);
$error = $_GET['error'] ?? '';
ob_start();
?>
<h4 class="text-center fw-semibold mb-1">Register Akun Siswa</h4>
<p class="text-center text-muted small mb-4">Akun guru dan admin dibuat oleh admin.</p>
<?php if ($error): ?><div class="alert alert-danger py-2"><?= e($error) ?></div><?php endif; ?>
<form action="aksi_register.php" method="POST">
  <div class="mb-3">
    <label class="form-label">Nama Lengkap</label>
    <input type="text" name="nama" class="form-control" maxlength="100" value="<?= e($f['nama'] ?? '') ?>" required>
  </div>
  <div class="row">
    <div class="col-md-6 mb-3">
      <label class="form-label">NIS</label>
      <input type="text" name="nis" class="form-control" maxlength="10" value="<?= e($f['nis'] ?? '') ?>" required>
    </div>
    <div class="col-md-6 mb-3">
      <label class="form-label">Kelas</label>
      <input type="text" name="kelas" class="form-control" maxlength="10" placeholder="Contoh: XI RPL 1" value="<?= e($f['kelas'] ?? '') ?>" required>
    </div>
  </div>
  <div class="mb-3">
    <label class="form-label">Jenis Kelamin</label>
    <select name="jenis_kelamin" class="form-select" required>
      <option value="L" <?= ($f['jenis_kelamin'] ?? '') === 'L' ? 'selected' : '' ?>>Laki-laki</option>
      <option value="P" <?= ($f['jenis_kelamin'] ?? '') === 'P' ? 'selected' : '' ?>>Perempuan</option>
    </select>
  </div>
  <div class="mb-3">
    <label class="form-label">Username</label>
    <input type="text" name="username" class="form-control" maxlength="50" value="<?= e($f['username'] ?? '') ?>" required>
  </div>
  <div class="mb-4">
    <label class="form-label">Password (minimal 6 karakter)</label>
    <input type="password" name="password" class="form-control" minlength="6" required>
  </div>
  <button type="submit" class="btn btn-success w-100 mb-3">Daftar</button>
</form>
<div class="text-center small">Sudah punya akun? <a href="login.php">Login di sini</a></div>
<?php
$isi = ob_get_clean();
require '_auth_layout.php';
