<?php
// admin/index.php
// Dashboard admin untuk CRUD produk
session_start();

// Cek apakah admin sudah login
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

require_once '../config/koneksi.php';

// Proses hapus produk
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    
    // Ambil nama file gambar untuk dihapus
    $query_img = "SELECT gambar FROM produk WHERE id = $id";
    $result_img = mysqli_query($conn, $query_img);
    $produk = mysqli_fetch_assoc($result_img);
    
    // Hapus file gambar jika ada
    if ($produk && !empty($produk['gambar']) && file_exists('../upload/' . $produk['gambar'])) {
        unlink('../upload/' . $produk['gambar']);
    }
    
    // Hapus dari database
    $query_delete = "DELETE FROM produk WHERE id = $id";
    if (mysqli_query($conn, $query_delete)) {
        $success = "Produk berhasil dihapus!";
    } else {
        $error = "Gagal menghapus produk!";
    }
}

// Query ambil semua produk
$query_produk = "SELECT * FROM produk ORDER BY created_at DESC";
$result_produk = mysqli_query($conn, $query_produk);

// Hitung total produk
$total_produk = mysqli_num_rows($result_produk);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Florist</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/admin_dasboard.css">
</head>
<body>
    <!-- Header -->
    <div class="admin-header">
        <h1><i class="fas fa-leaf"></i> Admin Panel Florist</h1>
        <div class="user-info">
            <span><i class="fas fa-user-circle"></i> <?= $_SESSION['admin_username'] ?></span>
            <a href="../index.php" class="btn-logout" style="background: #555; margin-right: 10px;">
                <i class="fas fa-home"></i> Website
            </a>
            <a href="logout.php" class="btn-logout">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </div>
    
    <!-- Container -->
    <div class="container">
        <!-- Statistics -->
        <div class="stats">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-box"></i>
                </div>
                <div class="stat-info">
                    <h3><?= $total_produk ?></h3>
                    <p>Total Produk</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon" style="background: #ffc107;">
                    <i class="fas fa-leaf"></i>
                </div>
                <div class="stat-info">
                    <h3><?php 
                        $indoor = mysqli_query($conn, "SELECT COUNT(*) as total FROM produk WHERE kategori='indoor'");
                        echo mysqli_fetch_assoc($indoor)['total'];
                    ?></h3>
                    <p>Indoor Plants</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon" style="background: #17a2b8;">
                    <i class="fas fa-tree"></i>
                </div>
                <div class="stat-info">
                    <h3><?php 
                        $outdoor = mysqli_query($conn, "SELECT COUNT(*) as total FROM produk WHERE kategori='outdoor'");
                        echo mysqli_fetch_assoc($outdoor)['total'];
                    ?></h3>
                    <p>Outdoor Plants</p>
                </div>
            </div>
        </div>
        
        <!-- Product Panel -->
        <div class="panel">
            <div class="panel-header">
                <h2><i class="fas fa-list"></i> Daftar Produk</h2>
                <a href="tambah.php" class="btn-add">
                    <i class="fas fa-plus"></i> Tambah Produk Baru
                </a>
            </div>
            
            <?php if (isset($success)): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?= $success ?>
            </div>
            <?php endif; ?>
            
            <?php if (isset($error)): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> <?= $error ?>
            </div>
            <?php endif; ?>
            
            <?php if ($total_produk > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Gambar</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Harga Lama</th>
                        <th>Harga Baru</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($produk = mysqli_fetch_assoc($result_produk)): ?>
                    <tr>
                        <td>
                            <img src="../upload/<?= !empty($produk['gambar']) ? htmlspecialchars($produk['gambar']) : 'default.png' ?>" 
                                 alt="<?= htmlspecialchars($produk['nama_produk']) ?>" 
                                 class="product-img">
                        </td>
                        <td><strong><?= htmlspecialchars($produk['nama_produk']) ?></strong></td>
                        <td>
                            <span class="badge badge-<?= $produk['kategori'] ?>">
                                <?= ucfirst($produk['kategori']) ?>
                            </span>
                        </td>
                        <td>$<?= number_format($produk['harga_lama'], 0) ?></td>
                        <td><strong>$<?= number_format($produk['harga_baru'], 0) ?></strong></td>
                        <td><?= date('d M Y', strtotime($produk['created_at'])) ?></td>
                        <td>
                            <a href="edit.php?id=<?= $produk['id'] ?>" class="btn-action btn-edit">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <a href="index.php?delete=<?= $produk['id'] ?>" 
                               class="btn-action btn-delete" 
                               onclick="return confirm('Yakin ingin menghapus produk ini?')">
                                <i class="fas fa-trash"></i> Hapus
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-box-open"></i>
                <h3>Belum ada produk</h3>
                <p>Klik tombol "Tambah Produk Baru" untuk menambahkan produk pertama Anda</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>