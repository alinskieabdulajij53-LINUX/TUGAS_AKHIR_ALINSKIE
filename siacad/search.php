<?php
// Pencarian dari navbar, hasil menyesuaikan role
require_once 'koneksi.php';
require_once 'auth.php';
require_login();

$kata = trim($_GET['q'] ?? '');
$role = $_SESSION['role'];
$like = '%' . $kata . '%';
$hasil = []; // judul => [kolom[], baris[][]]

if ($kata !== '') {
    if ($role === 'admin') {
        $hasil['User'] = [['Username', 'Role', 'Nama'], array_map('array_values', rows(q($koneksi,
            "SELECT users.username, users.role, COALESCE(siswa.nama, guru.nama, '-') FROM users
             LEFT JOIN siswa ON siswa.user_id = users.id LEFT JOIN guru ON guru.user_id = users.id
             WHERE users.username LIKE ? OR siswa.nama LIKE ? OR guru.nama LIKE ? ORDER BY users.id", 'sss', [$like, $like, $like])))];
        $hasil['Siswa'] = [['NIS', 'Nama', 'Kelas'], array_map('array_values', rows(q($koneksi,
            "SELECT nis, nama, kelas FROM siswa WHERE nama LIKE ? OR nis LIKE ? OR kelas LIKE ? ORDER BY nama", 'sss', [$like, $like, $like])))];
        $hasil['Guru'] = [['NIP', 'Nama'], array_map('array_values', rows(q($koneksi,
            "SELECT nip, nama FROM guru WHERE nama LIKE ? OR nip LIKE ? ORDER BY nama", 'ss', [$like, $like])))];
        $hasil['Mata Pelajaran'] = [['Kode', 'Mata Pelajaran', 'Guru'], array_map('array_values', rows(q($koneksi,
            "SELECT mapel.kode_mapel, mapel.nama_mapel, COALESCE(guru.nama, '-') FROM mapel LEFT JOIN guru ON guru.id = mapel.guru_id
             WHERE mapel.nama_mapel LIKE ? OR mapel.kode_mapel LIKE ? ORDER BY mapel.nama_mapel", 'ss', [$like, $like])))];
    } elseif ($role === 'guru') {
        $g = guru_saya($koneksi);
        $hasil['Siswa yang Anda ajar'] = [['NIS', 'Nama', 'Kelas', 'Mata Pelajaran'], array_map('array_values', rows(q($koneksi,
            "SELECT siswa.nis, siswa.nama, siswa.kelas, mapel.nama_mapel FROM mengajar
             JOIN mapel ON mapel.id = mengajar.mapel_id JOIN siswa ON siswa.id = mengajar.siswa_id
             WHERE mapel.guru_id = ? AND (siswa.nama LIKE ? OR siswa.nis LIKE ? OR siswa.kelas LIKE ?) ORDER BY siswa.nama", 'isss', [(int)($g['id'] ?? 0), $like, $like, $like])))];
        $hasil['Guru & Mapel'] = [['Nama', 'Mapel'], array_map('array_values', rows(q($koneksi,
            "SELECT guru.nama, COALESCE(mapel.nama_mapel, '-') FROM guru LEFT JOIN mapel ON mapel.guru_id = guru.id
             WHERE guru.nama LIKE ? OR mapel.nama_mapel LIKE ? ORDER BY guru.nama", 'ss', [$like, $like])))];
    } else {
        $s = one(q($koneksi, "SELECT * FROM siswa WHERE user_id = ?", 'i', [$_SESSION['id']]));
        $hasil['Teman sekelas'] = [['Nama', 'NIS', 'Kelas'], array_map('array_values', rows(q($koneksi,
            "SELECT nama, nis, kelas FROM siswa WHERE kelas = ? AND (nama LIKE ? OR nis LIKE ?) ORDER BY nama", 'sss', [$s['kelas'] ?? '', $like, $like])))];
        $hasil['Nilai saya'] = [['Mata Pelajaran', 'Rata-rata', 'Keterangan'], array_map('array_values', rows(q($koneksi,
            "SELECT m.nama_mapel, (n.nilai_pengetahuan + n.nilai_keterampilan) / 2.0, n.Keterangan FROM nilai_rapor n JOIN mapel m ON m.id = n.mapel_id
             WHERE n.siswa_id = ? AND m.nama_mapel LIKE ? ORDER BY m.nama_mapel", 'is', [(int)($s['id'] ?? 0), $like])))];
    }
}

$judul = 'Hasil Pencarian';
require 'header.php';
?>
<h1 class="text-center fw-semibold mb-1">Hasil Pencarian</h1>
<p class="text-center text-muted mb-4"><?= $kata === '' ? 'Ketik kata kunci pada kotak Search di atas.' : 'Kata kunci: <strong>' . e($kata) . '</strong>' ?></p>
<?php foreach ($hasil as $judul_bagian => [$kolom, $baris]): ?>
  <h5 class="mt-4"><?= e($judul_bagian) ?> <span class="badge text-bg-secondary"><?= count($baris) ?></span></h5>
  <?php if ($baris): ?>
    <div class="table-responsive"><table class="table table-striped table-hover align-middle">
      <thead><tr><?php foreach ($kolom as $k): ?><th><?= e($k) ?></th><?php endforeach; ?></tr></thead>
      <tbody><?php foreach ($baris as $b): ?><tr><?php foreach ($b as $i => $sel): ?><td><?= e(is_numeric($sel) && strpos((string)$sel, '.') !== false ? number_format((float)$sel, 2) : $sel) ?></td><?php endforeach; ?></tr><?php endforeach; ?></tbody>
    </table></div>
  <?php else: ?><p class="text-muted">Tidak ada hasil.</p><?php endif; ?>
<?php endforeach; ?>
<?php require 'footer.php'; ?>
