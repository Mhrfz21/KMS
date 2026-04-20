<?php
session_start();
include("../config/database.php");

// VALIDASI ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = (int) $_GET['id'];

// AMBIL THREAD
$thread = mysqli_query($conn, "SELECT forum.*, users.nama 
    FROM forum
    JOIN users ON forum.user_id = users.id
    WHERE forum.id = $id");

$data = mysqli_fetch_assoc($thread);

// AMBIL KOMENTAR
$komentar = mysqli_query($conn, "SELECT komentar.*, users.nama 
    FROM komentar
    JOIN users ON komentar.user_id = users.id
    WHERE forum_id = $id");

// TAMBAH KOMENTAR
if(isset($_POST['kirim'])){
    $isi = mysqli_real_escape_string($conn, $_POST['isi']);
    $user_id = $_SESSION['user_id'];

    mysqli_query($conn, "INSERT INTO komentar (forum_id, isi, user_id)
                         VALUES ('$id','$isi','$user_id')");

    header("Location: detail.php?id=$id");
    exit;
}
?>

<?php include("../layout/header.php"); ?>

<!-- HEADER -->
<div class="mb-4">
  <h4 class="fw-semibold">💬 Detail Diskusi</h4>
  <p class="text-muted">Lihat dan beri komentar</p>
</div>

<!-- THREAD -->
<div class="card shadow-sm p-4 mb-4">

  <h5 class="fw-bold"><?= $data['judul_thread'] ?></h5>
  <p class="text-muted mb-2"><?= $data['isi'] ?></p>

  <div class="d-flex align-items-center mt-3">
    <div class="me-2">
      <i class="bi bi-person-circle fs-4"></i>
    </div>
    <small class="text-muted">Oleh <?= $data['nama'] ?></small>
  </div>

</div>

<!-- KOMENTAR LIST -->
<div class="card shadow-sm p-4 mb-4">

  <h6 class="fw-semibold mb-3">💬 Komentar</h6>

  <?php if(mysqli_num_rows($komentar) > 0) { ?>
    <?php while($k = mysqli_fetch_assoc($komentar)) { ?>
      
      <div class="border-bottom pb-3 mb-3">

        <div class="d-flex align-items-center mb-1">
          <i class="bi bi-person-circle me-2"></i>
          <b><?= $k['nama'] ?></b>
        </div>

        <p class="mb-0"><?= $k['isi'] ?></p>

      </div>

    <?php } ?>
  <?php } else { ?>
    <p class="text-muted">Belum ada komentar</p>
  <?php } ?>

</div>

<!-- FORM KOMENTAR -->
<div class="card shadow-sm p-4">

  <h6 class="fw-semibold mb-3">✏️ Tulis Komentar</h6>

  <form method="POST">

    <div class="mb-3">
      <textarea name="isi" class="form-control" rows="3" placeholder="Tulis komentar..." required></textarea>
    </div>

    <div class="d-flex justify-content-between">
      <a href="index.php" class="btn btn-secondary">← Kembali</a>

      <button type="submit" name="kirim" class="btn btn-primary">
        <i class="bi bi-send"></i> Kirim
      </button>
    </div>

  </form>

</div>

<?php include("../layout/footer.php"); ?>