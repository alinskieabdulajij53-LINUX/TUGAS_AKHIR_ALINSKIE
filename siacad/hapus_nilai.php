<?php
require_once 'koneksi.php';
require_once 'auth.php';
require_login(['guru']);
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('nilai_siswa.php');
csrf_check();
$g = guru_saya($koneksi);
$n = one(q($koneksi,
    "SELECT n.id, siswa.kelas, n.mapel_id FROM nilai_rapor n
     JOIN mapel ON mapel.id = n.mapel_id JOIN siswa ON siswa.id = n.siswa_id
     WHERE n.id = ? AND mapel.guru_id = ?", 'ii', [(int)($_POST['id'] ?? 0), (int)($g['id'] ?? 0)]));
if (!$n) { flash('danger', 'Nilai tidak ditemukan atau bukan mapel Anda.'); redirect('nilai_siswa.php'); }
$ok = q($koneksi, "DELETE FROM nilai_rapor WHERE id = ?", 'i', [$n['id']]);
flash($ok ? 'success' : 'danger', $ok ? 'Nilai berhasil dihapus.' : 'Gagal menghapus: ' . db_error());
redirect('kelola_nilai.php?mapel=' . (int)$n['mapel_id'] . '&kelas=' . urlencode($n['kelas']));
