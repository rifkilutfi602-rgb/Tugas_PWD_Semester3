<?php
session_start();
require_once __DIR__ . "/koneksi.php";

// 1. Periksa Metode Request dan Kehadiran Parameter Login
 //if ($_SERVER["REQUEST_METHOD"] !="POST" || !isset($_POST['login'])) {
   // header("Location: login.php");
  //exit();
//}

// 2. Ambil Input dari Form
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? ''; // Jangan di-trim

if ($username === '' || $password === '') {
    $_SESSION['login error'] = "Username dan password wajib diisi.";
    header("Location: login.php");
    exit();
}

// 3. Query Database untuk Mencari User
$query = "SELECT id, username, password, nama_lengkap FROM users WHERE username = ?";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

// 4. Verifikasi password (pessan error sengaja dibuat umum)
if ($user && password_verify($password, $user['password'])) {
    
    // Cegah session fixation
    session_regenerate_id(true);

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
    
    header("Location: data_anggota.php");
    exit;
}

$_SESSION['login error'] = "Username atau password salah.";
header("Location: login.php");
exit;