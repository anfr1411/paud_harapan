<?php
session_start();

if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/logout.php");
    exit;
}

require_once '../config/koneksi.php';

// 1. PROSES UPLOAD FOTO BARU
if (isset($_POST['submit_galeri'])) {
    $judul  = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $tanggal = $_POST['tanggal_upload'];
    
    // Ambil data file foto
    $nama_foto = $_FILES['foto']['name'];
    $tmp_name  = $_FILES['foto']['tmp_name'];
    
    // Generate nama foto baru agar tidak bentrok jika ada nama file yang sama
    $ekstensi_foto = pathinfo($nama_foto, PATHINFO_EXTENSION);
    $nama_foto_baru = time() . '_' . rand(100, 999) . '.' . $ekstensi_foto;
    
    // Tempat memindahkan foto
    $folder_tujuan = "../assets/img/galeri/" . $nama_foto_baru;

    if (move_uploaded_file($tmp_name, $folder_tujuan)) {
        $query = "INSERT INTO galeri (judul, foto, tanggal_upload) VALUES ('$judul', '$nama_foto_baru', '$tanggal')";
        if (mysqli_query($koneksi, $query)) {
            echo "<script>alert('Foto publikasi berhasil ditambahkan!'); window.location='galeri.php';</script>";
        }
    } else {
        echo "<script>alert('Gagal mengunggah gambar!'); window.location='galeri.php';</script>";
    }
}

// 2. PROSES HAPUS FOTO
if (isset($_GET['hapus'])) {
    $id_hapus = (int)$_GET['hapus'];
    
    // Cari tahu nama file fotonya terlebih dahulu untuk dihapus dari folder
    $cari_foto = mysqli_query($koneksi, "SELECT foto FROM galeri WHERE id = $id_hapus");
    $data_foto = mysqli_fetch_assoc($cari_foto);
    
    if ($data_foto) {
        $path_foto = "../assets/img/galeri/" . $data_foto['foto'];
        if (file_exists($path_foto)) {
            unlink($path_foto); // Menghapus file gambar dari penyimpanan lokal laptop
        }
        
        mysqli_query($koneksi, "DELETE FROM galeri WHERE id = $id_hapus");
        echo "<script>alert('Publikasi berhasil dihapus!'); window.location='galeri.php';</script>";
    }
}

// Ambil semua data galeri
$result_galeri = mysqli_query($koneksi, "SELECT * FROM galeri ORDER BY tanggal_upload DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Galeri - PAUD Harapan Bunda</title>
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
    <a href="pembayaran.php" class="nav-link-admin">Pembayaran SPP</a>
    <a href="galeri.php" class="nav-link-admin active">Kelola Galeri</a>
    <a href="informasi.php" class="nav-link-admin">Kelola Informasi</a>
    <hr class="mx-3 bg-white">
    <a href="../auth/logout.php" class="nav-link-admin text-warning">Keluar / Logout</a>
</div>

<div class="main-content">
    <div class="container-fluid">
        <h4 class="fw-bold text-dark mb-4">Kelola Galeri & Publikasi Kegiatan</h4>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm p-4 bg-white">
                    <h5 class="fw-bold mb-3 text-primary">Tambah Foto Kegiatan</h5>
                    <form action="" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Judul Kegiatan / Publikasi</label>
                            <input type="text" name="judul" class="form-control" placeholder="Contoh: Lomba Mewarnai 2026" required autocomplete="off">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Pilih File Foto</label>
                            <input type="file" name="foto" class="form-control" accept="image/*" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-bold">Tanggal Kegiatan</label>
                            <input type="date" name="tanggal_upload" class="form-control" value="<?= date('Y-m-d'); ?>" required>
                        </div>
                        <button type="submit" name="submit_galeri" class="btn btn-primary w-100 fw-bold">Unggah Publikasi</button>
                    </form>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card border-0 shadow-sm p-4 bg-white">
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle text-center small">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 50px;">No</th>
                                    <th>Pratinjau Foto</th>
                                    <th>Judul Kegiatan</th>
                                    <th>Tanggal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $no = 1;
                                if (mysqli_num_rows($result_galeri) > 0) {
                                    while ($g = mysqli_fetch_assoc($result_galeri)) { 
                                ?>
                                    <tr>
                                        <td><?= $no++; ?></td>
                                        <td>
                                            <img src="../assets/img/galeri/<?= $g['foto']; ?>" alt="Foto" width="90" class="img-thumbnail" style="height: 60px; object-fit: cover;">
                                        </td>
                                        <td class="text-start fw-bold"><?= $g['judul']; ?></td>
                                        <td><?= date('d-m-Y', strtotime($g['tanggal_upload'])); ?></td>
                                        <td>
                                            <a href="galeri.php?hapus=<?= $g['id']; ?>" class="btn btn-sm btn-danger fw-bold" onclick="return confirm('Hapus foto kegiatan ini?');">Hapus</a>
                                        </td>
                                    </tr>
                                <?php 
                                    } 
                                } else {
                                ?>
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">Belum ada foto kegiatan yang diunggah.</td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>