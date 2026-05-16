<?php
// process_contact.php
session_start();
require_once 'config/database.php';

// Cek apakah form disubmit
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: contact.php');
    exit();
}

// Ambil data dari form
$nama = trim($_POST['nama'] ?? '');
$email = trim($_POST['email'] ?? '');
$subjek = trim($_POST['subjek'] ?? '');
$pesan = trim($_POST['pesan'] ?? '');

// Simpan data lama untuk repopulate (biar gak hilang)
$_SESSION['old_nama'] = $nama;
$_SESSION['old_email'] = $email;
$_SESSION['old_subjek'] = $subjek;
$_SESSION['old_pesan'] = $pesan;

// ========== VALIDASI ==========
$errors = [];

// Validasi Nama
if (empty($nama)) {
    $errors[] = "Nama wajib diisi!";
} elseif (strlen($nama) < 3) {
    $errors[] = "Nama minimal 3 karakter!";
}

// Validasi Email
if (empty($email)) {
    $errors[] = "Email wajib diisi!";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Format email tidak valid!";
}

// Validasi Pesan
if (empty($pesan)) {
    $errors[] = "Pesan wajib diisi!";
} elseif (strlen($pesan) < 10) {
    $errors[] = "Pesan minimal 10 karakter!";
}

// Jika subjek kosong, beri default
if (empty($subjek)) {
    $subjek = "Tidak ada subjek";
}

// ========== JIKA ADA ERROR ==========
if (!empty($errors)) {
    $_SESSION['form_errors'] = $errors;
    header('Location: contact.php');
    exit();
}

// ========== SIMPAN KE DATABASE ==========
try {
    $ip_address = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
    
    $sql = "INSERT INTO messages (nama, email, subjek, pesan, ip_address) 
            VALUES (:nama, :email, :subjek, :pesan, :ip_address)";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nama' => $nama,
        ':email' => $email,
        ':subjek' => $subjek,
        ':pesan' => $pesan,
        ':ip_address' => $ip_address
    ]);
    
    // Simpan data untuk ditampilkan
    $_SESSION['success_data'] = [
        'nama' => $nama,
        'email' => $email,
        'subjek' => $subjek,
        'pesan' => $pesan,
        'tanggal' => date('d-m-Y H:i:s')
    ];
    
    $_SESSION['success_message'] = "Pesan berhasil dikirim! Terima kasih.";
    
    // Hapus data lama
    unset($_SESSION['old_nama']);
    unset($_SESSION['old_email']);
    unset($_SESSION['old_subjek']);
    unset($_SESSION['old_pesan']);
    
} catch (PDOException $e) {
    $_SESSION['form_errors'] = ["Gagal menyimpan data: " . $e->getMessage()];
}

header('Location: contact.php');
exit();
?>