# SIPN - Sistem Informasi Pengelolaan Nilai

Tugas Besar Pemrograman Web - SMK Sangkuriang 1 Cimahi (RPL), TP 2026/2027.
PHP + MySQL (PDO) + Bootstrap 5 + DataTables.

## Cara menjalankan (XAMPP)
1. Salin folder project ke `C:\xampp\htdocs\sipn` lalu start **Apache** dan **MySQL**.
2. Buka phpMyAdmin > tab **Import** > pilih `database/db_siacad_smk_2.sql` > Kirim
   (database `db_siacad_smk_2` dibuat otomatis, skema 6 tabel sesuai soal, tiap tabel >= 10 data).
3. Jika password MySQL root Anda tidak kosong, ubah `koneksi.php`.
4. Buka `http://localhost/sipn/` lalu login (akun: lihat [AKUN.md](AKUN.md)).

> Tampilan memakai CDN (Bootstrap, jQuery, DataTables) sehingga perlu koneksi internet.

## Fitur
| No | Fitur | Admin | Guru | Siswa | File utama |
|----|-------|:-----:|:----:|:-----:|------------|
| 1 | Login | v | v | v | `login.php`, `aksi_login.php` |
| 2 | Logout | v | v | v | `logout.php` |
| 3 | Register | | | v | `register.php`, `aksi_register.php` |
| 4 | Dashboard | v | v | v | `daftar_user.php` / `daftar_guru.php` / `daftar_siswa.php` |
| 5 | Kelola User (CRUD) | v | | | `daftar_user.php`, `daftar_user2.php`, `form_user.php?v=1/2/3`, `hapus_user.php` |
| 6 | Kelola Siswa (CRUD) | v | | | `tabel_siswa.php`, `form_siswa.php`, `hapus_siswa.php` |
| 7 | Kelola Guru (CRUD) | v | | | `tabel_guru.php`, `form_guru.php`, `hapus_guru.php` |
| 8 | Kelola Mata Pelajaran (CRUD) | v | | | `tabel_mapel.php`, `form_mapel.php`, `hapus_mapel.php` |
| 9 | Kelola Mengajar (CRUD) | v | | | `tabel_mengajar.php`, `form_mengajar.php`, `hapus_mengajar.php` |
| 10 | Kelola Nilai Siswa (CRUD) | | v | | `nilai_siswa.php`, `kelola_nilai.php`, `form_nilai.php`, `hapus_nilai.php` |
| 11 | Melihat Nilai Siswa | | | v | `lihat_nilai.php` |
| 12 | Kelola Profile (lihat & edit) | v | v | v | `profile.php` |
| + | Pengaturan (ganti password), Pencarian navbar | v | v | v | `pengaturan.php`, `search.php` |

Keamanan: password di-hash (bcrypt), semua query memakai prepared statement, form POST dilindungi token CSRF,
hak akses dicek per halaman (`require_login`).
