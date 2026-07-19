<?php
// Salin file ini menjadi db.php, lalu isi kredensial sesuai environment kamu.

// Kredensial Database
$host = 'localhost'; 
$db   = 'nama_database_kamu'; 
$user = 'root';     
$pass = '';         
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    // Mengaktifkan mode error yang akan menampilkan pengecualian/exceptions pada kesalahan
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    // Mengatur default mode fetch ke array asosiatif
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    // Menonaktifkan emulasi prepared statement (direkomendasikan untuk keamanan)
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
     // Mencoba membuat koneksi PDO
     $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
     // Menangani kegagalan koneksi database
     header('Content-Type: application/json');
     die(json_encode(['success' => false, 'message' => 'Koneksi database gagal. Periksa file db.php.']));
}

// Koneksi berhasil, variabel $pdo siap digunakan di seluruh aplikasi.
?>