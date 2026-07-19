<?php
session_start();
// Pastikan path ke db.php sudah benar
include 'Backend/db.php';

// Cek autentikasi & role Admin
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit;
}

if(!isset($_GET['id'])) {
    die("ID Antrian tidak ditemukan");
}

$queue_id = $_GET['id'];

// Ambil detail antrian dan data pengguna
$stmt = $pdo->prepare("
    SELECT q.*, u.nama, u.email 
    FROM queue q 
    JOIN users u ON q.user_id = u.id 
    WHERE q.id = ?
");
$stmt->execute([$queue_id]);
$detail = $stmt->fetch();

if(!$detail) {
    die("Data pengajuan tidak ditemukan");
}

// Dekode data pengajuan dari JSON
$data_pengajuan = json_decode($detail['data_pengajuan'], true);

// --- LOGIKA FIFO UNTUK PAGE DETAIL ---
// 1. Ambil ID Antrian yang seharusnya diproses/diselesaikan (Antrian pertama yang belum selesai/ditolak hari ini)
$stmt_next = $pdo->prepare("
    SELECT id, nomor_antrian FROM queue 
    WHERE tanggal_pengajuan = CURDATE() 
    AND status NOT IN ('selesai', 'ditolak') 
    ORDER BY nomor_antrian ASC 
    LIMIT 1
");
$stmt_next->execute();
$next_queue = $stmt_next->fetch();
$next_queue_id = $next_queue ? $next_queue['id'] : null;


// Fungsi pembantu untuk mengkonversi status ke tampilan yang rapi
function getStatusBadge($status) {
    switch ($status) {
        case 'pending': return '<span style="background-color: #ffcc80; color: #b35900; padding: 5px 10px; border-radius: 5px; font-weight: bold;">Menunggu</span>';
        case 'diproses': return '<span style="background-color: #81d4fa; color: #01579b; padding: 5px 10px; border-radius: 5px; font-weight: bold;">Diproses</span>';
        case 'selesai': return '<span style="background-color: #a5d6a7; color: #1b5e20; padding: 5px 10px; border-radius: 5px; font-weight: bold;">Selesai</span>';
        case 'ditolak': return '<span style="background-color: #ffcdd2; color: #c62828; padding: 5px 10px; border-radius: 5px; font-weight: bold;">Ditolak</span>';
        default: return ucfirst($status);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pengajuan #<?= $detail['nomor_antrian'] ?></title>
    <link rel="stylesheet" href="css/all.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #2e7d32;
            --secondary-color: #1b5e20;
            --bg-light: #f1f8e9;
            --shadow-subtle: 0 4px 12px rgba(0, 0, 0, 0.1);
            --navbar-height: 60px;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background: var(--bg-light);
            margin: 0;
            padding-top: var(--navbar-height);
        }
        .navbar {
            width: 100%; height: var(--navbar-height); background-color: var(--primary-color); color: white;
            padding: 12px 25px; display: flex; justify-content: space-between; align-items: center;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.15); position: fixed; top: 0; left: 0; z-index: 1000;
        }
        .navbar-left { display: flex; align-items: center; }
        .logo { width: 30px; height: 30px; margin-right: 10px; border-radius: 50%; background-color: white; padding: 5px; }
        .desa-name { font-size: 1.5em; font-weight: 600; }
        .nav-links { list-style: none; display: flex; margin: 0; padding: 0; }
        .nav-links li a { color: white; text-decoration: none; padding: 8px 15px; border-radius: 5px; transition: background-color 0.3s; font-weight: 400; }
        .nav-links li a:hover, .nav-links li .active { background-color: var(--secondary-color); }
        .content-wrapper {
            max-width: 900px; margin: 30px auto; padding: 20px; background: white;
            border-radius: 15px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        .header-detail {
            border-bottom: 2px solid #eee; padding-bottom: 15px; margin-bottom: 20px;
            display: flex; justify-content: space-between; align-items: center;
        }
        .header-detail h1 { color: var(--primary-color); margin: 0; font-size: 1.8em; }
        .section-info {
            background: #f8fdf9; padding: 20px; border-radius: 10px; margin-bottom: 25px; border: 1px solid #e0e0e0;
        }
        .section-info h3 {
            color: var(--secondary-color); margin-top: 0; border-bottom: 1px dashed #ddd;
            padding-bottom: 10px; margin-bottom: 15px;
        }
        .data-item strong { display: inline-block; width: 150px; color: #444; }
        .action-buttons button {
            padding: 10px 15px; border: none; border-radius: 5px; cursor: pointer;
            margin-right: 10px; font-weight: 600; transition: background-color 0.2s;
        }
        .action-buttons .btn-proses { background-color: #ff9800; color: white; }
        .action-buttons .btn-selesai { background-color: var(--primary-color); color: white; }
        .action-buttons .btn-kembali { background: #f5f5f5; color: #666; }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="navbar-left">
            <img src="img/logo_KlikDesa.jpeg" alt="Logo KlikDesa" class="logo">
            <span class="desa-name">KlikDesa</span>
        </div>
        <ul class="nav-links">
            <li><a href="layanan.php" class="active">Dashboard Layanan</a></li>
            <li><a href="Backend/logout.php">Logout</a></li>
        </ul>
    </nav>

    <div class="content-wrapper">
        <div class="header-detail">
            <h1>Detail Pengajuan #<?= htmlspecialchars($detail['nomor_antrian']) ?></h1>
            <div>
                <?= getStatusBadge($detail['status']) ?>
            </div>
        </div>

        <div class="section-info">
            <h3>Informasi Pengaju</h3>
            <p class="data-item"><strong>Nama Pengaju :</strong> <?= htmlspecialchars($detail['nama']) ?></p>
            <p class="data-item"><strong>Email :</strong> <?= htmlspecialchars($detail['email']) ?></p>
            <p class="data-item"><strong>Layanan :</strong> <?= htmlspecialchars($detail['layanan_type']) ?></p>
            <p class="data-item"><strong>Tanggal/Waktu :</strong> <?= date('d M Y', strtotime($detail['tanggal_pengajuan'])) ?> / <?= $detail['waktu_pengajuan'] ?></p>
        </div>

        <div class="section-info">
            <h3>Keterangan Layanan</h3>
            <?php 
            if (is_array($data_pengajuan)):
                // Ambil Jenis Layanan (asumsi key-nya adalah 'jenis' dari form)
                $jenis_layanan_spesifik = $data_pengajuan['jenis'] ?? null;
                // Ambil Keterangan Tambahan (asumsi key-nya adalah 'keterangan' atau 'detail' dari form)
                $keterangan_tambahan = $data_pengajuan['keterangan'] ?? $data_pengajuan['detail'] ?? null;
                
                $has_data = false;

                // 1. Tampilkan Jenis Layanan Khusus
                if ($jenis_layanan_spesifik):
                    $has_data = true;
            ?>
                <p class="data-item"><strong>Jenis Layanan :</strong> <?= htmlspecialchars($jenis_layanan_spesifik) ?></p>
            <?php 
                endif;

                // 2. Tampilkan Keterangan Tambahan
                if ($keterangan_tambahan):
                    $has_data = true;
            ?>
                <p style="margin-top: 15px;"><strong>Keterangan Tambahan:</strong></p>
                <p style="white-space: pre-wrap; margin-left: 15px; background: #fff; padding: 10px; border-radius: 5px; border-left: 3px solid var(--primary-color);">
                    <?= nl2br(htmlspecialchars($keterangan_tambahan)) ?>
                </p>
            <?php
                endif;

                // 3. Jika tidak ada data spesifik yang relevan
                if (!$has_data): 
            ?>
                <p>Tidak ada data spesifik yang dilampirkan (Selain Nama dan NIK).</p>
            <?php endif; ?>

            <?php else: ?>
                 <p>Tidak ada data spesifik yang dilampirkan.</p>
            <?php endif; ?>
        </div>

        <div class="action-buttons">
            <h3>Tindakan</h3>
            <?php if ($detail['id'] === $next_queue_id): ?>
                <?php if ($detail['status'] === 'pending'): ?>
                    <button class="btn-proses" onclick="updateStatus(<?= $detail['id'] ?>, 'diproses')">Proses Pengajuan</button>
                <?php elseif ($detail['status'] === 'diproses'): ?>
                    <button class="btn-selesai" onclick="updateStatus(<?= $detail['id'] ?>, 'selesai')">Selesaikan</button>
                <?php endif; ?>
            <?php elseif ($detail['status'] !== 'selesai' && $detail['status'] !== 'ditolak'): ?>
                <p style="color: #d32f2f; font-weight: 600; padding: 10px; background: #ffebee; border-radius: 5px;">
                    Pengajuan ini belum gilirannya untuk diproses (Antrian #<?= $next_queue['nomor_antrian'] ?? 'N/A' ?> harus didahulukan).
                </p>
            <?php else: ?>
                <p style="color: #388e3c;">Pengajuan ini sudah "<?= ucfirst($detail['status']) ?>".</p>
            <?php endif; ?>

            <button class="btn-kembali" onclick="window.location.href='layanan.php'">← Kembali ke Dashboard</button>
        </div>

    </div>

    <script>
    function updateStatus(queueId, status) {
        let confirmMsg = `Apakah Anda yakin ingin mengubah status antrian #${queueId} menjadi ${status.toUpperCase()}?`;
        if (status === 'selesai' && !confirm(confirmMsg)) {
            return;
        } else if (status === 'diproses' && !confirm(confirmMsg)) {
            return;
        }
        
        fetch('update_status.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: `queue_id=${queueId}&status=${status}`
        })
        .then(r => r.json())
        .then(data => {
            alert(data.message);
            location.reload(); 
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Gagal memperbarui status. Coba lagi.');
        });
    }
    </script>
</body>
</html>