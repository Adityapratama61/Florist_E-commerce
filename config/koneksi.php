<?php
// config/koneksi.php
// File ini berisi konfigurasi koneksi ke database MySQL

// Informasi koneksi database
$host = 'localhost';        // Host database (biasanya localhost di Laragon)
$dbname = 'florist_db';     // Nama database
$username = 'root';         // Username MySQL (default Laragon: root)
$password = '';             // Password MySQL (default Laragon: kosong)

// Membuat koneksi menggunakan MySQLi
$conn = mysqli_connect($host, $username, $password, $dbname);

// Cek apakah koneksi berhasil
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Set charset ke UTF-8 untuk support karakter Indonesia
mysqli_set_charset($conn, "utf8");

// Fungsi helper untuk mencegah SQL Injection
function escape_string($data) {
    global $conn;
    return mysqli_real_escape_string($conn, trim($data));
}

// Fungsi untuk upload gambar
function upload_gambar($file, $folder = '../upload/') {
    // Cek apakah ada file yang diupload
    if ($file['error'] === 4) {
        return false; // Tidak ada file
    }
    
    // Validasi tipe file
    $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
    $file_type = $file['type'];
    
    if (!in_array($file_type, $allowed_types)) {
        return false; // Tipe file tidak valid
    }
    
    // Validasi ukuran file (maksimal 2MB)
    if ($file['size'] > 2097152) {
        return false; // File terlalu besar
    }
    
    // Generate nama file unik
    $file_extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $new_filename = uniqid() . '_' . time() . '.' . $file_extension;
    
    // Pindahkan file ke folder upload
    if (move_uploaded_file($file['tmp_name'], $folder . $new_filename)) {
        return $new_filename;
    }
    
    return false;
}
?>