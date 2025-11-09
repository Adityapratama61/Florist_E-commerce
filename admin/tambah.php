<?php
// admin/tambah.php
// Halaman untuk menambah produk baru
session_start();

// Cek apakah admin sudah login
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

require_once '../config/koneksi.php';

$error = '';
$success = '';

// Proses tambah produk
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data dari form
    $nama_produk = escape_string($_POST['nama_produk']);
    $deskripsi = escape_string($_POST['deskripsi']);
    $harga_lama = (float)$_POST['harga_lama'];
    $harga_baru = (float)$_POST['harga_baru'];
    $kategori = escape_string($_POST['kategori']);
    
    // Proses upload gambar
    $gambar = '';
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $gambar = upload_gambar($_FILES['gambar']);
        
        if (!$gambar) {
            $error = 'Gagal upload gambar! Pastikan file adalah gambar (JPG, PNG, GIF) dan ukuran maksimal 2MB.';
        }
    }
    
    // Jika tidak ada error, simpan ke database
    if (empty($error)) {
        $query = "INSERT INTO produk (nama_produk, deskripsi, harga_lama, harga_baru, gambar, kategori) 
                  VALUES ('$nama_produk', '$deskripsi', $harga_lama, $harga_baru, '$gambar', '$kategori')";
        
        if (mysqli_query($conn, $query)) {
            $success = 'Produk berhasil ditambahkan!';
            // Reset form
            $_POST = array();
        } else {
            $error = 'Gagal menyimpan data: ' . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk - Admin Florist</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/tambah.css">
</head>
<body>
    <!-- Header -->
    <div class="admin-header">
        <h1><i class="fas fa-plus-circle"></i> Tambah Produk Baru</h1>
        <a href="index.php" class="btn-back">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
    
    <!-- Container -->
    <div class="container">
        <div class="form-panel">
            <div class="form-header">
                <h2>Form Tambah Produk</h2>
            </div>
            
            <?php if ($success): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?= $success ?>
                <a href="index.php" style="float: right; color: #155724; font-weight: bold;">Lihat Daftar Produk →</a>
            </div>
            <?php endif; ?>
            
            <?php if ($error): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> <?= $error ?>
            </div>
            <?php endif; ?>
            
            <form method="POST" enctype="multipart/form-data">
                <!-- Nama Produk -->
                <div class="form-group">
                    <label for="nama_produk">
                        <i class="fas fa-tag"></i> Nama Produk <span class="required">*</span>
                    </label>
                    <input type="text" id="nama_produk" name="nama_produk" required 
                           value="<?= isset($_POST['nama_produk']) ? htmlspecialchars($_POST['nama_produk']) : '' ?>">
                </div>
                
                <!-- Deskripsi -->
                <div class="form-group">
                    <label for="deskripsi">
                        <i class="fas fa-align-left"></i> Deskripsi Produk
                    </label>
                    <textarea id="deskripsi" name="deskripsi"><?= isset($_POST['deskripsi']) ? htmlspecialchars($_POST['deskripsi']) : '' ?></textarea>
                    <div class="help-text">Deskripsi singkat tentang produk (opsional)</div>
                </div>
                
                <!-- Harga -->
                <div class="form-row">
                    <div class="form-group">
                        <label for="harga_lama">
                            <i class="fas fa-dollar-sign"></i> Harga Lama ($)
                        </label>
                        <input type="number" id="harga_lama" name="harga_lama" step="0.01" min="0" 
                               value="<?= isset($_POST['harga_lama']) ? $_POST['harga_lama'] : '0' ?>">
                        <div class="help-text">Harga sebelum diskon (opsional)</div>
                    </div>
                    
                    <div class="form-group">
                        <label for="harga_baru">
                            <i class="fas fa-dollar-sign"></i> Harga Jual ($) <span class="required">*</span>
                        </label>
                        <input type="number" id="harga_baru" name="harga_baru" step="0.01" min="0" required
                               value="<?= isset($_POST['harga_baru']) ? $_POST['harga_baru'] : '' ?>">
                    </div>
                </div>
                
                <!-- Kategori -->
                <div class="form-group">
                    <label for="kategori">
                        <i class="fas fa-list"></i> Kategori <span class="required">*</span>
                    </label>
                    <select id="kategori" name="kategori" required>
                        <option value="">-- Pilih Kategori --</option>
                        <option value="indoor" <?= (isset($_POST['kategori']) && $_POST['kategori'] == 'indoor') ? 'selected' : '' ?>>Indoor Plants</option>
                        <option value="outdoor" <?= (isset($_POST['kategori']) && $_POST['kategori'] == 'outdoor') ? 'selected' : '' ?>>Outdoor Plants</option>
                        <option value="pots" <?= (isset($_POST['kategori']) && $_POST['kategori'] == 'pots') ? 'selected' : '' ?>>Plant Pots</option>
                    </select>
                </div>
                
                <!-- Upload Gambar -->
                <div class="form-group">
                    <label for="gambar">
                        <i class="fas fa-image"></i> Gambar Produk
                    </label>
                    <input type="file" id="gambar" name="gambar" accept="image/*">
                    <div class="help-text">Format: JPG, PNG, GIF. Maksimal 2MB</div>
                </div>
                
                <!-- Tombol Aksi -->
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan Produk
                    </button>
                    <button type="reset" class="btn btn-secondary">
                        <i class="fas fa-redo"></i> Reset Form
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>