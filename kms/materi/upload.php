<?php
session_start();
include("../config/database.php");

$query = "SELECT * FROM mata_kuliah";
$result = mysqli_query($conn, $query);
?>

<?php include("../layout/header.php"); ?>

<div class="mb-4">
  <h4 class="fw-semibold">⬆️ Upload Materi</h4>
  <p class="text-muted">Tambahkan materi baru ke sistem</p>
</div>

<div class="card shadow-sm p-4">

<form method="POST" enctype="multipart/form-data">

  <!-- Mata Kuliah -->
  <div class="mb-3">
    <label class="form-label">Mata Kuliah</label>
    <select name="id_mk" class="form-select" required>
      <option value="">-- Pilih Mata Kuliah --</option>
      <?php while($row = mysqli_fetch_assoc($mk)) { ?>
        <option value="<?= $row['id'] ?>"><?= $row['nama_mk'] ?></option>
      <?php } ?>
    </select>
  </div>

  <!-- Judul -->
  <div class="mb-3">
    <label class="form-label">Judul Materi</label>
    <input type="text" name="judul" class="form-control" placeholder="Masukkan judul materi" required>
  </div>

  <!-- File -->
  <div class="mb-3">
    <label class="form-label">Upload File</label>
    <input type="file" name="file" class="form-control" required>
    <small class="text-muted">Format: PDF, DOC, PPT</small>
  </div>

  <!-- Deskripsi -->
  <div class="mb-3">
    <label class="form-label">Deskripsi</label>
    <textarea name="deskripsi" class="form-control" rows="3" placeholder="Deskripsi materi"></textarea>
  </div>

  <!-- Button -->
  <div class="d-flex justify-content-between">
    <a href="index.php" class="btn btn-secondary">← Kembali</a>
    <button type="submit" name="upload" class="btn btn-primary">
      <i class="bi bi-upload"></i> Upload Materi
    </button>
  </div>

</form>

</div>

<?php include("../layout/footer.php"); ?>

<?php
if(isset($_POST['upload'])){

    $id_mk = $_POST['id_mk'];
    $judul = $_POST['judul'];
    $deskripsi = $_POST['deskripsi'];
    $user_id = $_SESSION['user_id'];

    $file = $_FILES['file']['name'];
    $tmp  = $_FILES['file']['tmp_name'];

    move_uploaded_file($tmp, "../uploads/" . $file);

    mysqli_query($conn, "INSERT INTO materi 
        (id_mk, judul, file, deskripsi, upload_by) 
        VALUES ('$id_mk','$judul','$file','$deskripsi','$user_id')");

    echo "Upload berhasil!";
}
?>

<?php
echo "UPLOAD MATERI";
?>