<?php
session_start();
// Jika pengguna sudah login, arahkan ke halaman layanan
if(isset($_SESSION['user_id'])) {
    header('Location: layanan.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KlikDesa - Pelayanan Online</title>
    <link rel="stylesheet" href="css/all.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #2e7d32; /* Hijau Desa */
            --secondary-color: #1b5e20;
            --accent-color: #03a9f4; /* Biru Aksen */
            --bg-light: #f1f8e9; /* Latar Belakang Sangat Terang */
            --shadow-subtle: 0 4px 12px rgba(0, 0, 0, 0.1);
            --navbar-height: 60px; /* Tambahkan variabel untuk tinggi navbar */
        }

        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            background: var(--bg-light);
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
        }

        /* Navbar Styling */
        .navbar {
            width: 100%;
            height: var(--navbar-height); /* Terapkan tinggi navbar */
            background-color: var(--primary-color);
            color: white;
            padding: 12px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.15);
            /* Pastikan navbar tetap di atas */
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
        }
        .navbar-left {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .navbar-left .logo {
        /* Atur lebar dan tinggi yang lebih besar */
        width: 40px; 
        height: 40px; 
        border-radius: 50%; /* Pertahankan bentuk lingkaran jika diinginkan */
        object-fit: cover;
        }
        .logo {
            width: 30px; 
            height: 30px;
            margin-right: 10px;
            border-radius: 50%;
            background-color: white;
            padding: 5px;
        }
        .desa-name {
            font-size: 1.5em;
            font-weight: 600;
            color: var(--bg-light);
        }
        .nav-links {
            list-style: none;
            display: flex;
            margin: 0;
            padding: 0;
            gap: 20px;
        }
        .nav-links li a {
            color: white;
            text-decoration: none;
            padding: 10px 15px;
            border-radius: 5px;
            transition: background-color 0.3s;
            font-weight: 400;
        }
        .nav-links li a:hover, .nav-links li .active {
            background-color: var(--secondary-color);
        }
        
        /* Container Autentikasi */
        .auth-wrapper {
            /* Wrapper baru untuk menengahkan konten */
            display: flex;
            justify-content: center;
            align-items: center;
            flex-grow: 1; /* Memastikan wrapper mengambil sisa ruang vertikal */
            width: 100%;
            /* Kompensasi tinggi navbar */
            padding-top: var(--navbar-height); 
        }
        
        .auth-container {
            width: 90%;
            max-width: 450px;
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            border-color: var(--primary-color);
            /* Hilangkan margin-top besar */
            margin: 20px 0; 
            text-align: center;
        }

        /* Pemilihan Role (Step 1) */
        #roleSelection {
            text-align: center;
        }
        .role-selection {
            display: flex;
            gap: 20px;
            margin-top: 25px;
            margin-bottom: 20px;
        }
        .role-card {
            flex: 1;
            padding: 30px 15px;
            border: 2px solid #ddd;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s;
            background-color: #ffffff;
        }
        .role-card:hover {
            border-color: var(--primary-color);
            box-shadow: 0 4px 15px rgba(46, 125, 50, 0.1);
            transform: translateY(-3px);
        }
        .role-card.selected {
            background-color: var(--bg-light);
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px var(--primary-color);
            font-weight: 600;
        }
        .role-card i {
            font-size: 2.5em;
            color: var(--primary-color);
            margin-bottom: 10px;
            display: block;
        }
        .role-card p {
            margin: 0;
            font-size: 1.1em;
        }
        
        /* Form Styling (Step 2) */
        .auth-form h2 {
            color: var(--primary-color);
            margin-bottom: 30px;
            font-size: 1.8em;
            font-weight: 600;
        }
        .input-group {
            margin-bottom: 20px;
            text-align: left;
        }
        .input-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
            color: #444;
            font-size: 0.95em;
        }
        .input-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            box-sizing: border-box;
            font-size: 1em;
            transition: border-color 0.3s, box-shadow 0.3s;
        }
        .input-group input:focus {
            border-color: var(--accent-color);
            box-shadow: 0 0 0 2px rgba(3, 169, 244, 0.2);
            outline: none;
        }
        .hidden {
            display: none !important;
        }
        
        .toggle-mode-btn {
            background: none;
            border: none;
            color: var(--accent-color);
            cursor: pointer;
            text-decoration: none; 
            margin-top: 15px;
            font-size: 0.9em;
            font-weight: 500;
            transition: color 0.2s;
        }
        .toggle-mode-btn:hover {
            color: var(--primary-color);
        }
        
        .submit-btn {
            width: 100%;
            padding: 14px;
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1em;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s, transform 0.1s;
            margin-top: 10px;
        }
        .submit-btn:hover:not(:disabled) {
            background-color: var(--secondary-color);
        }
        .submit-btn:disabled {
            background-color: #a5d6a7;
            cursor: not-allowed;
        }
        
        .back-btn {
            background: none;
            border: 1px solid #ddd;
            color: #666;
            padding: 10px;
            border-radius: 8px;
            width: 100%;
            margin-top: 10px;
            font-size: 0.9em;
            transition: background-color 0.2s;
        }
        .back-btn:hover {
            background-color: #f5f5f5;
        }

        /* Notifikasi */
        .notification {
            padding: 12px;
            border-radius: 8px;
            margin-top: 20px;
            font-weight: 500;
            text-align: left;
        }
        .notification.success { background-color: #e8f5e9; color: var(--primary-color); border: 1px solid var(--primary-color);}
        .notification.error { background-color: #ffebee; color: #f44336; border: 1px solid #f44336;}

        /* Responsif */
        @media (max-width: 600px) {
            .auth-container {
                padding: 25px;
                margin: 20px 0;
            }
            .role-selection {
                flex-direction: column;
            }
            .role-card {
                width: 100%;
            }
            .nav-links {
                display: none;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="navbar-left">
            <img src="img/logo_KlikDesa.jpeg" alt="Logo KlikDesa" class="logo">
            <span class="desa-name">KlikDesa</span>
        </div>
        <ul class="nav-links">
            <li><a href="index.php" class="active">Beranda</a></li>
            <li><a href="about.html">Tentang</a></li>
            <li><a href="pengumuman.html">Pengumuman</a></li>
            <li><a href="kontak.html">Kontak</a></li>
        </ul>
    </nav>
<br><br><br><br><br>
    <div class="auth-container">
        
        <div id="roleSelection" >
            <h2>Masuk</h2>
            <p style="color: #666; margin-bottom: 30px;">Silakan pilih peran Anda untuk melanjutkan.</p>
            <div class="role-selection">
                <div class="role-card" onclick="selectRole('pengaju')">
                    <i class="fas fa-hand-holding-usd"></i>
                    <p>Warga / Pengaju</p>
                </div>
                <div class="role-card" onclick="selectRole('admin')">
                    <i class="fas fa-user-tie"></i>
                    <p>Perangkat Desa</p>
                </div>
            </div>
        </div>

        <div id="authForm" class="auth-form hidden">
            <h2 id="formTitle">Masuk</h2>
            <form id="authFormContent">
                
                <input type="hidden" id="authMode" name="mode" value="login">
                <input type="hidden" id="authRole" name="role" value="pengaju">

                <div class="input-group">
                    <label for="nama"><i class="fas fa-user"></i> Nama Pengguna</label>
                    <input type="text" id="nama" name="nama" placeholder="Masukkan nama terdaftar" required>
                </div>

                <div class="input-group hidden" id="emailGroup">
                    <label for="email"><i class="fas fa-envelope"></i> Email</label>
                    <input type="email" id="email" name="email" placeholder="Masukkan email Anda" required>
                </div>

                <div class="input-group">
                    <label for="password"><i class="fas fa-lock"></i> Password</label>
                    <input type="password" id="password" name="password" placeholder="Masukkan password" required>
                </div>

                <div id="notificationArea" class="hidden notification"></div>
                
                <button type="submit" class="submit-btn" id="authSubmitBtn">Masuk</button>
                
                <button type="button" class="toggle-mode-btn" id="toggleModeBtn" onclick="toggleAuthMode('register', selectedRole)">
                    Belum punya akun? Daftar di sini
                </button>
                <button type="button" class="back-btn" onclick="backToRoleSelection()">
                    ← Kembali
                </button>
            </form>
        </div>
    </div>

    <script>
        let selectedRole = '';

        /**
         * Step 1: Memilih Role (Pengaju/Admin)
         */
        function selectRole(role) {
            selectedRole = role;
            document.getElementById('authRole').value = role;
            document.getElementById('roleSelection').classList.add('hidden');
            document.getElementById('authForm').classList.remove('hidden');
            
            // Perbaikan: Selalu default ke mode 'login' (Masuk) setelah memilih peran
            toggleAuthMode('login', role); 
            
            // Highlight selected role card
            document.querySelectorAll('.role-card').forEach(card => {
                const cardRole = card.onclick.toString().match(/'(admin|pengaju)'/)[1];
                card.classList.toggle('selected', cardRole === role);
            });
        }

        /**
         * Mengganti antara Mode Login dan Register
         */
        function toggleAuthMode(mode, role) {
            const formTitle = document.getElementById('formTitle');
            const submitBtn = document.getElementById('authSubmitBtn');
            const toggleBtn = document.getElementById('toggleModeBtn');
            const emailGroup = document.getElementById('emailGroup');
            
            document.getElementById('authMode').value = mode;
            document.getElementById('notificationArea').classList.add('hidden'); // Sembunyikan notifikasi saat berganti mode

            if (mode === 'register') {
                // Konfigurasi untuk mode DAFTAR
                formTitle.textContent = 'Daftar sebagai ' + (role === 'admin' ? 'Perangkat Desa' : 'Warga');
                submitBtn.textContent = 'Daftar Sekarang';
                toggleBtn.textContent = 'Sudah punya akun? Masuk di sini';
                toggleBtn.onclick = () => toggleAuthMode('login', role);
                emailGroup.classList.remove('hidden'); // Tampilkan Email
            } else {
                // Konfigurasi untuk mode LOGIN
                formTitle.textContent = 'Masuk sebagai ' + (role === 'admin' ? 'Perangkat Desa' : 'Warga');
                submitBtn.textContent = 'Masuk';
                toggleBtn.textContent = 'Belum punya akun? Daftar di sini';
                toggleBtn.onclick = () => toggleAuthMode('register', role);
                emailGroup.classList.add('hidden'); // Sembunyikan Email
            }
        }
        
        /**
         * Kembali ke Pemilihan Role
         */
        function backToRoleSelection() {
            document.getElementById('roleSelection').classList.remove('hidden');
            document.getElementById('authForm').classList.add('hidden');
            document.getElementById('notificationArea').classList.add('hidden');
            document.querySelectorAll('.role-card').forEach(card => card.classList.remove('selected'));
            selectedRole = '';
        }

        /**
         * Menghandle Pengiriman Form (AJAX)
         */
        document.getElementById('authFormContent').addEventListener('submit', function(e) {
            e.preventDefault();

            const form = e.target;
            const mode = document.getElementById('authMode').value;
            
            // Tentukan URL tujuan secara dinamis
            const url = (mode === 'register') ? 'register.php' : 'login.php';
            
            const formData = new FormData(form);
            const submitBtn = document.getElementById('authSubmitBtn');
            const originalText = submitBtn.textContent;
            
            submitBtn.disabled = true;
            submitBtn.textContent = 'Memproses...';
            document.getElementById('notificationArea').classList.add('hidden'); // Sembunyikan notifikasi lama

            fetch(url, {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                submitBtn.disabled = false;
                submitBtn.textContent = originalText;
                
                if (data.success) {
                    showNotification(data.message, 'success');
                    if (mode === 'login') {
                        // Jika berhasil login, redirect ke layanan
                        window.location.href = 'layanan.php';
                    } else {
                        // Jika berhasil register, alihkan ke mode login agar bisa langsung masuk
                        toggleAuthMode('login', selectedRole);
                        document.getElementById('password').value = ''; 
                    }
                } else {
                    showNotification(data.message, 'error');
                }
            })
            .catch(error => {
                submitBtn.disabled = false;
                submitBtn.textContent = originalText;
                showNotification('Terjadi kesalahan koneksi.', 'error');
                console.error('Error:', error);
            });
        });

        // Fungsi Notifikasi
        function showNotification(message, type) {
            const area = document.getElementById('notificationArea');
            area.textContent = message;
            area.className = `notification ${type}`;
            area.classList.remove('hidden');
        }
    </script>
</body>
</html>