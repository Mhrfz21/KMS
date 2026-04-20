<?php
session_start();
include("config/database.php");

if (!isset($_SESSION['user'])) {
    header("Location: auth/login.php");
    exit;
}

$query = "SELECT * FROM mata_kuliah";
$result = mysqli_query($conn, $query);


include("layout/header.php");
?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-4">

<h3 class="mb-4">👋 Selamat datang, <?= $_SESSION['user'] ?></h3>

<div class="row g-4">

  <div class="col-md-4">
    <div class="card shadow-sm p-3">
      <h5>📚 Materi</h5>
      <p class="text-muted">Kelola file pembelajaran</p>
      <a href="materi/index.php" class="btn btn-primary btn-sm">Masuk</a>
    </div>
  </div>

  <div class="col-md-4">
    <div class="card shadow-sm p-3">
      <h5>💬 Forum</h5>
      <p class="text-muted">Diskusi mahasiswa</p>
      <a href="forum/index.php" class="btn btn-success btn-sm">Masuk</a>
    </div>
  </div>

  <div class="col-md-4">
    <div class="card shadow-sm p-3">
      <h5>📝 Bank Soal</h5>
      <p class="text-muted">Latihan & evaluasi</p>
      <a href="soal/index.php" class="btn btn-warning btn-sm">Masuk</a>
    </div>
  </div>

</div>

</div>

<h4 class="mt-4">Daftar Mata Kuliah</h4>

<a href="tambah_mk.php" class="btn btn-primary mb-3">+ Tambah Mata Kuliah</a>

<table class="table table-hover align-middle shadow-sm">
<thead class="table-primary">
    <tr>
    <th>No</th>
    <th>Nama</th>
    <th>Semester</th>
    <th>Aksi</th>
    </tr>
</thead>

<?php $no = 1; while($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?= $no++ ?></td>
    <td>
    <span class="badge bg-primary"><?= $row['nama_mk'] ?></span>
    </td>
    <td><?= $row['semester'] ?></td>
    <td>
        <a href="hapus_mk.php?id=<?= $row['id'] ?>" 
        class="btn btn-danger btn-sm"
        onclick="return confirm('Yakin ingin menghapus mata kuliah ini?')">
        Hapus
        </a>
    </td>
</tr>
<?php } ?>
</table>

<?php include("layout/footer.php"); ?>