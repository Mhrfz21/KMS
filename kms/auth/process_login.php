<?php
session_start();
include("../config/database.php");

$email = $_POST['email'];
$password = $_POST['password'];

$query = "SELECT * FROM users 
          WHERE email='$email' AND password='$password'";

$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);

if ($data) {
    $_SESSION['user'] = $data['nama'];
    $_SESSION['user_id'] = $data['id'];
    $_SESSION['role'] = $data['role'];

    header("Location: ../dashboard.php");
    exit;
} else {
    header("Location: login.php?error=1");
    exit;
}
?>