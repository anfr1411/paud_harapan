<?php
session_start();

if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/logout.php");
    exit;
}

require_once '../config/koneksi.php';

// Fitur Hapus Data Pembayaran
if (isset($_GET['hapus'])) {
    $id_hapus = (int)$_GET['hapus'];
    if (mysqli_query($koneksi, "DELETE FROM pembayaran WHERE id = $id_hapus")) {
        echo "<script>alert('Data pembayaran berhasil dihapus!'); window.location='pembayaran.php';</script>";
    }
}

// Ambil data pembayaran dan gabungkan (JOIN) dengan nama siswa dari tabel siswa
$query_spp = "SELECT pembayaran.*, siswa.nama_lengkap 
              FROM pembayaran 
              JOIN siswa ON pembayaran.nis = siswa.nis 
              ORDER BY pembayaran.tanggal_bayar DESC";
$result_spp = mysqli_query($koneksi, $query_spp);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran SPP - PAUD Harapan Bunda</title>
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
    <a href="siswa.php" class="nav-link-admin">Data Siswa</a>
    <a href="pembayaran.php" class="nav-link-admin active">Pembayaran SPP</a>
    <a href="galeri.php" class="nav-link-admin">Kelola Galeri</a>
    <a href="informasi.php" class="nav-link-admin">Kelola Informasi</a>
    <hr class="mx-3 bg-white">
    <a href="../auth/logout.php" class="nav-link-admin text-warning">Keluar / Logout</a>
</div>

<div class="main-content">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold text-dark mb-0">Riwayat Pembayaran SPP</h4>
            <a href="tambah_pembayaran.php" class="btn btn-success fw-bold">+ Catat Pembayaran</a>
        </div>

        <div class="card border-0 shadow-sm bg-white p-4">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center">No</th>
                            <th>Tanggal Bayar</th>
                            <th>NIS</th>
                            <th>Nama Siswa</th>
                            <th>Bulan</th>
                            <th>Jumlah (Rp)</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        if (mysqli_num_rows($result_spp) > 0) {
                            while ($row = mysqli_fetch_assoc($result_spp)) { 
                        ?>
                            <tr>
                                <td class="text-center"><?= $no++; ?></td>
                                <td><?= date('d-m-Y', strtotime($row['tanggal_bayar'])); ?></td>
                                <td><span class="badge bg-secondary"><?= $row['nis']; ?></span></td>
                                <td class="fw-bold"><?= $row['nama_lengkap']; ?></td>
                                <td><span class="badge bg-info text-dark"><?= $row['bulan']; ?></span></td>
                                <td class="text-success fw-bold">Rp <?= number_format($row['jumlah'], 0, ',', '.'); ?></td>
                                <td class="text-center">
                                    <a href="pembayaran.php?hapus=<?= $row['id']; ?>" class="btn btn-sm btn-danger fw-bold" onclick="return confirm('Hapus data pembayaran ini?');">Hapus</a>
                                </td>
                            </tr>
                        <?php 
                            } 
                        } else {
                        ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted py-3">Belum ada transaksi pembayaran.</td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</body>
</html>