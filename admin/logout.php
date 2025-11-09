<?php
// admin/logout.php
// File untuk logout admin
session_start();

// Hapus semua session
session_unset();
session_destroy();

// Redirect ke halaman login
header('Location: login.php');
exit;
?>