<?php
/**
 * Proses Alternatif - CRUD
 */
session_start();

// PERBAIKAN: Karena login.php ada di folder yang sama, hapus ../auth/
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// PERBAIKAN: Karena db.php ada di folder yang sama, hapus ../config/
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    
    try {
        if ($action == 'add') {
            // Tambah alternatif baru
            $nama = trim($_POST['nama_alternatif'] ?? '');
            $nim = trim($_POST['nim'] ?? '');
            
            if (empty($nama) || empty($nim)) {
                // PERBAIKAN: Hapus ../pages/
                header('Location: alternatif.php?status=error&msg=Data tidak lengkap');
                exit();
            }
            
            $stmt = $pdo->prepare("INSERT INTO alternatif (nama_alternatif, nim) VALUES (?, ?)");
            $stmt->execute([$nama, $nim]);
            
            header('Location: alternatif.php?status=added');
            exit();
            
        } elseif ($action == 'edit') {
            // Edit alternatif
            $id = $_POST['id'] ?? 0;
            $nama = trim($_POST['nama_alternatif'] ?? '');
            $nim = trim($_POST['nim'] ?? '');
            
            if (empty($nama) || empty($nim) || $id <= 0) {
                header('Location: alternatif.php?status=error&msg=Data tidak lengkap');
                exit();
            }
            
            $stmt = $pdo->prepare("UPDATE alternatif SET nama_alternatif = ?, nim = ? WHERE id = ?");
            $stmt->execute([$nama, $nim, $id]);
            
            header('Location: alternatif.php?status=updated');
            exit();
            
        } elseif ($action == 'delete') {
            // Hapus alternatif
            $id = $_POST['id'] ?? 0;
            
            if ($id <= 0) {
                header('Location: alternatif.php?status=error&msg=ID tidak valid');
                exit();
            }
            
            // Hapus alternatif (nilai akan terhapus otomatis jika DB pakai ON DELETE CASCADE)
            $stmt = $pdo->prepare("DELETE FROM alternatif WHERE id = ?");
            $stmt->execute([$id]);
            
            header('Location: alternatif.php?status=deleted');
            exit();
        }
    } catch(PDOException $e) {
        header('Location: alternatif.php?status=error&msg=' . urlencode($e->getMessage()));
        exit();
    }
} else {
    header('Location: alternatif.php');
    exit();
}
?>