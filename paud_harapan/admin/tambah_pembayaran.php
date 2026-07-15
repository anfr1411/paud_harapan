<?php
session_start();

if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/logout.php");
    exit;
}

require_once '../config/koneksi.php';

// Proses simpan data pembayaran
if (isset($_POST['submit_bayar'])) {
    $nis           = mysqli_real_escape_string($koneksi, $_POST['nis']);
    $bulan         = mysqli_real_escape_string($koneksi, $_POST['bulan']);
    $jumlah        = (int)$_POST['jumlah'];
    $tanggal_bayar = $_POST['tanggal_bayar'];

    // Cek apakah siswa sudah bayar di bulan yang sama
    $cek = mysqli_query($koneksi, "SELECT * FROM pembayaran WHERE nis = '$nis' AND bulan = '$bulan'");
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('Siswa ini sudah melakukan pembayaran untuk bulan $bulan!'); window.history.back();</script>";
        exit;
    }

    $query = "INSERT INTO pembayaran (nis, bulan, jumlah, tanggal_bayar) VALUES ('$nis', '$bulan', '$jumlah', '$tanggal_bayar')";
    
    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Pembayaran SPP berhasil dicatat!'); window.location='pembayaran.php';</script>";
    } else {
        echo "<script>alert('Gagal mencatat pembayaran!'); window.history.back();</script>";
    }
}

// Ambil daftar siswa untuk pilihan dropdown
$query_siswa = mysqli_query($koneksi, "SELECT nis, nama_lengkap FROM siswa ORDER BY nama_lengkap ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input SPP - PAUD Harapan Bunda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f8f9fa; }
        .sidebar { height: 100vh; background-color: #007bff; color: white; position: fixed; width: 240px; top: 0; left: 0; }
        .main-content { margin-left: 240px; padding: 30px; }
        .nav-link-admin { color: rgba(255,255,255,0.8); text-decoration: none; display: block; padding: 12px 20px; font-weight: 600; }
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
    <a href="pembayaran.php" class="nav-link-admin text-warning">← Kembali</a>
</div>

<div class="main-content">
    <div class="container-fluid">
        <div class="mb-4">
            <h4 class="fw-bold text-dark mb-0">Catat Pembayaran SPP Baru</h4>
        </div>

        <div class="card border-0 shadow-sm bg-white p-4" style="max-width: 600px;">
            <form action="" method="POST">
                <div class="mb-3">
                    <label class="form-label small fw-bold">Pilih Siswa</label>
                    <select name="nis" class="form-select" required>
                        <option value="">-- Pilih Nama Siswa --</option>
                        <?php while ($s = mysqli_fetch_assoc($query_siswa)) { ?>
                            <option value="<?= $s['nis']; ?>"><?= $s['nis']; ?> - <?= $s['nama_lengkap']; ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Bulan Pembayaran</label>
                    <select name="bulan" class="form-select" required>
                        <option value="">-- Pilih Bulan --</option>
                        <option value="Juli">Juli</option>
                        <option value="Agustus">Agustus</option>
                        <option value="September">September</option>
                        <option value="Oktober">Oktober</option>
                        <option value="November">November</option>
                        <option value="Desember">Desember</option>
                        <option value="Januari">Januari</option>
                        <option value="Februari">Februari</option>
                        <option value="Maret">Maret</option>
                        <option value="April">April</option>
                        <option value="Mei">Mei</option>
                        <option value="Juni">Juni</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Nominal Pembayaran (Rp)</label>
                    <input type="number" name="jumlah" class="form-control" value="150000" required>
                    <small class="text-muted">Misal: 150000 (tanpa titik)</small>
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-bold">Tanggal Bayar</label>
                    <input type="date" name="tanggal_bayar" class="form-control" value="<?= date('Y-m-d'); ?>" required>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <button type="submit" name="submit_bayar" class="btn btn-success px-4 fw-bold">Simpan Pembayaran</button>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>