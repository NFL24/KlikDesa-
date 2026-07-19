<?php
session_start();
include 'db.php';

header('Content-Type: application/json');

// Cek apakah yang mengakses adalah admin
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo json_encode([
        'success' => false, 
        'message' => 'Akses ditolak. Hanya admin yang bisa update status.'
    ]);
    exit;
}

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $queue_id = $_POST['queue_id'];
    $status = $_POST['status'];
    
    // Validasi status yang diperbolehkan
    $allowed_status = ['pending', 'diproses', 'selesai', 'ditolak'];
    if(!in_array($status, $allowed_status)) {
        echo json_encode([
            'success' => false, 
            'message' => 'Status tidak valid'
        ]);
        exit;
    }
    
    // Update status di database
    $stmt = $pdo->prepare("UPDATE queue SET status = ? WHERE id = ?");
    $stmt->execute([$status, $queue_id]);
    
    if($stmt->rowCount() > 0) {
        echo json_encode([
            'success' => true, 
            'message' => 'Status berhasil diupdate menjadi: ' . $status
        ]);
    } else {
        echo json_encode([
            'success' => false, 
            'message' => 'Gagal update status atau data tidak ditemukan'
        ]);
    }
} else {
    echo json_encode([
        'success' => false, 
        'message' => 'Method tidak diperbolehkan'
    ]);
}
?>