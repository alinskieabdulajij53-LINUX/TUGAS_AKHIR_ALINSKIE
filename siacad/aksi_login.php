<?php
require_once 'koneksi.php';
require_once 'auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('login.php');

$username = trim($_POST['username'] ?? '');
$pass     = $_POST['password'] ?? '';

$user = one(q($koneksi,
    "SELECT users.*, COALESCE(siswa.nama, guru.nama) AS nama, siswa.kelas
     FROM users
     LEFT JOIN siswa ON users.id = siswa.user_id
     LEFT JOIN guru  ON users.id = guru.user_id
     WHERE users.username = ?", 's', [$username]));

$ok = false;
if ($user) {
    $hash = $user['password'];
    if (strlen($hash) === 60 && strpos($hash, '$2y$') === 0) {
        $ok = password_verify($pass, $hash);
    } elseif (hash_equals($hash, $pass)) {
        // Data lama yang masih teks biasa: izinkan login sekali lalu langsung di-hash
        $ok = true;
        q($koneksi, "UPDATE users SET password = ? WHERE id = ?", 'si', [password_hash($pass, PASSWORD_BCRYPT), $user['id']]);
    }
}

if ($ok) {
    session_regenerate_id(true);
    $_SESSION['id']       = (int)$user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['nama']     = $user['nama'] ?: ucfirst($user['username']); // admin tidak punya baris di siswa/guru
    $_SESSION['role']     = $user['role'];
    $_SESSION['kelas']    = $user['kelas'];
    $_SESSION['login']    = true;
    redirect('index.php');
}
redirect('login.php?pesan=gagal');
