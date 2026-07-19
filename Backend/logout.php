<?php
// 1. Memulai sesi untuk mengakses variabel $_SESSION
session_start();

// 2. Menghapus semua variabel sesi
$_SESSION = array();

// 3. Jika sesi menggunakan cookie (disarankan), hapus juga cookie sesi.
// Note: Ini akan menghancurkan cookie sesi dan bukan data sesi.
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 4. Menghancurkan sesi
session_destroy();

// 5. Mengarahkan pengguna kembali ke halaman login (index.php)
header("Location: ../index.php");
exit;
?>