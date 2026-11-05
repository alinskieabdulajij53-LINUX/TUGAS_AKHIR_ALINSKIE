<?php
require_once 'koneksi.php';
require_once 'auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('register.php');

function balik($pesan) {
    $_SESSION['reg_old'] = array_diff_key($_POST, ['password' => 1]);
    redirect('register.php?error=' . urlencode($pesan));
}

$nama     = trim($_POST['nama'] ?? '');
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$jk       = $_POST['jenis_kelamin'] ?? '';
$nis      = trim($_POST['nis'] ?? '');
$kelas    = trim($_POST['kelas'] ?? '');

if ($nama === '' || $username === '' || $password === '') balik('Nama, username, dan password wajib diisi.');
if ($nis === '' || $kelas === '')         balik('NIS dan kelas wajib diisi.');
if (strlen($password) < 6)                balik('Password minimal 6 karakter.');
if (!in_array($jk, ['L', 'P'], true))     balik('Pilih jenis kelamin.');
if (strlen($nis) > 10 || strlen($kelas) > 10) balik('NIS dan kelas maksimal 10 karakter.');

if (one(q($koneksi, "SELECT id FROM users WHERE username = ?", 's', [$username]))) balik('Username sudah dipakai.');
if (one(q($koneksi, "SELECT id FROM siswa WHERE nis = ?", 's', [$nis])))          balik('NIS sudah terdaftar.');

tx_begin($koneksi); // users + siswa harus sama-sama tersimpan atau sama-sama batal
$ok = q($koneksi, "INSERT INTO users (username, password, role, created_at) VALUES (?, ?, 'siswa', ?)",
        'sss', [$username, password_hash($password, PASSWORD_BCRYPT), date('Y-m-d H:i:s')]);
if ($ok) {
    $uid = db_id($koneksi);
    $ok = q($koneksi, "INSERT INTO siswa (nis, nama, kelas, jenis_kelamin, user_id) VALUES (?, ?, ?, ?, ?)",
            'ssssi', [$nis, $nama, $kelas, $jk, $uid]);
}
if ($ok) {
    tx_commit($koneksi);
    unset($_SESSION['reg_old']);
    redirect('login.php?pesan=registered');
}
$err = db_error();
tx_rollback($koneksi);
balik('Registrasi gagal: ' . $err);
