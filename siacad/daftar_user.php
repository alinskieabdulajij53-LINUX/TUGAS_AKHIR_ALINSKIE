<?php
// Home Admin = Daftar User
require_once 'koneksi.php';
require_once 'auth.php';
require_login(['admin']);

$data = rows(q($koneksi,
    "SELECT users.id, users.username, users.role, COALESCE(siswa.nama, guru.nama) AS nama
     FROM users
     LEFT JOIN siswa ON users.id = siswa.user_id
     LEFT JOIN guru  ON users.id = guru.user_id
     ORDER BY users.id"));

$judul = 'Daftar User';
require 'header.php';
?>
<h1 class="text-center fw-semibold mb-4">Daftar User</h1>
<table class="table table-striped table-hover align-middle datatable">
  <thead>
    <tr><th>No</th><th>Username</th><th>Role</th><th>Nama</th><th class="no-sort">Aksi</th></tr>
  </thead>
  <tbody>
  <?php $no = 1; foreach ($data as $u): ?>
    <tr>
      <td class="fw-bold"><?= $no++ ?></td>
      <td><?= e($u['username']) ?></td>
      <td><?= e($u['role']) ?></td>
      <td><?= e($u['nama'] ?? '-') ?></td>
      <td class="text-nowrap">
        <a href="form_user.php?id=<?= (int)$u['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
        <?php if ((int)$u['id'] !== (int)$_SESSION['id']): ?>
          <?= btn_hapus('hapus_user.php', $u['id'], 'Yakin ingin menghapus user ' . $u['username'] . '? Data siswa/guru terkait ikut terhapus.') ?>
        <?php endif; ?>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php require 'footer.php'; ?>
