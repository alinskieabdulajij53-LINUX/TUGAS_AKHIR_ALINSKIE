<?php
// Helper bersama: sesi, hak akses, pesan flash, CSRF, dan query aman (prepared statement)
if (session_status() === PHP_SESSION_NONE) session_start();

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

function flash($type, $msg) { $_SESSION['flash'] = [$type, $msg]; }

function redirect($url) { header('Location: ' . $url); exit; }

// Beranda sesuai role
function beranda($role = null) {
    $role = $role ?? ($_SESSION['role'] ?? '');
    return ['admin' => 'admin_dashboard.php', 'guru' => 'daftar_guru.php', 'siswa' => 'daftar_siswa.php'][$role] ?? 'login.php';
}

// Wajib login. Jika $roles diisi, hanya role itu yang boleh membuka halaman.
function require_login(array $roles = []) {
    if (empty($_SESSION['login'])) redirect('login.php');
    if ($roles && !in_array($_SESSION['role'] ?? '', $roles, true)) {
        flash('danger', 'Anda tidak punya akses ke halaman itu.');
        redirect(beranda());
    }
}

/* ---------- CSRF ---------- */
function csrf_token() {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
    return $_SESSION['csrf'];
}
function csrf_field() { return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">'; }
function csrf_check() {
    $ok = isset($_POST['csrf'], $_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $_POST['csrf']);
    if (!$ok) { flash('danger', 'Sesi formulir tidak valid, silakan ulangi.'); redirect(beranda()); }
}

/* ---------- Database ---------- */
// SELECT -> PDOStatement, INSERT/UPDATE/DELETE -> true, gagal -> false (pesan di db_error())
function q($k, $sql, $types = '', $p = []) {
    global $DB_ERR;
    try {
        $st = $k->prepare($sql);
        $st->execute($p);
        return $st->columnCount() > 0 ? $st : true;
    } catch (PDOException $ex) {
        $DB_ERR = $ex->getMessage();
        return false;
    }
}
function db_error() { global $DB_ERR; return $DB_ERR ?? ''; }
function rows($r) { return ($r && $r !== true) ? $r->fetchAll() : []; }
function one($r)  { if (!$r || $r === true) return null; $x = $r->fetch(); return $x ?: null; }
function db_id($k) { return (int)$k->lastInsertId(); }
function tx_begin($k)    { if (!$k->inTransaction()) $k->beginTransaction(); }
function tx_commit($k)   { if ($k->inTransaction()) $k->commit(); }
function tx_rollback($k) { if ($k->inTransaction()) $k->rollBack(); }

/* ---------- Tampilan ---------- */
// Tombol hapus berupa form POST (bukan link GET) + konfirmasi
function btn_hapus($url, $id, $pesan = 'Yakin ingin menghapus data ini?', $label = 'Hapus') {
    return '<form method="post" action="' . e($url) . '" class="d-inline" onsubmit="return confirm(\'' . e(addslashes($pesan)) . '\')">'
         . csrf_field() . '<input type="hidden" name="id" value="' . (int)$id . '">'
         . '<button class="btn btn-danger btn-sm">' . e($label) . '</button></form>';
}
function nama_tampil() { return $_SESSION['nama'] ?? $_SESSION['username'] ?? ''; }
function rata2($pengetahuan, $keterampilan) { return ((int)$pengetahuan + (int)$keterampilan) / 2; }
function keterangan_nilai($kkm, $pengetahuan, $keterampilan) { return rata2($pengetahuan, $keterampilan) >= (int)$kkm ? 'Lulus' : 'Tidak Lulus'; }

/* ---------- Hapus akun beserta data turunannya (dipakai hapus_user/siswa/guru) ---------- */
// Return [true, pesan] atau [false, pesan]
function hapus_akun($k, $uid) {
    $u = one(q($k, "SELECT id, role FROM users WHERE id = ?", 'i', [$uid]));
    if (!$u) return [false, 'User tidak ditemukan.'];
    if ((int)$uid === (int)($_SESSION['id'] ?? 0)) return [false, 'Anda tidak bisa menghapus akun yang sedang dipakai login.'];

    tx_begin($k);
    $ok = true;
    if ($u['role'] === 'siswa') {
        $s = one(q($k, "SELECT id FROM siswa WHERE user_id = ?", 'i', [$uid]));
        if ($s) {
            $ok = q($k, "DELETE FROM nilai_rapor WHERE siswa_id = ?", 'i', [$s['id']])
               && q($k, "DELETE FROM mengajar WHERE siswa_id = ?", 'i', [$s['id']])
               && q($k, "DELETE FROM siswa WHERE id = ?", 'i', [$s['id']]);
        }
    } elseif ($u['role'] === 'guru') {
        $g = one(q($k, "SELECT id FROM guru WHERE user_id = ?", 'i', [$uid]));
        if ($g) {
            $n = one(q($k, "SELECT COUNT(*) AS n FROM mapel WHERE guru_id = ?", 'i', [$g['id']]));
            if ((int)$n['n'] > 0) { tx_rollback($k); return [false, 'Guru masih mengampu ' . $n['n'] . ' mapel. Pindahkan/hapus mapelnya dulu.']; }
            $ok = q($k, "DELETE FROM guru WHERE id = ?", 'i', [$g['id']]);
        }
    }
    $ok = $ok && q($k, "DELETE FROM users WHERE id = ?", 'i', [$uid]);
    if ($ok) { tx_commit($k); return [true, 'Data berhasil dihapus.']; }
    $err = db_error(); tx_rollback($k);
    return [false, 'Gagal menghapus: ' . $err];
}

// Validasi + simpan data akun (users + siswa/guru). Dipakai form_user, form_siswa, form_guru.
// $id = id users (null = tambah). Return [true,''] atau [false, pesan]
function simpan_akun($k, $role, $id, array $in) {
    $username = trim($in['username'] ?? '');
    $password = $in['password'] ?? '';
    $nama     = trim($in['nama'] ?? '');
    $jk       = $in['jenis_kelamin'] ?? '';
    $nis      = trim($in['nis'] ?? '');
    $kelas    = trim($in['kelas'] ?? '');
    $nip      = trim($in['nip'] ?? '');

    if (!in_array($role, ['admin', 'guru', 'siswa'], true)) return [false, 'Role tidak valid.'];
    if ($username === '' || strlen($username) > 50) return [false, 'Username wajib diisi (maksimal 50 karakter).'];
    if ($id === null && $password === '') return [false, 'Password wajib diisi.'];
    if ($password !== '' && strlen($password) < 6) return [false, 'Password minimal 6 karakter.'];
    if (one(q($k, "SELECT id FROM users WHERE username = ? AND id <> ?", 'si', [$username, (int)$id]))) return [false, 'Username sudah dipakai.'];

    if ($role !== 'admin') {
        if ($nama === '' || strlen($nama) > 100) return [false, 'Nama wajib diisi (maksimal 100 karakter).'];
        if (!in_array($jk, ['L', 'P'], true)) return [false, 'Pilih jenis kelamin.'];
    }
    if ($role === 'siswa') {
        if ($nis === '' || $kelas === '') return [false, 'NIS dan kelas wajib diisi.'];
        if (strlen($nis) > 10 || strlen($kelas) > 10) return [false, 'NIS dan kelas maksimal 10 karakter.'];
        if (one(q($k, "SELECT id FROM siswa WHERE nis = ? AND user_id <> ?", 'si', [$nis, (int)$id]))) return [false, 'NIS sudah terdaftar.'];
    }
    if ($role === 'guru') {
        if ($nip === '' || strlen($nip) > 20) return [false, 'NIP wajib diisi (maksimal 20 karakter).'];
        if (one(q($k, "SELECT id FROM guru WHERE nip = ? AND user_id <> ?", 'si', [$nip, (int)$id]))) return [false, 'NIP sudah terdaftar.'];
    }

    tx_begin($k);
    if ($id === null) {
        $ok = q($k, "INSERT INTO users (username, password, role, created_at) VALUES (?, ?, ?, ?)",
                'ssss', [$username, password_hash($password, PASSWORD_BCRYPT), $role, date('Y-m-d H:i:s')]);
        $uid = $ok ? db_id($k) : 0;
        if ($ok && $role === 'siswa')
            $ok = q($k, "INSERT INTO siswa (nis, nama, kelas, jenis_kelamin, user_id) VALUES (?, ?, ?, ?, ?)", 'ssssi', [$nis, $nama, $kelas, $jk, $uid]);
        if ($ok && $role === 'guru')
            $ok = q($k, "INSERT INTO guru (nip, nama, jenis_kelamin, user_id) VALUES (?, ?, ?, ?)", 'sssi', [$nip, $nama, $jk, $uid]);
    } else {
        $uid = (int)$id;
        $ok = q($k, "UPDATE users SET username = ? WHERE id = ?", 'si', [$username, $uid]);
        if ($ok && $password !== '')
            $ok = q($k, "UPDATE users SET password = ? WHERE id = ?", 'si', [password_hash($password, PASSWORD_BCRYPT), $uid]);
        if ($ok && $role === 'siswa')
            $ok = q($k, "UPDATE siswa SET nis = ?, nama = ?, kelas = ?, jenis_kelamin = ? WHERE user_id = ?", 'ssssi', [$nis, $nama, $kelas, $jk, $uid]);
        if ($ok && $role === 'guru')
            $ok = q($k, "UPDATE guru SET nip = ?, nama = ?, jenis_kelamin = ? WHERE user_id = ?", 'sssi', [$nip, $nama, $jk, $uid]);
        // Jika yang diedit adalah akun yang sedang login, segarkan tampilan namanya
        if ($ok && $uid === (int)($_SESSION['id'] ?? 0)) {
            $_SESSION['username'] = $username;
            $_SESSION['nama'] = $nama !== '' ? $nama : ucfirst($username);
        }
    }
    if ($ok) { tx_commit($k); return [true, '']; }
    $err = db_error(); tx_rollback($k);
    return [false, 'Gagal menyimpan: ' . $err];
}

// Bagian formulir detail (nama, jk, nis/kelas atau nip) dipakai form_user/siswa/guru/profile
function field_detail($role, array $d = [], $prefix = '') {
    ob_start(); ?>
    <div class="mb-3">
      <label class="form-label">Nama Lengkap</label>
      <input type="text" name="nama" class="form-control" maxlength="100" value="<?= e($d['nama'] ?? '') ?>" required>
    </div>
    <?php if ($role === 'siswa'): ?>
    <div class="row">
      <div class="col-md-6 mb-3"><label class="form-label">NIS</label>
        <input type="text" name="nis" class="form-control" maxlength="10" value="<?= e($d['nis'] ?? '') ?>" required></div>
      <div class="col-md-6 mb-3"><label class="form-label">Kelas</label>
        <input type="text" name="kelas" class="form-control" maxlength="10" placeholder="Contoh: XI RPL 1" value="<?= e($d['kelas'] ?? '') ?>" required></div>
    </div>
    <?php else: ?>
    <div class="mb-3"><label class="form-label">NIP</label>
      <input type="text" name="nip" class="form-control" maxlength="20" value="<?= e($d['nip'] ?? '') ?>" required></div>
    <?php endif; ?>
    <div class="mb-3">
      <label class="form-label">Jenis Kelamin</label>
      <select name="jenis_kelamin" class="form-select" required>
        <option value="" <?= empty($d['jenis_kelamin']) ? 'selected' : '' ?> disabled>Pilih jenis kelamin</option>
        <option value="L" <?= ($d['jenis_kelamin'] ?? '') === 'L' ? 'selected' : '' ?>>Laki-laki</option>
        <option value="P" <?= ($d['jenis_kelamin'] ?? '') === 'P' ? 'selected' : '' ?>>Perempuan</option>
      </select>
    </div>
    <?php return ob_get_clean();
}

// Baris guru milik user yang sedang login (null jika bukan guru)
function guru_saya($k) {
    return one(q($k, "SELECT * FROM guru WHERE user_id = ?", 'i', [(int)($_SESSION['id'] ?? 0)]));
}
