<?php
/**
 * Konfigurasi Database - PDO Connection
 * SPK Seleksi Asisten KK RDBI
 */

$host = 'localhost';
$dbname = 'db_spk_rdbi'; // Pastikan nama database di phpMyAdmin sama persis
$username = 'root';
$password = ''; // Default XAMPP biasanya kosong

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    
    // Set error mode ke exception untuk memudahkan debugging
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Set default fetch mode ke associative array
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
} catch(PDOException $e) {
    // Jika koneksi gagal, tampilkan pesan error
    die("Koneksi database gagal: " . $e->getMessage());
}
?>