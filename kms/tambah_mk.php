<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">


<form method="POST">
    <div class="card shadow p-4">
    <h3>Tambah Mata Kuliah</h3>
    <input type="text" name="nama_mk" placeholder="Nama MK" required><br>
    <input type="number" name="semester" placeholder="Semester" required><br>
    <button class="btn btn-primary">Simpan</button>
</form>

<?php
include("config/database.php");

if(isset($_POST['nama_mk'])){
    $nama = $_POST['nama_mk'];
    $semester = $_POST['semester'];

    mysqli_query($conn, "INSERT INTO mata_kuliah (nama_mk, semester) 
                         VALUES ('$nama','$semester')");

    header("Location: dashboard.php");
}
?>