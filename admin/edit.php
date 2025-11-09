<?php
// admin/edit.php
// Halaman untuk mengedit produk
session_start();

// Cek apakah admin sudah login
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

require_once '../config/koneksi.php';

$error = '';
$success = '';

// Cek apakah ada ID produk
if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$id = (int)$_GET['id'];

// Ambil data produk dari database
$query = "SELECT * FROM produk WHERE id = $id";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    header('Location: index.php');
    exit;
}

$produk = mysqli_fetch_assoc($result);

// Proses update produk
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data dari form
    $nama_produk = escape_string($_POST['nama_produk']);
    $deskripsi = escape_string($_POST['deskripsi']);
    $harga_lama = (float)$_POST['harga_lama'];
    $harga_baru = (float)$_POST['harga_baru'];
    $kategori = escape_string($_POST['kategori']);
    
    // Gambar lama (default tetap pakai gambar lama)
    $gambar = $produk['gambar'];
    
    // Proses upload gambar baru (jika ada)
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $gambar_baru = upload_gambar($_FILES['gambar']);
        
        if ($gambar_baru) {
            // Hapus gambar lama jika ada
            if (!empty($produk['gambar']) && file_exists('../upload/' . $produk['gambar'])) {
                unlink('../upload/' . $produk['gambar']);
            }
            $gambar = $gambar_baru;
        } else {
            $error = 'Gagal upload gambar! Pastikan file adalah gambar (JPG, PNG, GIF) dan ukuran maksimal 2MB.';
        }
    }
    
    // Jika tidak ada error, update database
    if (empty($error)) {
        $query_update = "UPDATE produk SET 
                         nama_produk = '$nama_produk',
                         deskripsi = '$deskripsi',
                         harga_lama = $harga_lama,
                         harga_baru = $harga_baru,
                         gambar = '$gambar',
                         kategori = '$kategori'
                         WHERE id = $id";
        
        if (mysqli_query($conn, $query_update)) {
            $success = 'Produk berhasil diupdate!';
            // Refresh data produk
            $result = mysqli_query($conn, "SELECT * FROM produk WHERE id = $id");
            $produk = mysqli_fetch_assoc($result);
        } else {
            $error = 'Gagal update data: ' . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk - Admin Florist</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/edit.css">
</head>
<body>
    <!-- Header -->
    <div class="admin-header">
        <h1><i class="fas fa-edit"></i> Edit Produk</h1>
        <a href="index.php" class="btn-back">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
    
    <!-- Container -->
    <div class="container">
        <div class="form-panel">
            <div class="form-header">
                <h2>Form Edit Produk</h2>
            </div>
            
            <?php if ($success): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?= $success ?>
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
                           value="<?= htmlspecialchars($produk['nama_produk']) ?>">
                </div>
                
                <!-- Deskripsi -->
                <div class="form-group">
                    <label for="deskripsi">
                        <i class="fas fa-align-left"></i> Deskripsi Produk
                    </label>
                    <textarea id="deskripsi" name="deskripsi"><?= htmlspecialchars($produk['deskripsi']) ?></textarea>
                    <div class="help-text">Deskripsi singkat tentang produk (opsional)</div>
                </div>
                
                <!-- Harga -->
                <div class="form-row">
                    <div class="form-group">
                        <label for="harga_lama">
                            <i class="fas fa-dollar-sign"></i> Harga Lama ($)
                        </label>
                        <input type="number" id="harga_lama" name="harga_lama" step="0.01" min="0" 
                               value="<?= $produk['harga_lama'] ?>">
                        <div class="help-text">Harga sebelum diskon (opsional)</div>
                    </div>
                    
                    <div class="form-group">
                        <label for="harga_baru">
                            <i class="fas fa-dollar-sign"></i> Harga Jual ($) <span class="required">*</span>
                        </label>
                        <input type="number" id="harga_baru" name="harga_baru" step="0.01" min="0" required
                               value="<?= $produk['harga_baru'] ?>">
                    </div>
                </div>
                
                <!-- Kategori -->
                <div class="form-group">
                    <label for="kategori">
                        <i class="fas fa-list"></i> Kategori <span class="required">*</span>
                    </label>
                    <select id="kategori" name="kategori" required>
                        <option value="">-- Pilih Kategori --</option>
                        <option value="indoor" <?= $produk['kategori'] == 'indoor' ? 'selected' : '' ?>>Indoor Plants</option>
                        <option value="outdoor" <?= $produk['kategori'] == 'outdoor' ? 'selected' : '' ?>>Outdoor Plants</option>
                        <option value="pots" <?= $produk['kategori'] == 'pots' ? 'selected' : '' ?>>Plant Pots</option>
                    </select>
                </div>
                
                <!-- Upload Gambar -->
                <div class="form-group">
                    <label for="gambar">
                        <i class="fas fa-image"></i> Gambar Produk
                    </label>
                    <input type="file" id="gambar" name="gambar" accept="image/*">
                    <div class="help-text">Format: JPG, PNG, GIF. Maksimal 2MB. Kosongkan jika tidak ingin mengganti gambar.</div>
                    
                    <?php if (!empty($produk['gambar'])): ?>
                    <div class="current-image">
                        <img src="../upload/<?= htmlspecialchars($produk['gambar']) ?>" alt="Current Image">
                        <p><i class="fas fa-info-circle"></i> Gambar saat ini</p>
                    </div>
                    <?php endif; ?>
                </div>
                
                <!-- Tombol Aksi -->
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update Produk
                    </button>
                    <a href="index.php" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>