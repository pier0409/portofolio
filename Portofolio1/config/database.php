<?php
// config/database.php
// SESUAIKAN dengan setting MySQL Anda!

$host = 'localhost';      // Biasanya localhost
$dbname = 'portofolio_db'; // Nama database yang tadi dibuat
$username = 'root';        // Username MySQL (default: root)
$password = '';            // Password MySQL (default: kosong untuk XAMPP)

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
    // Optional: Hapus komentar untuk test koneksi
    // echo "Koneksi berhasil!";
} catch(PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}
?>