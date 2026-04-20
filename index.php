<?php
/**
 * Entry Point - SPK Seleksi Asisten KK RDBI
 */
session_start();

// PERBAIKAN: Karena semua file ada di folder yang sama, hapus 'pages/' dan 'auth/'
if (isset($_SESSION['user_id'])) {
    // Jika sudah login, langsung ke home.php
    header('Location: home.php');
} else {
    // Jika belum login, arahkan ke login.php
    header('Location: login.php');
}
exit();
?>