<?php
require_once 'auth.php';
if (!empty($_SESSION['login'])) redirect('index.php');
$judul = 'Login';
ob_start();
?>
<h4 class="text-center fw-semibold mb-4">Login</h4>
<?php if (($_GET['pesan'] ?? '') === 'gagal'): ?><div class="alert alert-danger py-2">Username atau password salah!</div><?php endif; ?>
<?php if (($_GET['pesan'] ?? '') === 'registered'): ?><div class="alert alert-success py-2">Registrasi berhasil! Silakan login.</div><?php endif; ?>
<?php if (($_GET['pesan'] ?? '') === 'logout'): ?><div class="alert alert-info py-2">Anda sudah logout.</div><?php endif; ?>
<form action="aksi_login.php" method="POST">
  <div class="mb-3">
    <label class="form-label" for="username">Username</label>
    <input type="text" id="username" name="username" class="form-control" required autofocus>
  </div>
  <div class="mb-4">
    <label class="form-label" for="password">Password</label>
    <input type="password" id="password" name="password" class="form-control" required>
  </div>
  <button type="submit" class="btn btn-primary w-100 mb-3">Login</button>
</form>
<div class="text-center small">Belum punya akun siswa? <a href="register.php">Register di sini</a></div>
<?php
$isi = ob_get_clean();
require '_auth_layout.php';
