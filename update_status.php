<?php
session_start();
// Pastikan path ke db.php sudah benar
include 'Backend/db.php';

header('Content-Type: application/json');

// Pastikan yang mengakses adalah Admin
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Akses ditolak. Hanya Admin yang dapat memperbarui status.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $queue_id = $_POST['queue_id'] ?? null;
    $status = $_POST['status'] ?? null;

    // Validasi input
    if (!$queue_id || !$status || !in_array($status, ['pending', 'diproses', 'selesai', 'ditolak'])) {
        echo json_encode(['success' => false, 'message' => 'Data yang dikirim tidak valid.']);
        exit;
    }
    
    // --- PENGECEKAN FIFO DI SISI SERVER (PENTING!) ---
    // Cek apakah antrian yang mau diubah statusnya adalah antrian yang paling pertama
    $stmt_next = $pdo->prepare("
        SELECT id, nomor_antrian FROM queue 
        WHERE tanggal_pengajuan = CURDATE() 
        AND status NOT IN ('selesai', 'ditolak') 
        ORDER BY nomor_antrian ASC 
        LIMIT 1
    ");
    $stmt_next->execute();
    $next_queue = $stmt_next->fetch();

    if (!$next_queue || $next_queue['id'] != $queue_id) {
        echo json_encode(['success' => false, 'message' => 'Gagal: Antrian #' . $queue_id . ' belum gilirannya untuk diproses (Queue Lock). Antrian #' . ($next_queue['nomor_antrian'] ?? 'N/A') . ' harus didahulukan.']);
        exit;
    }

    // Lanjutkan proses update status jika lolos pengecekan FIFO
    try {
        $stmt = $pdo->prepare("UPDATE queue SET status = ? WHERE id = ?");
        $stmt->execute([$status, $queue_id]);

        if ($stmt->rowCount() > 0) {
            echo json_encode(['success' => true, 'message' => 'Status antrian berhasil diperbarui menjadi ' . ucfirst($status) . '.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal memperbarui status atau ID antrian tidak ditemukan.']);
        }
    } catch (\PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Error Database: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Metode permintaan tidak didukung.']);
}
?>