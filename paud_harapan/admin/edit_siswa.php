<?php
session_start();

if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/logout.php");
    exit;
}

require_once '../config/koneksi.php';

// Ambil NIS data yang mau diedit dari URL
if (!isset($_GET['nis'])) {
    header("Location: siswa.php");
    exit;
}
$nis_url = mysqli_real_escape_string($koneksi, $_GET['nis']);

// Ambil data siswa yang bersangkutan saat ini
$query_ambil = mysqli_query($koneksi, "SELECT * FROM siswa WHERE nis = '$nis_url'");
if (mysqli_num_rows($query_ambil) === 0) {
    header("Location: siswa.php");
    exit;
}
$data = mysqli_fetch_assoc($query_ambil);

// Proses Update Data
if (isset($_POST['submit_edit'])) {
    $nama_lengkap  = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $nama_ortu     = mysqli_real_escape_string($koneksi, $_POST['nama_ortu']);
    $password      = mysqli_real_escape_string($koneksi, $_POST['password']);

    $query_update = "UPDATE siswa SET 
                        nama_lengkap = '$nama_lengkap', 
                        jenis_kelamin = '$jenis_kelamin', 
                        nama_ortu = '$nama_ortu', 
                        password = '$password' 
                     WHERE nis = '$nis_url'";

    if (mysqli_query($koneksi, $query_update)) {
        echo "<script>alert('Data siswa berhasil diperbarui!'); window.location='siswa.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui data!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Siswa - PAUD Harapan Bunda</title>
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
    <a href="siswa.php" class="nav-link-admin">Data Siswa</a>
</div>

<div class="main-content">
    <div class="container-fluid">
        <div class="mb-4">
            <h4 class="fw-bold text-dark mb-0">Ubah Data Siswa</h4>
            <p class="text-muted small">Mengedit data siswa dengan NIS: <strong class="text-primary"><?= $data['nis']; ?></strong></p>
        </div>

        <div class="card border-0 shadow-sm bg-white p-4" style="max-width: 600px;">
            <form action="" method="POST">
                <div class="mb-3">
                    <label class="form-label small fw-bold">Nomor Induk Siswa (NIS)</label>
                    <input type="text" class="form-control bg-light" value="<?= $data['nis']; ?>" disabled>
                    <small class="text-muted">NIS tidak dapat diubah.</small>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Nama Lengkap Siswa</label>
                    <input type="text" name="nama_lengkap" class="form-control" value="<?= $data['nama_lengkap']; ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="form-select" required>
                        <option value="Laki-laki" <?= ($data['jenis_kelamin'] == 'Laki-laki') ? 'selected' : ''; ?>>Laki-laki</option>
                        <option value="Perempuan" <?= ($data['jenis_kelamin'] == 'Perempuan') ? 'selected' : ''; ?>>Perempuan</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Nama Orang Tua / Wali</label>
                    <input type="text" name="nama_ortu" class="form-control" value="<?= $data['nama_ortu']; ?>" required>
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-bold">Password Akun Orang Tua</label>
                    <input type="text" name="password" class="form-control" value="<?= $data['password']; ?>" required>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="siswa.php" class="btn btn-secondary px-4">Batal</a>
                    <button type="submit" name="submit_edit" class="btn btn-warning text-white px-4 fw-bold">Perbarui Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>