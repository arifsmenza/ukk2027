<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'owner') {
    header("Location: ../index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Owner - Sistem Parkir</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            <i class="bi bi-graph-up-arrow me-2"></i>SmartPark • Owner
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
            <span class="badge bg-success-subtle text-success mb-2">Role: Pemilik Parkir</span>
            <h3 class="fw-bold mb-1">Selamat Datang, <?= htmlspecialchars($_SESSION['nama_lengkap']) ?>!</h3>
            <p class="text-muted mb-0">Pantau rekap pendapatan harian, bulanan, serta performa operasional parkir.</p>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="text-success fs-2 mb-2"><i class="bi bi-bar-chart-line-fill"></i></div>
                    <h5 class="fw-bold">Laporan Pendapatan</h5>
                    <p class="text-muted small">Lihat ringkasan pemasukan parkir berdasarkan periode waktu.</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="text-primary fs-2 mb-2"><i class="bi bi-clipboard-data"></i></div>
                    <h5 class="fw-bold">Rekap Aktivitas Parkir</h5>
                    <p class="text-muted small">Tinjau jumlah kendaraan dan aktivitas petugas di lapangan.</p>
                </div>
            </div>
        </div>
    </div>
</main>

</body>
</html>