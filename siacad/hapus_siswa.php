<?php
require_once 'koneksi.php';
require_once 'auth.php';
require_login(['admin']);
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('tabel_siswa.php');
csrf_check();
$s = one(q($koneksi, "SELECT user_id FROM siswa WHERE id = ?", 'i', [(int)($_POST['id'] ?? 0)]));
if (!$s) { flash('danger', 'Siswa tidak ditemukan.'); redirect('tabel_siswa.php'); }
[$ok, $pesan] = hapus_akun($koneksi, (int)$s['user_id']);
flash($ok ? 'success' : 'danger', $ok ? 'Siswa berhasil dihapus.' : $pesan);
redirect('tabel_siswa.php');
