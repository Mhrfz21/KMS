<?php
session_start();
include("../config/database.php");

$mk = mysqli_query($conn, "SELECT * FROM mata_kuliah");

if(isset($_POST['submit'])){
    $id_mk = $_POST['id_mk'];
    $pertanyaan = $_POST['pertanyaan'];
    $jawaban = $_POST['jawaban'];

    mysqli_query($conn, "INSERT INTO soal (id_mk, pertanyaan, jawaban)
                         VALUES ('$id_mk','$pertanyaan','$jawaban')");

    header("Location: index.php");
}
?>

<?php 
include("../config/database.php");
include("../layout/header.php");

$mk = mysqli_query($conn, "SELECT * FROM mata_kuliah ORDER BY nama_mk ASC");

if(isset($_POST['submit'])){
    $id_mk = $_POST['id_mk'];
    $judul = $_POST['judul'];
    $isi = $_POST['isi'];
    $user_id = $_SESSION['user_id'];

    mysqli_query($conn, "INSERT INTO forum 
        (id_mk, judul_thread, isi, user_id) 
        VALUES ('$id_mk','$judul','$isi','$user_id')");

    echo "<div class='alert alert-success'>Thread berhasil dibuat!</div>";
}
?>

<!-- HEADER -->
<div class="mb-4">
  <h4 class="fw-semibold">➕ Buat Thread Diskusi</h4>
  <p class="text-muted">Mulai diskusi baru dengan mahasiswa lain</p>
</div>

<!-- FORM -->
<div class="card shadow-sm p-4">

<form method="POST">

  <!-- Mata Kuliah -->
  <div class="mb-3">
    <label class="form-label">Mata Kuliah</label>
    <select name="id_mk" class="form-select" required>
      <option value="">-- Pilih Mata Kuliah --</option>
      <?php while($row = mysqli_fetch_assoc($mk)) { ?>
        <option value="<?= $row['id'] ?>">
          <?= $row['nama_mk'] ?>
        </option>
      <?php } ?>
    </select>
  </div>

  <!-- Judul -->
  <div class="mb-3">
    <label class="form-label">Judul Thread</label>
    <input type="text" name="judul" class="form-control" placeholder="Masukkan judul diskusi" required>
  </div>

  <!-- Isi -->
  <div class="mb-3">
    <label class="form-label">Isi Diskusi</label>
    <textarea name="isi" class="form-control" rows="4" placeholder="Tulis isi diskusi..." required></textarea>
  </div>

  <!-- Button -->
  <div class="d-flex justify-content-between">
    <a href="index.php" class="btn btn-secondary">← Kembali</a>

    <button type="submit" name="submit" class="btn btn-success">
      <i class="bi bi-send"></i> Posting
    </button>
  </div>

</form>

</div>

<?php include("../layout/footer.php"); ?>