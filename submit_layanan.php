<?php
session_start();
// Pastikan path ke db.php sudah benar
include 'Backend/db.php'; 

header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'pengaju') {
    echo json_encode(['success' => false, 'message' => 'Akses ditolak. Silakan login sebagai pengaju.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    
    // Ambil jenis layanan utama
    $layanan_type = $_POST['layanan_type'] ?? 'Administrasi Umum'; 

    // --- PERBAIKAN LOGIKA PENYIMPANAN DATA DI SINI ---
    // Asumsikan data spesifik form bersarang di kunci 'data' (format JSON string)
    $data_form_json = $_POST['data'] ?? '{}';
    $data_form_array = json_decode($data_form_json, true);

    // Pastikan hasil decode adalah array yang valid
    if (is_array($data_form_array)) {
        // Tambahkan layanan_type utama ke array detail
        $data_form_array['layanan_type'] = $layanan_type; 
        // Simpan data_pengajuan sebagai JSON dari array detail yang sudah digabungkan
        $data_pengajuan = json_encode($data_form_array);
    } else {
        // Fallback jika tidak ada data detail yang valid
        $data_pengajuan = json_encode(['layanan_type' => $layanan_type]);
    }
    // --------------------------------------------------

    // 1. Cek apakah pengguna sudah mengajukan antrian hari ini
    $stmt_check = $pdo->prepare("SELECT id FROM queue WHERE user_id = ? AND tanggal_pengajuan = CURDATE()");
    $stmt_check->execute([$user_id]);
    if ($stmt_check->rowCount() > 0) {
        echo json_encode(['success' => false, 'message' => 'Anda sudah mengajukan antrian hari ini. Silakan cek status di Dashboard Layanan.']);
        exit;
    }

    // 2. Ambil nomor antrian terakhir untuk hari ini (Penerapan FIFO/Queue)
    $stmt_max = $pdo->prepare("SELECT MAX(nomor_antrian) as max_queue FROM queue WHERE tanggal_pengajuan = CURDATE()");
    $stmt_max->execute();
    $result = $stmt_max->fetch();

    // 3. Tentukan nomor antrian baru (Mulai dari 1 jika belum ada antrian hari ini)
    $nomor_antrian_baru = ($result['max_queue'] ?? 0) + 1;

    // 4. Simpan data pengajuan ke tabel queue
    $stmt_insert = $pdo->prepare("
        INSERT INTO queue (user_id, layanan_type, data_pengajuan, status, tanggal_pengajuan, waktu_pengajuan, nomor_antrian) 
        VALUES (?, ?, ?, 'pending', CURDATE(), CURTIME(), ?)
    ");

    $success = $stmt_insert->execute([
        $user_id, 
        $layanan_type, 
        $data_pengajuan, // Data ini sekarang sudah mengandung 'jenis' dan 'keterangan'
        $nomor_antrian_baru
    ]);

    if ($success) {
        echo json_encode(['success' => true, 'message' => "Pengajuan berhasil! Nomor Antrian Anda: $nomor_antrian_baru."]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal menyimpan pengajuan ke sistem antrian.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Metode permintaan tidak valid.']);
}
?>