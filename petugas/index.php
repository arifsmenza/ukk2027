<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'petugas') {
    header("Location: ../index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Petugas - Sistem Parkir</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            <i class="bi bi-car-front-fill me-2"></i>SmartPark • Petugas
        </a>
        <div class="d-flex align-items-center gap-3">
            <span class="text-white small">
                <i class="bi bi-person-circle me-1"></i><?= htmlspecialchars($_SESSION['nama_lengkap']) ?>
            </span>
            <a href="../logout.php" class="btn btn-light btn-sm fw-semibold">
                <i class="bi bi-box-arrow-right me-1"></i>Logout
            </a>
        </div>
    </div>
</nav>

<main class="container py-5">
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <span class="badge bg-info-subtle text-dark mb-2">Role: Petugas Lapangan</span>
            <h3 class="fw-bold mb-1">Halo, <?= htmlspecialchars($_SESSION['nama_lengkap']) ?>!</h3>
            <p class="text-muted mb-0">Catat kendaraan masuk, proses kendaraan keluar, dan cetak karcis parkir.</p>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="text-primary fs-2 mb-2"><i class="bi bi-box-arrow-in-down"></i></div>
                    <h5 class="fw-bold">Kendaraan Masuk</h5>
                    <p class="text-muted small">Input nomor polisi, jenis kendaraan, dan waktu masuk.</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="text-success fs-2 mb-2"><i class="bi bi-box-arrow-up"></i></div>
                    <h5 class="fw-bold">Kendaraan Keluar & Pembayaran</h5>
                    <p class="text-muted small">Hitung durasi parkir, tagihan biaya, dan selesaikan transaksi.</p>
                </div>
            </div>
        </div>
    </div>
</main>

</body>
</html>