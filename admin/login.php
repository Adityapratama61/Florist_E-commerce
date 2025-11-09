<?php
// admin/login.php
// Halaman login untuk admin panel
session_start();

// Jika sudah login, redirect ke dashboard
if (isset($_SESSION['admin_logged_in'])) {
    header('Location: index.php');
    exit;
}

require_once '../config/koneksi.php';

$error = '';

// Proses login
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = escape_string($_POST['username']);
    $password = $_POST['password'];
    
    // Query cek username
    $query = "SELECT * FROM admin WHERE username = '$username'";
    $result = mysqli_query($conn, $query);
    
    if (mysqli_num_rows($result) == 1) {
        $admin = mysqli_fetch_assoc($result);
        
        // DEBUG MODE - Hapus setelah berhasil login!
        // Uncomment untuk lihat detail error
        // echo "Password Input: " . $password . "<br>";
        // echo "Password Hash DB: " . $admin['password'] . "<br>";
        // echo "Verify Result: " . (password_verify($password, $admin['password']) ? 'TRUE' : 'FALSE');
        // die();
        
        // Verifikasi password
        if (password_verify($password, $admin['password'])) {
            // Set session
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            
            header('Location: index.php');
            exit;
        } else {
            $error = 'Password salah! Hash di database: ' . substr($admin['password'], 0, 20) . '...';
        }
    } else {
        $error = 'Username tidak ditemukan!';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Florist</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/login.css">
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <h1><i class="fas fa-leaf"></i> Admin Panel</h1>
            <p>Florist Management System</p>
        </div>
        
        <?php if ($error): ?>
        <div class="error-message">
            <i class="fas fa-exclamation-circle"></i>
            <?= $error ?>
        </div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label for="username">
                    <i class="fas fa-user"></i> Username
                </label>
                <input type="text" id="username" name="username" required autofocus>
            </div>
            
            <div class="form-group">
                <label for="password">
                    <i class="fas fa-lock"></i> Password
                </label>
                <input type="password" id="password" name="password" required>
            </div>
            
            <button type="submit" class="btn-login">
                <i class="fas fa-sign-in-alt"></i> Login
            </button>
        </form>
        
        <div class="demo-info">
            <strong>Demo Login:</strong><br>
            Username: <code>admin</code><br>
            Password: <code>password</code>
        </div>
        
        <div class="back-home">
            <a href="reset_password.php" style="color: #dc3545; font-weight: bold;">
                <i class="fas fa-key"></i> Lupa Password?
            </a>
            <span style="margin: 0 10px; color: #ccc;">|</span>
            <a href="../index.php">
                <i class="fas fa-arrow-left"></i> Kembali ke Homepage
            </a>
        </div>
    </div>
</body>
</html>