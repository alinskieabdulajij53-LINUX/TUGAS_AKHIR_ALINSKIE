<?php
require_once 'koneksi.php';
require_once 'auth.php';
require_login(['admin']);
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('tabel_mapel.php');
csrf_check();
$id = (int)($_POST['id'] ?? 0);
tx_begin($koneksi);
$ok = q($koneksi, "DELETE FROM nilai_rapor WHERE mapel_id = ?", 'i', [$id])
   && q($koneksi, "DELETE FROM mengajar WHERE mapel_id = ?", 'i', [$id])
   && q($koneksi, "DELETE FROM mapel WHERE id = ?", 'i', [$id]);
if ($ok) { tx_commit($koneksi); flash('success', 'Mapel berhasil dihapus.'); }
else { $err = db_error(); tx_rollback($koneksi); flash('danger', 'Gagal menghapus mapel: ' . $err); }
redirect('tabel_mapel.php');
