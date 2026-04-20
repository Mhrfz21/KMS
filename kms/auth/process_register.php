<?php
include("../config/database.php");

$nama = $_POST['nama'];
$email = $_POST['email'];
$password = $_POST['password'];

$query = "INSERT INTO users (nama, email, password, role) 
          VALUES ('$nama', '$email', '$password', 'mahasiswa')";

mysqli_query($conn, $query);

header("Location: login.php?success=1");
exit;
?>