<?php
// Tambah: pilih satu mapel + satu/banyak siswa. Edit: ubah mapel/siswa satu baris.
require_once 'koneksi.php';
require_once 'auth.php';
require_login(['admin']);

$id   = isset($_GET['id']) ? (int)$_GET['id'] : null;
$edit = $id !== null;
$row  = ['mapel_id' => '', 'siswa_id' => ''];
if ($edit) {
    $row = $row_lama = one(q($koneksi, "SELECT * FROM mengajar WHERE id = ?", 'i', [$id]));
    if (!$row) { flash('danger', 'Data mengajar tidak ditemukan.'); redirect('tabel_mengajar.php'); }
}
$mapel = rows(q($koneksi, "SELECT mapel.id, mapel.kode_mapel, mapel.nama_mapel, guru.nama AS guru FROM mapel LEFT JOIN guru ON guru.id = mapel.guru_id ORDER BY mapel.nama_mapel"));
$siswa = rows(q($koneksi, "SELECT id, nis, nama, kelas FROM siswa ORDER BY kelas, nama"));

$galat = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $mid = (int)($_POST['mapel_id'] ?? 0);
    $sid = array_values(array_unique(array_map('intval', (array)($_POST['siswa_id'] ?? []))));
    $row = ['mapel_id' => $mid, 'siswa_id' => $sid[0] ?? ''];
    $pilih_siswa = $sid;
    if (!one(q($koneksi, "SELECT id FROM mapel WHERE id = ?", 'i', [$mid]))) $galat = 'Pilih mata pelajaran.';
    elseif (!$sid) $galat = 'Pilih minimal satu siswa.';
    elseif ($edit && count($sid) !== 1) $galat = 'Saat edit hanya boleh satu siswa.';
    else {
        tx_begin($koneksi);
        $ok = true; $tambah = 0; $lewat = 0;
        foreach ($sid as $s) {
            if (!one(q($koneksi, "SELECT id FROM siswa WHERE id = ?", 'i', [$s]))) continue;
            if (one(q($koneksi, "SELECT id FROM mengajar WHERE mapel_id = ? AND siswa_id = ? AND id <> ?", 'iii', [$mid, $s, (int)$id]))) { $lewat++; continue; }
            // Jika pasangan mapel/siswa berubah, nilai lama (milik pasangan sebelumnya) dihapus agar tidak yatim
            if ($edit && ((int)$row_lama['mapel_id'] !== $mid || (int)$row_lama['siswa_id'] !== $s))
                q($koneksi, "DELETE FROM nilai_rapor WHERE siswa_id = ? AND mapel_id = ?", 'ii', [$row_lama['siswa_id'], $row_lama['mapel_id']]);
            $ok = $edit
                ? q($koneksi, "UPDATE mengajar SET mapel_id = ?, siswa_id = ? WHERE id = ?", 'iii', [$mid, $s, $id])
                : q($koneksi, "INSERT INTO mengajar (mapel_id, siswa_id) VALUES (?, ?)", 'ii', [$mid, $s]);
            if (!$ok) break;
            $tambah++;
        }
        if ($ok && $tambah > 0) {
            tx_commit($koneksi);
            flash('success', $edit ? 'Data mengajar berhasil diubah.' : "$tambah siswa berhasil ditambahkan ke mapel." . ($lewat ? " ($lewat sudah terdaftar, dilewati)" : ''));
            redirect('tabel_mengajar.php');
        }
        tx_rollback($koneksi);
        $galat = $ok ? 'Siswa yang dipilih sudah terdaftar pada mapel ini.' : 'Gagal menyimpan: ' . db_error();
    }
}
$pilih_siswa = $pilih_siswa ?? ($row['siswa_id'] !== '' ? [(int)$row['siswa_id']] : []);

$judul = $edit ? 'Edit Mengajar' : 'Tambah Mengajar';
$lebar = 680;
require 'header.php';
?>
<h1 class="text-center fw-semibold mb-4"><?= e($judul) ?></h1>
<div class="card shadow-sm border-0"><div class="card-body p-4">
  <?php if ($galat): ?><div class="alert alert-danger"><?= e($galat) ?></div><?php endif; ?>
  <form method="post">
    <?= csrf_field() ?>
    <div class="mb-3"><label class="form-label">Mata Pelajaran</label>
      <select name="mapel_id" class="form-select" required>
        <option value="" disabled <?= $row['mapel_id'] ? '' : 'selected' ?>>Pilih mata pelajaran</option>
        <?php foreach ($mapel as $m): ?><option value="<?= (int)$m['id'] ?>" <?= (int)$row['mapel_id'] === (int)$m['id'] ? 'selected' : '' ?>><?= e($m['nama_mapel']) ?> (<?= e($m['kode_mapel']) ?>) - <?= e($m['guru'] ?? 'tanpa guru') ?></option><?php endforeach; ?>
      </select></div>
    <div class="mb-3">
      <label class="form-label">Siswa <?= $edit ? '' : '<small class="text-muted">(boleh pilih lebih dari satu: tahan Ctrl / Shift)</small>' ?></label>
      <select name="siswa_id[]" class="form-select" <?= $edit ? '' : 'multiple size="10"' ?> required>
        <?php if ($edit): ?><option value="" disabled>Pilih siswa</option><?php endif; ?>
        <?php foreach ($siswa as $s): ?><option value="<?= (int)$s['id'] ?>" <?= in_array((int)$s['id'], $pilih_siswa, true) ? 'selected' : '' ?>><?= e($s['kelas']) ?> - <?= e($s['nama']) ?> (<?= e($s['nis']) ?>)</option><?php endforeach; ?>
      </select></div>
    <div class="d-flex gap-2 mt-4">
      <button class="btn btn-primary px-4">Simpan</button>
      <a href="tabel_mengajar.php" class="btn btn-secondary px-4">Batal</a>
    </div>
  </form>
</div></div>
<?php require 'footer.php'; ?>
