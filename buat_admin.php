<?php
require_once "koneksi.php";

$username = "admin";
$password = "admin123";
$nama_lengkap ="Administrator";

$hash = password_hash($password, PASSWORD_DEFAULT);

$query = "Insert into users ( username, password, nama_lengkap) values (? ,? ,?)";
$stmt = mysqli_prepare($koneksi, $query);

mysqli_stmt_bind_param($stmt, "sss", $username, $hash, $nama_lengkap);

if (mysqli_stmt_execute($stmt)){
    echo "user'" . htmlspecialchars($username) ."' berhasil ditambahkan";

}else {
    echo "gagal: ". htmlspecialchars(mysqli_stmt_error($stmt));
}