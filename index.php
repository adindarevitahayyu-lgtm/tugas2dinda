<?php
require_once "Mahasiswa.php";
require_once "Dosen.php";
require_once "Admin.php";

// Object
$mhs = new Mahasiswa("Budi Santoso", "budi@gmail.com", "2211001");
$dosen = new Dosen("Dr. Andi Wijaya", "andi@kampus.ac.id", "04123456");
$admin = new Admin("Siti Rahma", "admin@kampus.ac.id", "ADM01");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sistem Kampus OOP</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #4e73df, #1cc88a);
            min-height: 100vh;
        }
        .card {
            border: none;
            border-radius: 15px;
        }
        .card-header {
            border-radius: 15px 15px 0 0 !important;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="container py-5">

    <div class="text-center text-white mb-5">
        <h1 class="fw-bold">Sistem Kampus Berbasis OOP</h1>
        <p class="mb-0">Tugas Praktikum WEB II</p>
    </div>

    <div class="row g-4">

        <!-- Mahasiswa -->
        <div class="col-md-4">
            <div class="card shadow-lg">
                <div class="card-header bg-primary text-white text-center">
                    Data Mahasiswa
                </div>
                <div class="card-body">
                    <p><strong>Nama:</strong> <?= $mhs->getNama(); ?></p>
                    <p><strong>Email:</strong> <?= $mhs->getEmail(); ?></p>
                    <p><strong>NIM:</strong> <?= $mhs->getNim(); ?></p>
                    <span class="badge bg-primary">Mahasiswa</span>
                </div>
            </div>
        </div>

        <!-- Dosen -->
        <div class="col-md-4">
            <div class="card shadow-lg">
                <div class="card-header bg-success text-white text-center">
                    Data Dosen
                </div>
                <div class="card-body">
                    <p><strong>Nama:</strong> <?= $dosen->getNama(); ?></p>
                    <p><strong>Email:</strong> <?= $dosen->getEmail(); ?></p>
                    <p><strong>NIDN:</strong> <?= $dosen->getNidn(); ?></p>
                    <span class="badge bg-success">Dosen</span>
                </div>
            </div>
        </div>

        <!-- Admin -->
        <div class="col-md-4">
            <div class="card shadow-lg">
                <div class="card-header bg-dark text-white text-center">
                    Data Admin
                </div>
                <div class="card-body">
                    <p><strong>Nama:</strong> <?= $admin->getNama(); ?></p>
                    <p><strong>Email:</strong> <?= $admin->getEmail(); ?></p>
                    <p><strong>ID Admin:</strong> <?= $admin->getIdAdmin(); ?></p>
                    <span class="badge bg-dark">Admin</span>
                </div>
            </div>
        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>