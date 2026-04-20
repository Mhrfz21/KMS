<?php
include("../config/database.php");

$query = "SELECT soal.*, mata_kuliah.nama_mk 
          FROM soal
          JOIN mata_kuliah ON soal.id_mk = mata_kuliah.id";

$result = mysqli_query($conn, $query);
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<?php include("../layout/header.php"); ?>

<div class="mb-4">
  <h4 class="fw-semibold">📝 Bank Soal</h4>
  <p class="text-muted">Latihan dan evaluasi</p>
</div>

<div class="card shadow-sm p-4">

<div class="d-flex justify-content-between mb-3">
  <h5>Daftar Soal</h5>
  <a href="tambah.php" class="btn btn-warning btn-sm">
    <i class="bi bi-plus"></i> Tambah
  </a>
</div>

<?php $no=1; while($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $row['nama_mk'] ?></td>
    <td><?= $row['pertanyaan'] ?></td>
    <td>
        <button onclick="toggleJawaban('j<?= $row['id'] ?>')">
            Lihat Jawaban
        </button>
        <div id="j<?= $row['id'] ?>" style="display:none;">
            <?= $row['jawaban'] ?>
        </div>
    </td>
</tr>
<?php } ?>
</table>

<script>
function toggleJawaban(id){
    var el = document.getElementById(id);
    if(el.style.display === "none"){
        el.style.display = "block";
    } else {
        el.style.display = "none";
    }
}
</script>