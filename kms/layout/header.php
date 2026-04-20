<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>KMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f5f7fb;
        }

        /* Sidebar */
        .sidebar {
            height: 100vh;
            background: linear-gradient(180deg, #0d6efd, #0b5ed7);
            color: white;
            position: fixed;
            width: 220px;
            padding-top: 20px;
        }

        .sidebar a {
            color: white;
            padding: 12px 20px;
            display: block;
            border-radius: 8px;
            margin: 5px 10px;
            transition: 0.3s;
        }

        .sidebar a:hover {
            background: rgba(255,255,255,0.2);
        }

        /* Content */
        .content {
            margin-left: 220px;
            padding: 25px;
        }

        /* Card */
        .card {
            border-radius: 15px;
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        /* Button */
        .btn {
            border-radius: 8px;
        }

        .table {
        border-radius: 10px;
        overflow: hidden;
        }

        h4 {
            font-weight: 600;
        }

        .card {
            border: none;
        }

        </style>
        </head>

        <body>

<div class="sidebar">
    <h4 class="text-center mb-4">📘 KMS</h4>

    <a href="/kms/dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="/kms/materi/index.php"><i class="bi bi-journal-text"></i> Materi</a>
    <a href="/kms/forum/index.php"><i class="bi bi-chat-dots"></i> Forum</a>
    <a href="/kms/soal/index.php"><i class="bi bi-pencil-square"></i> Bank Soal</a>
    <hr>
    <a href="/kms/auth/logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<div class="content">