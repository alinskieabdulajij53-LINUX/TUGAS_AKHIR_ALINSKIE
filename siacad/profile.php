<?php
// Lihat Profile + Edit Profile (semua role)
require_once 'koneksi.php';
require_once 'auth.php';
require_login();

$uid  = (int)$_SESSION['id'];
$role = $_SESSION['role'];
$user = one(q($koneksi, "SELECT id, username, role, created_at FROM users WHERE id = ?", 'i', [$uid]));
if (!$user) redirect('logout.php');
$det = [];
if ($role === 'siswa') $det = one(q($koneksi, "SELECT * FROM siswa WHERE user_id = ?", 'i', [$uid])) ?? [];
if ($role === 'guru')  $det = one(q($koneksi, "SELECT * FROM guru WHERE user_id = ?", 'i', [$uid])) ?? [];

$galat = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $in = $_POST;
    $in['nis'] = $det['nis'] ?? '';  // NIS/NIP tidak boleh diubah sendiri
    $in['nip'] = $det['nip'] ?? '';
    if ($role === 'admin') { $in['nama'] = ''; }
    [$ok, $pesan] = simpan_akun($koneksi, $role, $uid, $in);
    if ($ok) { flash('success', 'Profile berhasil diperbarui.'); redirect('profile.php'); }
    $galat = $pesan;
    $user['username'] = trim($_POST['username'] ?? $user['username']);
    $det = array_merge($det, array_intersect_key($_POST, array_flip(['nama', 'kelas', 'jenis_kelamin'])));
}

$nama = $det['nama'] ?? ucfirst($user['username']);
$judul = 'Profile';
$lebar = 720;
require 'header.php';
?>
<div class="card shadow-sm border-0 mb-4"><div class="card-body p-4 text-center">
  <div class="avatar"><?= e(strtoupper(mb_substr($nama, 0, 1))) ?></div>
  <h2 class="fw-semibold mb-1"><?= e($nama) ?></h2>
  <span class="badge text-bg-success text-uppercase px-3 py-2 mb-4"><?= e($role) ?></span>
  <table class="table table-borderless text-start mx-auto mb-3" style="max-width:420px">
    <tr><th class="text-muted fw-normal">Username</th><td><?= e($user['username']) ?></td></tr>
    <?php if ($role === 'siswa'): ?>
      <tr><th class="text-muted fw-normal">NIS</th><td><?= e($det['nis'] ?? '-') ?></td></tr>
      <tr><th class="text-muted fw-normal">Kelas</th><td><?= e($det['kelas'] ?? '-') ?></td></tr>
    <?php elseif ($role === 'guru'): ?>
      <tr><th class="text-muted fw-normal">NIP</th><td><?= e($det['nip'] ?? '-') ?></td></tr>
    <?php endif; ?>
    <?php if ($det): ?><tr><th class="text-muted fw-normal">Jenis Kelamin</th><td><?= ($det['jenis_kelamin'] ?? '') === 'P' ? 'Perempuan' : 'Laki-laki' ?></td></tr><?php endif; ?>
    <tr><th class="text-muted fw-normal">Akun dibuat</th><td><?= e($user['created_at']) ?></td></tr>
  </table>
  <button class="btn btn-primary" type="button" data-bs-toggle="collapse" data-bs-target="#formEdit" aria-expanded="<?= $galat ? 'true' : 'false' ?>">Edit Profile</button>
</div></div>

<div class="collapse <?= $galat ? 'show' : '' ?>" id="formEdit">
  <div class="card shadow-sm border-0"><div class="card-body p-4">
    <h5 class="text-primary mb-3">Edit Profile</h5>
    <?php if ($galat): ?><div class="alert alert-danger"><?= e($galat) ?></div><?php endif; ?>
    <form method="post" autocomplete="off">
      <?= csrf_field() ?>
      <div class="mb-3"><label class="form-label">Username</label>
        <input type="text" name="username" class="form-control" maxlength="50" value="<?= e($user['username']) ?>" required></div>
      <?php if ($role === 'siswa'): ?>
        <div class="mb-3"><label class="form-label">Nama Lengkap</label>
          <input type="text" name="nama" class="form-control" maxlength="100" value="<?= e($det['nama'] ?? '') ?>" required></div>
        <div class="row">
          <div class="col-md-6 mb-3"><label class="form-label">NIS</label><input type="text" class="form-control bg-light" value="<?= e($det['nis'] ?? '') ?>" readonly></div>
          <div class="col-md-6 mb-3"><label class="form-label">Kelas</label>
            <input type="text" name="kelas" class="form-control" maxlength="10" value="<?= e($det['kelas'] ?? '') ?>" required></div>
        </div>
      <?php elseif ($role === 'guru'): ?>
        <div class="mb-3"><label class="form-label">Nama Lengkap</label>
          <input type="text" name="nama" class="form-control" maxlength="100" value="<?= e($det['nama'] ?? '') ?>" required></div>
        <div class="mb-3"><label class="form-label">NIP</label><input type="text" class="form-control bg-light" value="<?= e($det['nip'] ?? '') ?>" readonly></div>
      <?php endif; ?>
      <?php if ($det): ?>
        <div class="mb-3"><label class="form-label">Jenis Kelamin</label>
          <select name="jenis_kelamin" class="form-select">
            <option value="L" <?= ($det['jenis_kelamin'] ?? '') === 'L' ? 'selected' : '' ?>>Laki-laki</option>
            <option value="P" <?= ($det['jenis_kelamin'] ?? '') === 'P' ? 'selected' : '' ?>>Perempuan</option>
          </select></div>
      <?php endif; ?>
      <div class="mb-4"><label class="form-label">Password baru <small class="text-muted">(kosongkan jika tidak diubah)</small></label>
        <input type="password" name="password" class="form-control" minlength="6"></div>
      <button class="btn btn-primary w-100">Simpan perubahan</button>
    </form>
  </div></div>
</div>
<?php require 'footer.php'; ?>
