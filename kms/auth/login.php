<form method="POST" action="process_login.php">
<?php
session_start();
?>

<?php if(isset($_GET['error'])) { ?>
  <div class="alert alert-danger">Email atau password salah!</div>
<?php } ?>

<?php if(isset($_GET['success'])) { ?>
  <div class="alert alert-success">Registrasi berhasil, silakan login!</div>
<?php } ?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - KMS</title>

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

        .login-card {
            width: 400px;
            border-radius: 15px;
        }
    </style>
</head>

<body>

<div class="card shadow login-card p-4">

    <div class="text-center mb-4">
        <h4 class="fw-bold">📘 KMS Login</h4>
        <p class="text-muted">Masuk ke sistem</p>
    </div>

    <form method="POST" action="process_login.php">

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
        <button type="submit" class="btn btn-primary w-100">
            <i class="bi bi-box-arrow-in-right"></i> Login
        </button>

    </form>

    <div class="text-center mt-3">
        <small>Belum punya akun? 
            <a href="register.php">Register</a>
        </small>
    </div>

</div>

</body>
</html>
</form>
<a href="register.php">Register</a>