<?php
require_once 'koneksi.php';
require_once 'auth.php';
require_login(['admin']);
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('tabel_mengajar.php');
csrf_check();
$r = one(q($koneksi, "SELECT * FROM mengajar WHERE id = ?", 'i', [(int)($_POST['id'] ?? 0)]));
if (!$r) { flash('danger', 'Data tidak ditemukan.'); redirect('tabel_mengajar.php'); }
tx_begin($koneksi);
$ok = q($koneksi, "DELETE FROM nilai_rapor WHERE siswa_id = ? AND mapel_id = ?", 'ii', [$r['siswa_id'], $r['mapel_id']])
   && q($koneksi, "DELETE FROM mengajar WHERE id = ?", 'i', [$r['id']]);
if ($ok) { tx_commit($koneksi); flash('success', 'Data mengajar berhasil dihapus.'); }
else { $err = db_error(); tx_rollback($koneksi); flash('danger', 'Gagal menghapus: ' . $err); }
redirect('tabel_mengajar.php');
