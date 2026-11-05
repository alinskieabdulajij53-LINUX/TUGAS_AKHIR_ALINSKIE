<?php
// Koneksi database (PDO MySQL). Sesuaikan jika password root XAMPP Anda tidak kosong.
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_siacad_smk_2";

try {
    $koneksi = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (PDOException $ex) {
    die("Koneksi database gagal: " . htmlspecialchars($ex->getMessage()));
}
