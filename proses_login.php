<?php
session_start();
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data dan bersihkan spasi
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';

    if (empty($username) || empty($password)) {
        header('Location: login.php?error=empty');
        exit();
    }

    try {
        // Ambil user dari database
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user) {
            // VERIFIKASI: Cek teks biasa ATAU cek hash
            $pass_match = ($password === $user['password']) || password_verify($password, $user['password']);

            if ($pass_match) {
                // Login Sukses
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                header('Location: home.php');
                exit();
            } else {
                // Password Salah
                header('Location: login.php?error=invalid');
                exit();
            }
        } else {
            // Username Tidak Ada
            header('Location: login.php?error=invalid');
            exit();
        }
    } catch (PDOException $e) {
        die("Terjadi kesalahan pada database: " . $e->getMessage());
    }
} else {
    header('Location: login.php');
    exit();
}