<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

require_once 'db.php';

// --- LOGIKA HAPUS KRITERIA ---
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    try {
        $stmt = $pdo->prepare("DELETE FROM kriteria WHERE id = ?");
        $stmt->execute([$id]);
        header('Location: kriteria.php?status=deleted');
    } catch(PDOException $e) {
        header('Location: kriteria.php?status=error');
    }
    exit();
}

// --- LOGIKA POST ---
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action == 'add_new') {
        $nama = trim($_POST['nama_baru'] ?? '');
        $tipe = $_POST['tipe_baru'] ?? 'benefit';
        if (!empty($nama)) {
            $stmt = $pdo->prepare("INSERT INTO kriteria (nama_kriteria, tipe, bobot) VALUES (?, ?, 0)");
            $stmt->execute([$nama, $tipe]);
            header('Location: kriteria.php?status=added');
        } else {
            header('Location: kriteria.php?status=error');
        }
        exit();
    }

    if ($action == 'update_all') {
        $ids = $_POST['id'] ?? [];
        $namas = $_POST['nama_kriteria'] ?? [];
        $tipes = $_POST['tipe'] ?? [];
        $bobots = $_POST['bobot'] ?? [];
        
        // Validasi total bobot
        $total_bobot = array_sum($bobots);
        if (abs($total_bobot - 1.0) >= 0.001) {
            header('Location: kriteria.php?status=invalid_bobot');
            exit();
        }
        
        try {
            $pdo->beginTransaction();
            // Query dengan 4 token (?)
            $sql = "UPDATE kriteria SET nama_kriteria = ?, tipe = ?, bobot = ? WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            
            foreach ($ids as $index => $id) {
                // Pastikan data tersedia untuk index ini
                $nama_val  = $namas[$index] ?? '';
                $tipe_val  = $tipes[$index] ?? 'benefit';
                $bobot_val = $bobots[$index] ?? 0;
                
                // Eksekusi dengan 4 data (nama, tipe, bobot, id)
                $stmt->execute([$nama_val, $tipe_val, $bobot_val, $id]);
            }
            
            $pdo->commit();
            header('Location: kriteria.php?status=success');
        } catch(PDOException $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            die("Terjadi kesalahan SQL: " . $e->getMessage());
        }
        exit();
    }
} else {
    header('Location: kriteria.php');
    exit();
}