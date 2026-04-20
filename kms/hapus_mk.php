<?php
include("config/database.php");

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM mata_kuliah WHERE id=$id");

header("Location: dashboard.php");
?>