<?php
session_start();

// Proteksi Halaman Admin
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/logout.php");
    exit;
}

require_once '../config/koneksi.php';

if (isset($_POST['submit_tambah'])) {
    $nis           = mysqli_real_escape_string($koneksi, $_POST['nis']);
    $nama_lengkap  = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $nama_ortu     = mysqli_real_escape_string($koneksi, $_POST['nama_ortu']);
    $password      = mysqli_real_escape_string($koneksi, $_POST['password']);

    // Cek apakah NIS sudah digunakan oleh siswa lain
    $cek_nis = mysqli_query($koneksi, "SELECT nis FROM siswa WHERE nis = '$nis'");
    if (mysqli_num_rows($cek_nis) > 0) {
        echo "<script>alert('Error: NIS sudah terdaftar! Gunakan NIS lain.'); window.history.back();</script>";
        exit;
    }

    // Query tambah ke database
    $query_tambah = "INSERT INTO siswa (nis, nama_lengkap, jenis_kelamin, nama_ortu, password) 
                     VALUES ('$nis', '$nama_lengkap', '$jenis_kelamin', '$nama_ortu', '$password')";
    
    if (mysqli_query($koneksi, $query_tambah)) {
        echo "<script>alert('Data siswa berhasil ditambahkan!'); window.location='siswa.php';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan data siswa!'); window.location='siswa.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Siswa - PAUD Harapan Bunda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f8f9fa; }
        .sidebar { height: 100vh; background-color: #007bff; color: white; position: fixed; width: 240px; top: 0; left: 0; }
        .main-content { margin-left: 240px; padding: 30px; }
        .nav-link-admin { color: rgba(255,255,255,0.8); text-decoration: none; display: block; padding: 12px 20px; font-weight: 600; }
        .nav-link-admin:hover { color: white; background-color: rgba(255,255,255,0.1); }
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
    <hr class="mx-3 bg-white">
    <a href="../auth/logout.php" class="nav-link-admin text-warning">Keluar</a>
</div>

<div class="main-content">
    <div class="container-fluid">
        <div class="mb-4">
            <h4 class="fw-bold text-dark mb-0">Tambah Data Siswa Baru</h4>
            <p class="text-muted small">Silakan isi formulir di bawah ini dengan lengkap</p>
        </div>

        <div class="card border-0 shadow-sm bg-white p-4" style="max-width: 600px;">
            <form action="" method="POST">
                <div class="mb-3">
                    <label class="form-label small fw-bold">Nomor Induk Siswa (NIS)</label>
                    <input type="text" name="nis" class="form-control" placeholder="Contoh: 12346" required autocomplete="off">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Nama Lengkap Siswa</label>
                    <input type="text" name="nama_lengkap" class="form-control" placeholder="Nama Lengkap Anak" required autocomplete="off">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="form-select" strict required>
                        <option value="">-- Pilih Jenis Kelamin --</option>
                        <option value="Laki-laki">Laki-laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Nama Orang Tua / Wali</label>
                    <input type="text" name="nama_ortu" class="form-control" placeholder="Nama Ayah/Ibu" required autocomplete="off">
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-bold">Password Akun Orang Tua</label>
                    <input type="text" name="password" class="form-control" placeholder="Password untuk Ortu login" required autocomplete="off">
                    <small class="text-muted">Password ini akan digunakan Orang Tua siswa untuk membuka menu terkunci di web depan.</small>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="siswa.php" class="btn btn-secondary px-4">Batal</a>
                    <button type="submit" name="submit_tambah" class="btn btn-primary px-4 fw-bold">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>