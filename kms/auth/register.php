<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register - KMS</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #0d6efd, #0b5ed7);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .register-card {
            width: 400px;
            border-radius: 15px;
        }
    </style>
</head>

<body>

<div class="card shadow register-card p-4">

    <div class="text-center mb-4">
        <h4 class="fw-bold">📝 Register KMS</h4>
        <p class="text-muted">Buat akun baru</p>
    </div>

    <!-- ERROR -->
    <?php if(isset($_GET['error']) && $_GET['error']==1){ ?>
        <div class="alert alert-danger">Semua field wajib diisi!</div>
    <?php } ?>

    <?php if(isset($_GET['error']) && $_GET['error']==2){ ?>
        <div class="alert alert-danger">Email sudah digunakan!</div>
    <?php } ?>

    <form method="POST" action="process_register.php">

        <!-- Nama -->
        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="nama" class="form-control" placeholder="Masukkan nama" required>
        </div>

        <!-- Email -->
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" placeholder="Masukkan email" required>
        </div>

        <!-- Password -->
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
        </div>

        <!-- Button -->
        <button type="submit" class="btn btn-success w-100">
            <i class="bi bi-person-plus"></i> Daftar
        </button>

    </form>

    <div class="text-center mt-3">
        <small>Sudah punya akun? 
            <a href="login.php">Login</a>
        </small>
    </div>

</div>

</body>
</html>