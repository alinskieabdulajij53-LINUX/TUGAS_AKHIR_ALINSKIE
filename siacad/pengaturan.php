<?php
// Pengaturan akun: ganti password
require_once 'koneksi.php';
require_once 'auth.php';
require_login();

$uid = (int)$_SESSION['id'];
$galat = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $lama = $_POST['password_lama'] ?? '';
    $baru = $_POST['password_baru'] ?? '';
    $ulang = $_POST['password_ulang'] ?? '';
    $u = one(q($koneksi, "SELECT password FROM users WHERE id = ?", 'i', [$uid]));
    $hash = $u['password'] ?? '';
    $cocok = (strlen($hash) === 60 && strpos($hash, '$2y$') === 0) ? password_verify($lama, $hash) : hash_equals($hash, $lama);
    if (!$cocok) $galat = 'Password lama salah.';
    elseif (strlen($baru) < 6) $galat = 'Password baru minimal 6 karakter.';
    elseif ($baru !== $ulang) $galat = 'Konfirmasi password baru tidak sama.';
    elseif (!q($koneksi, "UPDATE users SET password = ? WHERE id = ?", 'si', [password_hash($baru, PASSWORD_BCRYPT), $uid])) $galat = 'Gagal menyimpan: ' . db_error();
    else { flash('success', 'Password berhasil diganti.'); redirect('pengaturan.php'); }
}

$judul = 'Pengaturan';
$lebar = 560;
require 'header.php';
?>
<h1 class="text-center fw-semibold mb-4">Pengaturan</h1>
<div class="card shadow-sm border-0"><div class="card-body p-4">
  <h5 class="text-primary mb-3">Ganti Password</h5>
  <?php if ($galat): ?><div class="alert alert-danger"><?= e($galat) ?></div><?php endif; ?>
  <form method="post" autocomplete="off">
    <?= csrf_field() ?>
    <div class="mb-3"><label class="form-label">Password lama</label><input type="password" name="password_lama" class="form-control" required></div>
    <div class="mb-3"><label class="form-label">Password baru</label><input type="password" name="password_baru" class="form-control" minlength="6" required></div>
    <div class="mb-4"><label class="form-label">Ulangi password baru</label><input type="password" name="password_ulang" class="form-control" minlength="6" required></div>
    <button class="btn btn-primary w-100">Simpan password</button>
  </form>
</div></div>
<?php require 'footer.php'; ?>
