<?php
session_start();

// Cek jika belum login ATAU yang login bukan admin, maka usir keluar
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/logout.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - PAUD Harapan Bunda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f8f9fa; }
        .sidebar { height: 100vh; background-color: #007bff; color: white; position: fixed; width: 240px; }
        .main-content { margin-left: 240px; padding: 30px; }
        .nav-link-admin { color: rgba(255,255,255,0.8); text-decoration: none; display: block; padding: 12px 20px; font-weight: 600; }
        .nav-link-admin:hover, .nav-link-admin.active { color: white; background-color: rgba(255,255,255,0.1); border-left: 4px solid #ffc107; }
    </style>
</head>
<body>

<div class="sidebar py-4">
    <div class="text-center mb-4 px-3">
        <img src="../assets/img/logo.png" alt="Logo" width="50" class="mb-2">
        <h6 class="fw-bold mb-0">SISTEM INFORMASI</h6>
        <small class="text-white-50">Halaman Admin</small>
    </div>
    <hr class="mx-3 bg-white">
    <a href="dashboard.php" class="nav-link-admin active">Dashboard</a>
    <a href="siswa.php" class="nav-link-admin">Data Siswa</a>
    <a href="pembayaran.php" class="nav-link-admin">Pembayaran SPP</a>
    <a href="galeri.php" class="nav-link-admin">Kelola Galeri</a>
    <a href="informasi.php" class="nav-link-admin">Kelola Informasi</a>
    <hr class="mx-3 bg-white">
    <a href="../auth/logout.php" class="nav-link-admin text-warning" onclick="return confirm('Yakin ingin keluar aplikasi?')">Keluar / Logout</a>
</div>

<div class="main-content">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold text-dark mb-0">Dashboard</h4>
                <p class="text-muted small">Selamat datang kembali di sistem akademik</p>
            </div>
            <div class="badge bg-primary px-3 py-2 fs-6">
                Halo, <?= $_SESSION['nama_lengkap']; ?> 👋
            </div>
        </div>

        <div class="card border-0 shadow-sm bg-white p-4 mb-4">
            <h5 class="fw-bold text-success">🎉 Login Berhasil!</h5>
            <p class="text-muted mb-0">Sekarang kamu sudah masuk ke dalam sistem backend admin yang aman. Di sini kamu bisa mengelola data siswa, pembayaran SPP, dan meng-upload dokumentasi kegiatan galeri untuk orang tua siswa.</p>
        </div>
    </div>
</div>

</body>
</html>