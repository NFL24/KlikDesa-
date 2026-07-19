<?php
// register.php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
// Pastikan path ke db.php sudah benar
include 'Backend/db.php'; 

header('Content-Type: application/json');

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    // 1. Cek Keunikan NAMA dan ROLE.
    $stmt = $pdo->prepare("SELECT * FROM users WHERE nama=? AND role=?");
    $stmt->execute([$nama, $role]);
    
    if($stmt->rowCount() > 0){
        echo json_encode(['success' => false, 'message' => "Nama '$nama' sudah terdaftar untuk peran ".ucfirst($role).". Gunakan nama lain atau login."]);
        exit;
    }

    // 2. Cek Keunikan EMAIL
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email=?");
    $stmt->execute([$email]);
    if($stmt->rowCount() > 0){
        echo json_encode(['success' => false, 'message' => "Email sudah terdaftar!"]);
        exit;
    }


    // 3. Pendaftaran Pengguna Baru
    $stmt_insert = $pdo->prepare("INSERT INTO users (nama,email,password,role) VALUES (?,?,?,?)");
    $stmt_insert->execute([$nama,$email,$password,$role]);
    
    // --- KODE BARU UNTUK LOGIN OTOMATIS DIMULAI DI SINI ---
    
    // Ambil ID pengguna baru yang baru saja dibuat
    $new_user_id = $pdo->lastInsertId();
    
    // Buat sesi login secara otomatis
    $_SESSION['user_id'] = $new_user_id;
    $_SESSION['nama'] = $nama;
    $_SESSION['role'] = $role;

    // --- KODE BARU SELESAI ---

    echo json_encode(['success' => true, 'message' => 'Pendaftaran berhasil! Anda akan diarahkan ke Dashboard.']);
}
?>