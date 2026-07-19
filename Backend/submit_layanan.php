<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Belum login']);
    exit;
}

$user_id = $_SESSION['user_id'];
$layanan_type = $_POST['layanan_type'];
$data_pengajuan = json_encode($_POST['data']);
$tanggal = date('Y-m-d');

// Cek jumlah queue hari ini
$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM queue WHERE tanggal_pengajuan = ?");
$stmt->execute([$tanggal]);
$count = $stmt->fetch()['total'];

if($count >= 100) {
    echo json_encode([
        'success' => false, 
        'message' => 'Kuota hari ini sudah penuh (100 pengaju). Silakan coba besok.'
    ]);
    exit;
}

// Cek apakah user sudah mengajukan hari ini
$stmt = $pdo->prepare("SELECT COUNT(*) FROM queue WHERE user_id = ? AND tanggal_pengajuan = ?");
$stmt->execute([$user_id, $tanggal]);
if($stmt->fetchColumn() > 0) {
    echo json_encode([
        'success' => false,
        'message' => 'Anda sudah mengajukan layanan hari ini'
    ]);
    exit;
}

// Hitung nomor antrian
$nomor_antrian = $count + 1;

// Insert ke queue
$stmt = $pdo->prepare("INSERT INTO queue (user_id, layanan_type, data_pengajuan, tanggal_pengajuan, waktu_pengajuan, nomor_antrian) 
                       VALUES (?, ?, ?, ?, ?, ?)");
$stmt->execute([
    $user_id, 
    $layanan_type, 
    $data_pengajuan, 
    $tanggal, 
    date('H:i:s'),
    $nomor_antrian
]);

echo json_encode([
    'success' => true,
    'message' => 'Pengajuan berhasil! Nomor antrian Anda: ' . $nomor_antrian,
    'nomor_antrian' => $nomor_antrian
]);
?>