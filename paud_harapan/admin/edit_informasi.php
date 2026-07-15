<?php
session_start();

if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/logout.php");
    exit;
}

require_once '../config/koneksi.php';

// Ambil data lama berdasarkan ID yang diklik
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $query_ambil = mysqli_query($koneksi, "SELECT * FROM informasi WHERE id = $id");
    $data = mysqli_fetch_assoc($query_ambil);
    
    if (!$data) {
        header("Location: informasi.php");
        exit;
    }
} else {
    header("Location: informasi.php");
    exit;
}

// Proses Update Data
if (isset($_POST['update_informasi'])) {
    $judul        = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $kategori     = mysqli_real_escape_string($koneksi, $_POST['kategori']);
    $isi          = mysqli_real_escape_string($koneksi, $_POST['isi']);
    $tanggal_post = $_POST['tanggal_post'];

    $query_update = "UPDATE informasi SET judul='$judul', kategori='$kategori', isi='$isi', tanggal_post='$tanggal_post' WHERE id=$id";
    
    if (mysqli_query($koneksi, $query_update)) {
        echo "<script>alert('Informasi berhasil diperbarui!'); window.location='informasi.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui informasi!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Informasi - PAUD Harapan Bunda</title>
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
        <h6 class="fw-bold mb-0">SIAKAD PAUD</h6>
        <small class="text-white-50">Halaman Admin</small>
    </div>
    <hr class="mx-3 bg-white">
    <a href="informasi.php" class="nav-link-admin text-warning">← Kembali</a>
</div>

<div class="main-content">
    <div class="container-fluid">
        <h4 class="fw-bold text-dark mb-4">Edit Pengumuman</h4>

        <div class="card border-0 shadow-sm p-4 bg-white" style="max-width: 600px;">
            <form action="" method="POST">
                <div class="mb-3">
                    <label class="form-label small fw-bold">Judul Pengumuman</label>
                    <input type="text" name="judul" class="form-control" value="<?= htmlspecialchars($data['judul']); ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Kategori</label>
                    <select name="kategori" class="form-select" required>
                        <option value="PENTING" <?= ($data['kategori'] == 'PENTING') ? 'selected' : ''; ?>>PENTING</option>
                        <option value="AGENDA" <?= ($data['kategori'] == 'AGENDA') ? 'selected' : ''; ?>>AGENDA</option>
                        <option value="INFORMASI" <?= ($data['kategori'] == 'INFORMASI') ? 'selected' : ''; ?>>INFORMASI</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Isi Pengumuman</label>
                    <textarea name="isi" class="form-control" rows="6" required><?= htmlspecialchars($data['isi']); ?></textarea>
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-bold">Tanggal Terbit</label>
                    <input type="date" name="tanggal_post" class="form-control" value="<?= $data['tanggal_post']; ?>" required>
                </div>
                <div class="d-flex gap-2 justify-content-end">
                    <a href="informasi.php" class="btn btn-secondary px-4 fw-bold">Batal</a>
                    <button type="submit" name="update_informasi" class="btn btn-warning px-4 fw-bold text-dark">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>