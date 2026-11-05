<?php
require_once 'koneksi.php';
require_once 'auth.php';
require_login(['admin']);
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('daftar_user.php');
csrf_check();
[$ok, $pesan] = hapus_akun($koneksi, (int)($_POST['id'] ?? 0));
flash($ok ? 'success' : 'danger', $pesan);
redirect($_SERVER['HTTP_REFERER'] ?? 'daftar_user.php');
