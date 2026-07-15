<?php
session_start();

// Proteksi Halaman Admin
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/logout.php");
    exit;
}

require_once '../config/koneksi.php';

// Fitur Hapus Data Siswa
if (isset($_GET['hapus'])) {
    $nis_hapus = mysqli_real_escape_string($koneksi, $_GET['hapus']);
    $query_hapus = "DELETE FROM siswa WHERE nis = '$nis_hapus'";
    
    if (mysqli_query($koneksi, $query_hapus)) {
        echo "<script>alert('Data siswa berhasil dihapus!'); window.location='siswa.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus data!'); window.location='siswa.php';</script>";
    }
}

// Mengambil semua data siswa dari database
$query_siswa = "SELECT * FROM siswa ORDER BY nis ASC";
$result_siswa = mysqli_query($koneksi, $query_siswa);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa - PAUD Harapan Bunda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f8f9fa; }
        .sidebar { height: 100vh; background-color: #007bff; color: white; position: fixed; width: 240px; top: 0; left: 0; }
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
    <a href="dashboard.php" class="nav-link-admin">Dashboard</a>
    <a href="siswa.php" class="nav-link-admin active">Data Siswa</a>
    <a href="pembayaran.php" class="nav-link-admin">Pembayaran SPP</a>
    <a href="galeri.php" class="nav-link-admin">Kelola Galeri</a>
    <a href="informasi.php" class="nav-link-admin">Kelola Informasi</a>
    <hr class="mx-3 bg-white">
    <a href="../auth/logout.php" class="nav-link-admin text-warning" onclick="return confirm('Yakin ingin keluar aplikasi?')">Keluar / Logout</a>
</div>

<div class="main-content">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold text-dark mb-0">Manajemen Data Siswa</h4>
            <a href="tambah_siswa.php" class="btn btn-primary fw-bold">+ Tambah Siswa</a>
        </div>

        <div class="card border-0 shadow-sm bg-white p-4">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center">No</th>
                            <th>NIS</th>
                            <th>Nama Lengkap</th>
                            <th>Jenis Kelamin</th>
                            <th>Nama Orang Tua</th>
                            <th>Password Ortu</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        if (mysqli_num_rows($result_siswa) > 0) {
                            while ($row = mysqli_fetch_assoc($result_siswa)) { 
                        ?>
                            <tr>
                                <td class="text-center"><?= $no++; ?></td>
                                <td><span class="badge bg-secondary"><?= $row['nis']; ?></span></td>
                                <td class="fw-bold"><?= $row['nama_lengkap']; ?></td>
                                <td><?= $row['jenis_kelamin']; ?></td>
                                <td><?= $row['nama_ortu']; ?></td>
                                <td><?= $row['password']; ?></td>
                                <td class="text-center">
                                    <a href="edit_siswa.php?nis=<?= $row['nis']; ?>" class="btn btn-sm btn-warning text-white fw-bold">Edit</a>
                                    <a href="siswa.php?hapus=<?= $row['nis']; ?>" class="btn btn-sm btn-danger fw-bold" onclick="return confirm('Apakah Anda yakin ingin menghapus siswa <?= $row['nama_lengkap']; ?>? Semua data pembayaran terkait juga akan terhapus!');">Hapus</a>
                                </td>
                            </tr>
                        <?php 
                            } 
                        } else {
                        ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted py-3">Belum ada data siswa yang terdaftar.</td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>