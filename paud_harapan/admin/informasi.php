<?php
session_start();

if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/logout.php");
    exit;
}

require_once '../config/koneksi.php';

// 1. PROSES TAMBAH INFORMASI
if (isset($_POST['submit_informasi'])) {
    $judul        = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $kategori     = mysqli_real_escape_string($koneksi, $_POST['kategori']);
    $isi          = mysqli_real_escape_string($koneksi, $_POST['isi']);
    $tanggal_post = $_POST['tanggal_post'];

    $query = "INSERT INTO informasi (judul, kategori, isi, tanggal_post) VALUES ('$judul', '$kategori', '$isi', '$tanggal_post')";
    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Informasi baru berhasil diterbitkan!'); window.location='informasi.php';</script>";
    }
}

// 2. PROSES HAPUS INFORMASI
if (isset($_GET['hapus'])) {
    $id_hapus = (int)$_GET['hapus'];
    if (mysqli_query($koneksi, "DELETE FROM informasi WHERE id = $id_hapus")) {
        echo "<script>alert('Informasi berhasil dihapus!'); window.location='informasi.php';</script>";
    }
}

// Ambil semua data informasi
$result_info = mysqli_query($koneksi, "SELECT * FROM informasi ORDER BY tanggal_post DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Informasi - PAUD Harapan Bunda</title>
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
    <a href="galeri.php" class="nav-link-admin">Kelola Galeri</a>
    <a href="informasi.php" class="nav-link-admin active">Kelola Informasi</a>
    <hr class="mx-3 bg-white">
    <a href="../auth/logout.php" class="nav-link-admin text-warning">Keluar / Logout</a>
</div>

<div class="main-content">
    <div class="container-fluid">
        <h4 class="fw-bold text-dark mb-4">Kelola Papan Informasi Sekolah</h4>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm p-4 bg-white">
                    <h5 class="fw-bold mb-3 text-primary">Buat Pengumuman</h5>
                    <form action="" method="POST">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Judul Pengumuman</label>
                            <input type="text" name="judul" class="form-control" placeholder="Contoh: Libur Semester Ganjil" required autocomplete="off">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Kategori</label>
                            <select name="kategori" class="form-select" required>
                                <option value="PENTING">PENTING</option>
                                <option value="AGENDA">AGENDA</option>
                                <option value="INFORMASI">INFORMASI</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Isi Pengumuman</label>
                            <textarea name="isi" class="form-control" rows="5" placeholder="Tulis detail informasi di sini..." required></textarea>
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-bold">Tanggal Terbit</label>
                            <input type="date" name="tanggal_post" class="form-control" value="<?= date('Y-m-d'); ?>" required>
                        </div>
                        <button type="submit" name="submit_informasi" class="btn btn-primary w-100 fw-bold">Terbitkan Informasi</button>
                    </form>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card border-0 shadow-sm p-4 bg-white">
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle small">
                            <thead class="table-light text-center">
                                <tr>
                                    <th style="width: 40px;">No</th>
                                    <th>Info Pengumuman</th>
                                    <th style="width: 100px;">Kategori</th>
                                    <th style="width: 130px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $no = 1;
                                if (mysqli_num_rows($result_info) > 0) {
                                    while ($info = mysqli_fetch_assoc($result_info)) { 
                                ?>
                                    <tr>
                                        <td class="text-center"><?= $no++; ?></td>
                                        <td>
                                            <strong class="text-dark"><?= $info['judul']; ?></strong>
                                            <br>
                                            <small class="text-muted">Dibuat: <?= date('d-m-Y', strtotime($info['tanggal_post'])); ?></small>
                                            <p class="mb-0 text-secondary text-truncate" style="max-width: 350px;"><?= $info['isi']; ?></p>
                                        </td>
                                        <td class="text-center">
                                            <?php
                                            $badge = 'bg-secondary';
                                            if ($info['kategori'] == 'PENTING') $badge = 'bg-danger';
                                            if ($info['kategori'] == 'AGENDA') $badge = 'bg-info text-dark';
                                            ?>
                                            <span class="badge <?= $badge; ?>"><?= $info['kategori']; ?></span>
                                        </td>
                                        <td class="text-center">
                                            <a href="edit_informasi.php?id=<?= $info['id']; ?>" class="btn btn-sm btn-warning fw-bold text-dark">Edit</a>
                                            <a href="informasi.php?id=<?= $info['id']; ?>&hapus=<?= $info['id']; ?>" class="btn btn-sm btn-danger fw-bold" onclick="return confirm('Hapus pengumuman ini?');">Hapus</a>
                                        </td>
                                    </tr>
                                <?php 
                                    } 
                                } else {
                                ?>
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4">Belum ada papan informasi yang dibuat.</td>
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