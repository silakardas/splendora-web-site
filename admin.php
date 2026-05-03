<?php
session_start();

if (!isset($_SESSION['admin_giris'])) {
    header("Location: login.php");
    exit;
}

// Admin paneli artık index.php — oraya yönlendir
header("Location: index.php");
exit;
?>