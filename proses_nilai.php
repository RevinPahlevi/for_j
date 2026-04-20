<?php
/**
 * Proses Nilai - Input/Update Nilai Alternatif
 * SPK RDBI - Kelompok 5
 */
session_start();

// Cek Login
if (!isset($_SESSION['user_id'])) {
    if ($_SERVER['REQUEST_METHOD'] == 'GET') {
        echo json_encode([]);
    } else {
        header('Location: login.php');
    }
    exit();
}

require_once 'db.php';

// --- BAGIAN GET: Ambil nilai lama untuk ditampilkan di Modal (AJAX) ---
if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['action']) && $_GET['action'] == 'get') {
    $alternatif_id = $_GET['alternatif_id'] ?? 0;
    
    // Gunakan FETCH_ASSOC agar format JSON lebih rapi untuk JavaScript
    $stmt = $pdo->prepare("SELECT kriteria_id, nilai FROM nilai WHERE alternatif_id = ?");
    $stmt->execute([$alternatif_id]);
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    header('Content-Type: application/json');
    echo json_encode($data);
    exit();
}

// --- BAGIAN POST: Simpan atau Update nilai baru ---
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $alternatif_id = $_POST['alternatif_id'] ?? 0;
    $nilai_array = $_POST['nilai'] ?? [];
    
    if ($alternatif_id <= 0 || empty($nilai_array)) {
        header('Location: alternatif.php?status=error&msg=Data tidak lengkap');
        exit();
    }
    
    try {
        $pdo->beginTransaction();
        
        // 1. Hapus nilai lama agar tidak terjadi duplikat (Primary Key safety)
        $stmtDelete = $pdo->prepare("DELETE FROM nilai WHERE alternatif_id = ?");
        $stmtDelete->execute([$alternatif_id]);
        
        // 2. Siapkan query insert
        $stmtInsert = $pdo->prepare("INSERT INTO nilai (alternatif_id, kriteria_id, nilai) VALUES (?, ?, ?)");

        // 3. Looping untuk menyimpan setiap nilai kriteria
        foreach ($nilai_array as $kriteria_id => $nilai) {
            // Pastikan nilai tidak kosong dan merupakan angka (bisa desimal)
            if ($nilai !== "" && is_numeric($nilai)) {
                // PAKSA JADI FLOAT agar 41.5 tidak menjadi 42
                $nilai_float = floatval($nilai); 
                $stmtInsert->execute([$alternatif_id, $kriteria_id, $nilai_float]);
            }
        }
        
        $pdo->commit();
        header('Location: alternatif.php?status=nilai_saved');
        exit();

    } catch(PDOException $e) {
        // Jika gagal, batalkan semua transaksi agar data tidak corrupt
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        header('Location: alternatif.php?status=error&msg=' . urlencode($e->getMessage()));
        exit();
    }
} else {
    header('Location: alternatif.php');
    exit();
}
?>