<?php
include("../config/database.php");

$query = "SELECT forum.*, mata_kuliah.nama_mk, users.nama 
          FROM forum
          JOIN mata_kuliah ON forum.id_mk = mata_kuliah.id
          JOIN users ON forum.user_id = users.id";

$result = mysqli_query($conn, $query);
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<?php include("../layout/header.php"); ?>

<div class="mb-4">
  <h4 class="fw-semibold">💬 Forum Diskusi</h4>
  <p class="text-muted">Diskusi antar mahasiswa</p>
</div>

<div class="card shadow-sm p-4">

<div class="d-flex justify-content-between mb-3">
  <h5>Thread Diskusi</h5>
  <a href="tambah.php" class="btn btn-success btn-sm">
    <i class="bi bi-plus"></i> Buat Thread
  </a>
</div>

<table class="table table-hover">
<?php $no=1; while($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $row['judul_thread'] ?></td>
    <td><?= $row['nama_mk'] ?></td>
    <td><?= $row['nama'] ?></td>
    <td>
        <a href="detail.php?id=<?= $row['id'] ?>">Lihat</a>
    </td>
</tr>
<?php } ?>
</table>