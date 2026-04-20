<?php
include("../config/database.php");

$query = "SELECT materi.*, mata_kuliah.nama_mk 
          FROM materi
          JOIN mata_kuliah ON materi.id_mk = mata_kuliah.id";

$result = mysqli_query($conn, $query);
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<?php include("../layout/header.php"); ?>

<div class="mb-4">
  <h4 class="fw-semibold">📚 Daftar Materi</h4>
  <p class="text-muted">Semua materi pembelajaran tersedia di sini</p>
</div>

<div class="card shadow-sm p-4">

  <div class="d-flex justify-content-between mb-3">
    <h5>Data Materi</h5>
    <a href="upload.php" class="btn btn-primary btn-sm">
      <i class="bi bi-plus"></i> Upload
    </a>
  </div>

  <table class="table table-hover align-middle">
    <thead class="table-primary">
      <tr>
        <th>No</th>
        <th>Judul</th>
        <th>Mata Kuliah</th>
        <th>File</th>
      </tr>
    </thead>
    
<?php $no=1; while($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $row['judul'] ?></td>
    <td><?= $row['nama_mk'] ?></td>
    <td>
        <a href="../uploads/<?= $row['file'] ?>" target="_blank">
            Download
        </a>
    </td>
</tr>
<?php } ?>
</table>
