<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Sistem Parkir</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            <i class="bi bi-shield-lock-fill text-info me-2"></i>SmartPark • Admin
        </a>
        <div class="d-flex align-items-center gap-3">
            <span class="text-light small">
                <i class="bi bi-person-circle me-1"></i><?= htmlspecialchars($_SESSION['nama_lengkap']) ?>
            </span>
            <a href="../logout.php" class="btn btn-outline-danger btn-sm">
                <i class="bi bi-box-arrow-right me-1"></i>Logout
            </a>
        </div>
    </div>
</nav>

<main class="container py-5">
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <span class="badge bg-primary-subtle text-primary mb-2">Role: Administrator</span>
            <h3 class="fw-bold mb-1">Selamat Datang, <?= htmlspecialchars($_SESSION['nama_lengkap']) ?>!</h3>
            <p class="text-muted mb-0">Kelola data pengguna, tarif parkir, area parkir, dan pengaturan sistem.</p>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="text-primary fs-2 mb-2"><i class="bi bi-people-fill"></i></div>
                    <h5 class="fw-bold">Manajemen User</h5>
                    <p class="text-muted small">Tambah, edit, dan atur status aktif akun admin, petugas, dan owner.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="text-success fs-2 mb-2"><i class="bi bi-cash-coin"></i></div>
                    <h5 class="fw-bold">Tarif Parkir</h5>
                    <p class="text-muted small">Atur tarif kendaraan roda dua, roda empat, atau tarif per jam.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="text-warning fs-2 mb-2"><i class="bi bi-geo-alt-fill"></i></div>
                    <h5 class="fw-bold">Area & Slot Parkir</h5>
                    <p class="text-muted small">Pantau kapasitas dan zona parkir yang tersedia.</p>
                </div>
            </div>
        </div>
    </div>
</main>

</body>
</html>