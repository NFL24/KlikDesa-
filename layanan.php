<?php
session_start();
// Pastikan path ke db.php sudah benar
include 'Backend/db.php';   

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];
$nama = $_SESSION['nama'];

// Fungsi pembantu untuk mengkonversi status ke tampilan yang rapi
function getStatusBadge($status) {
    switch ($status) {
        case 'pending': return '<span style="background-color: #ffcc80; color: #b35900; padding: 3px 8px; border-radius: 4px; font-size: 0.9em; font-weight: 600;">Menunggu</span>';
        case 'diproses': return '<span style="background-color: #81d4fa; color: #01579b; padding: 3px 8px; border-radius: 4px; font-size: 0.9em; font-weight: 600;">Diproses</span>';
        case 'selesai': return '<span style="background-color: #a5d6a7; color: #1b5e20; padding: 3px 8px; border-radius: 4px; font-size: 0.9em; font-weight: 600;">Selesai</span>';
        case 'ditolak': return '<span style="background-color: #ffcdd2; color: #c62828; padding: 3px 8px; border-radius: 4px; font-size: 0.9em; font-weight: 600;">Ditolak</span>';
        default: return ucfirst($status);
    }
}

// Untuk admin: ambil semua queue hari ini
$queue_list = [];
$next_queue_id = null; // ID antrian yang boleh diproses/diselesaikan
if($role === 'admin') {
    // 1. Ambil semua antrian hari ini, diurutkan FIFO
    $stmt = $pdo->prepare("
        SELECT q.*, u.nama, u.email 
        FROM queue q 
        JOIN users u ON q.user_id = u.id 
        WHERE q.tanggal_pengajuan = CURDATE() 
        ORDER BY q.nomor_antrian ASC
    ");
    $stmt->execute();
    $queue_list = $stmt->fetchAll();

    // 2. Tentukan antrian mana yang boleh diproses sekarang (Antrian pertama yang statusnya BELUM 'selesai' atau 'ditolak')
    foreach ($queue_list as $q) {
        if ($q['status'] !== 'selesai' && $q['status'] !== 'ditolak') {
            $next_queue_id = $q['id'];
            break; // Ambil yang paling pertama, lalu keluar dari loop
        }
    }
}

// Untuk pengaju: cek status pengajuan hari ini
$status_hari_ini = null;
if($role === 'pengaju') {
    $stmt = $pdo->prepare("SELECT * FROM queue WHERE user_id = ? AND tanggal_pengajuan = CURDATE()");
    $stmt->execute([$user_id]);
    $status_hari_ini = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Layanan - KlikDesa</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/all.css">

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
            max-width: 1200px;
            margin: 30px auto;
            padding: 50px;
            background: white;
            border-radius: 15px;
            box-shadow: var(--shadow-subtle);
        }
        h1 {
            color: var(--primary-color);
            border-bottom: 2px solid #eee;
            padding-bottom: 10px;
            margin-bottom: 20px;
            font-size: 1.8em;
        }
        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 8px;
        }
        th {
            background-color: var(--primary-color);
            color: white;
            padding: 12px;
            text-align: left;
            font-weight: 600;
            position: sticky;
            top: 0;
        }
        th:first-child { border-top-left-radius: 8px; }
        th:last-child { border-top-right-radius: 8px; }
        td {
            background-color: #f8fdf9;
            padding: 12px;
            border-bottom: 1px solid #e0e0e0;
        }
        tr:last-child td { border-bottom: none; }
        .btn-aksi {
            padding: 5px 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-right: 5px;
            font-size: 0.9em;
            transition: opacity 0.2s;
            /* Perubahan: Tambahkan ini untuk membuat tombol bersebelahan */
            display: inline-block;
        }
        .btn-aksi:hover { opacity: 0.8; }
        .btn-detail { background-color: #ffffff; color: black; }
        .btn-detail:hover { color: green; }
        .btn-proses { background-color: #ff9800; color: white; }
        .btn-selesai { background-color: var(--primary-color); color: white; }
        
        /* Gaya untuk antrian yang dikunci (tidak bisa diproses sekarang) */
        .locked-queue {
            opacity: 0.6;
            /* pointer-events: none; *//* Biarkan tombol detail tetap bisa diklik */
        }
        .locked-queue .btn-proses, .locked-queue .btn-selesai {
            display: none; /* Sembunyikan tombol aksi */
        }

        /* Styling untuk Pengaju */
        .status-card {
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        .status-card.pending { background-color: #fff3e0; border-left: 5px solid #ff9800; }
        .status-card.diproses { background-color: #e1f5fe; border-left: 5px solid #03a9f4; }
        .status-card.selesai { background-color: #e8f5e9; border-left: 5px solid var(--primary-color); }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="navbar-left">
            <img src="img/logo_KlikDesa.jpeg" alt="Logo KlikDesa" class="logo">
            <span class="desa-name">KlikDesa</span>
        </div>
        <ul class="nav-links">
            <li><a href="layanan.php" class="active">Layanan</a></li>
            <li><a href="Backend/logout.php" onclick="return confirm('Apakah Anda yakin ingin keluar??');">Logout</a></li> 
        </ul>
    </nav>

    <br><br>
    <div class="content-wrapper">
        <h1>Dashboard Layanan - <?= ucfirst($role) ?> (<?= htmlspecialchars($nama) ?>)</h1>

        <?php if($role === 'pengaju'): ?>
            <h2>Status Pengajuan Hari Ini</h2>
            <?php if ($status_hari_ini): ?>
                <div class="status-card <?= $status_hari_ini['status'] ?>">
                    <h3>Nomor Antrian Anda: <?= $status_hari_ini['nomor_antrian'] ?></h3>
                    <p>Jenis Layanan: <?= htmlspecialchars($status_hari_ini['layanan_type']) ?></p>
                    <p>Status Saat Ini: <strong><?= getStatusBadge($status_hari_ini['status']) ?></strong></p>
                    <p style="margin-top: 15px;">Pengajuan pada: <?= date('d M Y', strtotime($status_hari_ini['tanggal_pengajuan'])) ?> pukul <?= $status_hari_ini['waktu_pengajuan'] ?></p>
                </div>
            <?php else: ?>
                <div class="status-card">
                    <p>Anda belum membuat pengajuan hari ini.</p>
                    <a href="layanan-sub.html" class="btn-detail">Buat Pengajuan Sekarang</a>
                </div>
            <?php endif; ?>

        <?php else: ?>
            <h2>Daftar Antrian Layanan Hari Ini</h2>
            <?php if (empty($queue_list)): ?>
                <p>Tidak ada antrian pengajuan hari ini.</p>
            <?php else: ?>
                <?php if ($next_queue_id): 
                    $next_queue_number = array_values(array_filter($queue_list, fn($q) => $q['id'] == $next_queue_id))[0]['nomor_antrian'] ?? 'N/A';
                ?>
                    <p style="padding: 10px; background: #e6ffe6; border: 1px solid #c8e6c9; border-radius: 5px; color: #1b5e20; font-weight: 600;">
                        Antrian #<?= htmlspecialchars($next_queue_number) ?> yang menunggu untuk diproses.
                    </p>
                <?php else: ?>
                    <p style="padding: 10px; background: #fff3e0; border: 1px solid #ffe0b2; border-radius: 5px; color: #ff9800; font-weight: 600;">
                        Semua antrian hari ini sudah Selesai.
                    </p>
                <?php endif; ?>

                <table>
                    <tr>
                        <th>No. Antrian</th>
                        <th>Pengaju</th>
                        <th>Layanan</th>
                        <th>Waktu</th>
                        <th>Status</th>
                        <th>Tindakan</th>
                    </tr>
                    <?php foreach($queue_list as $q): ?>
                    <tr class="<?= ($q['id'] !== $next_queue_id && $q['status'] !== 'selesai' && $q['status'] !== 'ditolak') ? 'locked-queue' : '' ?>">
                        <td><?= $q['nomor_antrian'] ?></td>
                        <td><?= htmlspecialchars($q['nama']) ?> (<?= htmlspecialchars($q['email']) ?>)</td>
                        <td><?= htmlspecialchars($q['layanan_type']) ?></td>
                        <td><?= $q['waktu_pengajuan'] ?></td>
                        <td><?= getStatusBadge($q['status']) ?></td>
                        <td>
                            <a href="detail_queue.php?id=<?= $q['id'] ?>" class="btn-aksi btn-detail">Detail</a>
                            
                            <?php if ($q['id'] === $next_queue_id): ?>
                                <?php if ($q['status'] === 'pending'): ?>
                                    <button class="btn-aksi btn-proses" onclick="updateStatus(<?= $q['id'] ?>, 'diproses')">Proses</button>
                                <?php elseif ($q['status'] === 'diproses'): ?>
                                    <button class="btn-aksi btn-selesai" onclick="updateStatus(<?= $q['id'] ?>, 'selesai')">Selesaikan</button>
                                <?php endif; ?>
                            <?php endif; ?>

                        </td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            <?php endif; ?>
        <?php endif; ?>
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
            // Muat ulang halaman untuk menampilkan status terbaru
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