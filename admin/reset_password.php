<?php
// admin/reset_password.php
// Halaman untuk reset password admin
session_start();

require_once '../config/koneksi.php';

$error = '';
$success = '';
$step = 1; // Step 1: Verifikasi username, Step 2: Set password baru

// Proses Step 1: Verifikasi Username
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['verify_username'])) {
    $username = escape_string($_POST['username']);
    
    // Cek apakah username ada
    $query = "SELECT * FROM admin WHERE username = '$username'";
    $result = mysqli_query($conn, $query);
    
    if (mysqli_num_rows($result) == 1) {
        // Username ditemukan, lanjut ke step 2
        $_SESSION['reset_username'] = $username;
        $step = 2;
    } else {
        $error = 'Username tidak ditemukan!';
    }
}

// Proses Step 2: Set Password Baru
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['reset_password'])) {
    if (!isset($_SESSION['reset_username'])) {
        header('Location: reset_password.php');
        exit;
    }
    
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validasi password
    if (strlen($new_password) < 6) {
        $error = 'Password minimal 6 karakter!';
        $step = 2;
    } elseif ($new_password !== $confirm_password) {
        $error = 'Password dan konfirmasi password tidak sama!';
        $step = 2;
    } else {
        // Hash password baru
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $username = $_SESSION['reset_username'];
        
        // Update password di database
        $query = "UPDATE admin SET password = '$hashed_password' WHERE username = '$username'";
        
        if (mysqli_query($conn, $query)) {
            $success = 'Password berhasil direset! Silakan login dengan password baru.';
            unset($_SESSION['reset_username']);
            $step = 3;
        } else {
            $error = 'Gagal reset password: ' . mysqli_error($conn);
            $step = 2;
        }
    }
}

// Cek apakah ada session reset yang masih aktif
if (isset($_SESSION['reset_username']) && $step == 1) {
    $step = 2;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Admin Florist</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/reset.css">
</head>
<body>
    <div class="reset-container">
        <div class="reset-header">
            <h1><i class="fas fa-key"></i> Reset Password</h1>
            <p>Ikuti langkah-langkah berikut untuk reset password</p>
        </div>
        
        <!-- Progress Steps -->
        <div class="steps">
            <div class="step <?= $step >= 1 ? ($step > 1 ? 'completed' : 'active') : '' ?>">
                <div class="step-number">
                    <?= $step > 1 ? '<i class="fas fa-check"></i>' : '1' ?>
                </div>
                <span class="step-label">Verifikasi</span>
            </div>
            <div class="step <?= $step >= 2 ? ($step > 2 ? 'completed' : 'active') : '' ?>">
                <div class="step-number">
                    <?= $step > 2 ? '<i class="fas fa-check"></i>' : '2' ?>
                </div>
                <span class="step-label">Password Baru</span>
            </div>
            <div class="step <?= $step == 3 ? 'active' : '' ?>">
                <div class="step-number">3</div>
                <span class="step-label">Selesai</span>
            </div>
        </div>
        
        <!-- Error Message -->
        <?php if ($error): ?>
        <div class="error-message">
            <i class="fas fa-exclamation-circle"></i>
            <?= $error ?>
        </div>
        <?php endif; ?>
        
        <!-- Success Message -->
        <?php if ($success): ?>
        <div class="success-message">
            <i class="fas fa-check-circle"></i>
            <?= $success ?>
        </div>
        <?php endif; ?>
        
        <!-- Step 1: Verifikasi Username -->
        <?php if ($step == 1): ?>
        <div class="info-box">
            <i class="fas fa-info-circle"></i> Masukkan username admin Anda untuk memulai proses reset password.
        </div>
        
        <form method="POST">
            <div class="form-group">
                <label for="username">
                    <i class="fas fa-user"></i> Username Admin
                </label>
                <input type="text" id="username" name="username" required autofocus 
                       placeholder="Masukkan username Anda">
            </div>
            
            <button type="submit" name="verify_username" class="btn btn-primary">
                <i class="fas fa-arrow-right"></i> Lanjutkan
            </button>
        </form>
        <?php endif; ?>
        
        <!-- Step 2: Set Password Baru -->
        <?php if ($step == 2): ?>
        <div class="info-box">
            <i class="fas fa-info-circle"></i> Buat password baru yang kuat (minimal 6 karakter).
        </div>
        
        <form method="POST" onsubmit="return validatePassword()">
            <div class="form-group">
                <label for="new_password">
                    <i class="fas fa-lock"></i> Password Baru
                </label>
                <input type="password" id="new_password" name="new_password" required 
                       placeholder="Minimal 6 karakter" onkeyup="checkPasswordStrength()">
                <div id="password-strength"></div>
            </div>
            
            <div class="form-group">
                <label for="confirm_password">
                    <i class="fas fa-lock"></i> Konfirmasi Password
                </label>
                <input type="password" id="confirm_password" name="confirm_password" required 
                       placeholder="Ketik ulang password">
            </div>
            
            <button type="submit" name="reset_password" class="btn btn-primary">
                <i class="fas fa-save"></i> Reset Password
            </button>
        </form>
        <?php endif; ?>
        
        <!-- Step 3: Success -->
        <?php if ($step == 3): ?>
        <div style="text-align: center; padding: 20px 0;">
            <div style="font-size: 64px; color: #28a745; margin-bottom: 20px;">
                <i class="fas fa-check-circle"></i>
            </div>
            <h3 style="color: #333; margin-bottom: 10px;">Password Berhasil Direset!</h3>
            <p style="color: #666; margin-bottom: 30px;">Anda sekarang dapat login dengan password baru</p>
            
            <a href="login.php" class="btn btn-success">
                <i class="fas fa-sign-in-alt"></i> Login Sekarang
            </a>
        </div>
        <?php endif; ?>
        
        <div class="back-login">
            <a href="login.php">
                <i class="fas fa-arrow-left"></i> Kembali ke Login
            </a>
        </div>
    </div>
    
    <script>
        // Fungsi cek kekuatan password
        function checkPasswordStrength() {
            const password = document.getElementById('new_password').value;
            const strengthDiv = document.getElementById('password-strength');
            
            if (password.length === 0) {
                strengthDiv.innerHTML = '';
                return;
            }
            
            let strength = 0;
            if (password.length >= 6) strength++;
            if (password.length >= 8) strength++;
            if (/[A-Z]/.test(password)) strength++;
            if (/[0-9]/.test(password)) strength++;
            if (/[^A-Za-z0-9]/.test(password)) strength++;
            
            if (strength <= 2) {
                strengthDiv.className = 'password-strength strength-weak';
                strengthDiv.innerHTML = '<i class="fas fa-exclamation-triangle"></i> Password lemah';
            } else if (strength <= 3) {
                strengthDiv.className = 'password-strength strength-medium';
                strengthDiv.innerHTML = '<i class="fas fa-shield-alt"></i> Password sedang';
            } else {
                strengthDiv.className = 'password-strength strength-strong';
                strengthDiv.innerHTML = '<i class="fas fa-check-circle"></i> Password kuat';
            }
        }
        
        // Validasi sebelum submit
        function validatePassword() {
            const newPass = document.getElementById('new_password').value;
            const confirmPass = document.getElementById('confirm_password').value;
            
            if (newPass.length < 6) {
                alert('Password minimal 6 karakter!');
                return false;
            }
            
            if (newPass !== confirmPass) {
                alert('Password dan konfirmasi password tidak sama!');
                return false;
            }
            
            return true;
        }
    </script>
</body>
</html>