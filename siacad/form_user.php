<?php
// Tambah User (v=1 Admin saja, v=2 pilih Siswa/Guru, v=3 multi role) dan Edit User (?id=)
require_once 'koneksi.php';
require_once 'auth.php';
require_login(['admin']);

$id   = isset($_GET['id']) ? (int)$_GET['id'] : null;
$edit = $id !== null;
$v    = in_array($_GET['v'] ?? '', ['1', '2', '3'], true) ? (int)$_GET['v'] : 3;

$user = ['username' => '', 'role' => $v === 1 ? 'admin' : ''];
$det  = [];
if ($edit) {
    $user = one(q($koneksi, "SELECT * FROM users WHERE id = ?", 'i', [$id]));
    if (!$user) { flash('danger', 'User tidak ditemukan.'); redirect('daftar_user.php'); }
    if ($user['role'] === 'siswa') $det = one(q($koneksi, "SELECT * FROM siswa WHERE user_id = ?", 'i', [$id])) ?? [];
    if ($user['role'] === 'guru')  $det = one(q($koneksi, "SELECT * FROM guru WHERE user_id = ?", 'i', [$id])) ?? [];
}

$galat = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $role = $edit ? $user['role'] : ($v === 1 ? 'admin' : ($_POST['role'] ?? ''));
    [$ok, $pesan] = simpan_akun($koneksi, $role, $id, $_POST);
    if ($ok) { flash('success', $edit ? 'Data user berhasil diubah.' : 'User baru berhasil ditambahkan.'); redirect('daftar_user.php'); }
    $galat = $pesan;
    $user = ['username' => $_POST['username'] ?? '', 'role' => $role];
    $det  = $_POST;
}

$pilihan = $v === 1 ? ['admin'] : ($v === 2 ? ['siswa', 'guru'] : ['admin', 'siswa', 'guru']);
$judul = $edit ? 'Edit User' : 'Tambah User ' . $v;
$lebar = 680;
require 'header.php';
?>
<h1 class="text-center fw-semibold mb-4"><?= e($judul) ?></h1>
<div class="card shadow-sm border-0"><div class="card-body p-4">
  <?php if ($galat): ?><div class="alert alert-danger"><?= e($galat) ?></div><?php endif; ?>
  <form method="post" autocomplete="off">
    <?= csrf_field() ?>
    <h5 class="text-primary mb-3">Data Akun</h5>
    <div class="mb-3">
      <label class="form-label">Username</label>
      <input type="text" name="username" class="form-control" maxlength="50" value="<?= e($user['username']) ?>" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Password <?= $edit ? '<small class="text-muted">(kosongkan jika tidak diubah)</small>' : '' ?></label>
      <input type="password" name="password" class="form-control" minlength="6" <?= $edit ? '' : 'required' ?> placeholder="Minimal 6 karakter">
    </div>

    <?php if ($edit): ?>
      <div class="mb-3"><label class="form-label">Role</label>
        <input type="text" class="form-control bg-light" value="<?= e($user['role']) ?>" readonly></div>
    <?php elseif (count($pilihan) === 1): ?>
      <input type="hidden" name="role" value="<?= e($pilihan[0]) ?>">
    <?php elseif ($v === 2): ?>
      <div class="mb-3"><label class="form-label d-block">Daftarkan sebagai</label>
        <div class="btn-group" role="group">
          <?php foreach ($pilihan as $r): ?>
            <input type="radio" class="btn-check pilih-role" name="role" id="r_<?= $r ?>" value="<?= $r ?>" <?= ($user['role'] ?: 'siswa') === $r ? 'checked' : '' ?>>
            <label class="btn btn-outline-primary" for="r_<?= $r ?>"><?= ucfirst($r) ?></label>
          <?php endforeach; ?>
        </div>
      </div>
    <?php else: ?>
      <div class="mb-3"><label class="form-label">Pilih Role</label>
        <select name="role" class="form-select pilih-role" required>
          <option value="" disabled <?= $user['role'] ? '' : 'selected' ?>>Pilih role</option>
          <?php foreach ($pilihan as $r): ?><option value="<?= $r ?>" <?= $user['role'] === $r ? 'selected' : '' ?>><?= ucfirst($r) ?></option><?php endforeach; ?>
        </select></div>
    <?php endif; ?>

    <?php if ($edit): ?>
      <?php if ($user['role'] !== 'admin'): ?><hr><h5 class="text-primary mb-3">Data <?= ucfirst($user['role']) ?></h5><?= field_detail($user['role'], $det) ?><?php endif; ?>
    <?php else: ?>
      <?php if (in_array('siswa', $pilihan)): ?>
        <div id="blok-siswa" style="display:none"><hr><h5 class="text-primary mb-3">Data Siswa</h5><?= field_detail('siswa', $det) ?></div>
      <?php endif; ?>
      <?php if (in_array('guru', $pilihan)): ?>
        <div id="blok-guru" style="display:none"><hr><h5 class="text-primary mb-3">Data Guru</h5><?= field_detail('guru', $det) ?></div>
      <?php endif; ?>
    <?php endif; ?>

    <div class="d-flex gap-2 mt-4">
      <button class="btn btn-primary px-4">Simpan</button>
      <a href="daftar_user.php" class="btn btn-secondary px-4">Batal</a>
    </div>
  </form>
</div></div>
<?php if (!$edit && count($pilihan) > 1): ?>
<script>
  // Tampilkan hanya blok detail sesuai role; blok yang tersembunyi dinonaktifkan agar tidak ikut terkirim
  function atur() {
    var el = document.querySelector('.pilih-role[type=radio]:checked') || document.querySelector('select.pilih-role');
    var role = el ? el.value : '';
    ['siswa', 'guru'].forEach(function (r) {
      var blok = document.getElementById('blok-' + r);
      if (!blok) return;
      blok.style.display = role === r ? 'block' : 'none';
      blok.querySelectorAll('input,select').forEach(function (i) { i.disabled = role !== r; });
    });
  }
  document.querySelectorAll('.pilih-role').forEach(function (i) { i.addEventListener('change', atur); });
  atur();
</script>
<?php endif; ?>
<?php require 'footer.php'; ?>
