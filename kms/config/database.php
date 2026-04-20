<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "ksm";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi database gagal!");
}

mysqli_set_charset($conn, "utf8mb4");
?>