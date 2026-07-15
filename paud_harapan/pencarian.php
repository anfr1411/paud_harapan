<?php
session_start();
require_once 'config/koneksi.php';
include 'include/header.php';
include 'include/navbar.php';

// Ambil kata kunci dari form pencarian
$keyword = '';
if (isset($_GET['keyword'])) {
    $keyword = mysqli_real_escape_string($koneksi, $_GET['keyword']);
}

// Cari data siswa yang namanya mirip dengan kata kunci di database
$query_cari = mysqli_query($koneksi, "SELECT nis, nama_lengkap FROM siswa WHERE nama_lengkap LIKE '%$keyword%'");
?>

<div class="container" style="margin-top: 130px; margin-bottom: 50px; min-height: 60vh;">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h4 class="fw-bold mb-1 text-dark">Hasil Pencarian Siswa</h4>
            <p class="text-muted small mb-4">Menampilkan hasil untuk kata kunci: <strong class="text-success">"<?= htmlspecialchars($keyword); ?>"</strong></p>

            <div class="list-group shadow-sm mb-4">
                <?php if (mysqli_num_rows($query_cari) > 0) : ?>
                    <?php while ($row = mysqli_fetch_assoc($query_cari)) : ?>
                        
                        <?php if (!isset($_SESSION['login'])) : ?>
                            <a href="auth/login.php" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3" onclick="alert('Peringatan: Anda harus Login sebagai Orang Tua/Admin terlebih dahulu untuk melihat detail data privasi siswa ini.');">
                                <div>
                                    <h6 class="mb-1 fw-bold text-primary"><?= $row['nama_lengkap']; ?></h6>
                                    <small class="text-muted">Klik untuk melihat info siswa</small>
                                </div>
                                <span class="badge bg-secondary rounded-pill">🔒 Terkunci</span>
                            </a>
                        
                        <?php else : ?>
                            <a href="siswa.php" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3">
                                <div>
                                    <h6 class="mb-1 fw-bold text-success"><?= $row['nama_lengkap']; ?></h6>
                                    <small class="text-muted">Nomor Induk Siswa: <?= $row['nis']; ?></small>
                                </div>
                                <span class="badge bg-success rounded-pill">Lihat Detail</span>
                            </a>
                        <?php endif; ?>

                    <?php endwhile; ?>
                <?php else : ?>
                    <div class="list-group-item py-5 text-center text-muted">
                        <p class="mb-0 fw-bold text-danger">Data siswa tidak ditemukan.</p>
                        <small>Pastikan ejaan nama anak sudah benar.</small>
                    </div>
                <?php endif; ?>
            </div>
            
            <a href="index.php" class="btn btn-outline-secondary btn-sm">← Kembali ke Beranda</a>
        </div>
    </div>
</div>

<?php include 'include/footer.php'; ?>