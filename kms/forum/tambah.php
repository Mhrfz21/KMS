<?php
session_start();
include("../config/database.php");

$mk = mysqli_query($conn, "SELECT * FROM mata_kuliah");

if(isset($_POST['submit'])){
    $id_mk = $_POST['id_mk'];
    $judul = $_POST['judul'];
    $isi = $_POST['isi'];
    $user_id = $_SESSION['user_id'];

    mysqli_query($conn, "INSERT INTO forum 
        (id_mk, judul_thread, isi, user_id) 
        VALUES ('$id_mk','$judul','$isi','$user_id')");

    header("Location: index.php");
}
?>

<h2>Buat Thread</h2>

<form method="POST">
    <select name="id_mk" required>
        <option value="">Pilih Mata Kuliah</option>
        <?php while($row = mysqli_fetch_assoc($mk)) { ?>
            <option value="<?= $row['id'] ?>"><?= $row['nama_mk'] ?></option>
        <?php } ?>
    </select><br><br>

    <input type="text" name="judul" placeholder="Judul Thread" required><br><br>

    <textarea name="isi" placeholder="Isi diskusi"></textarea><br><br>

    <button type="submit" name="submit">Posting</button>
</form>