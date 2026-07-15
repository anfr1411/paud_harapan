<?php
session_start();

// Proteksi Halaman: Hanya user login yang bisa masuk
if (!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

require_once 'config/koneksi.php';
include 'include/header.php';
include 'include/navbar.php';

// Ambil semua data foto dari database
$query_galeri = mysqli_query($koneksi, "SELECT * FROM galeri ORDER BY tanggal_upload DESC");
?>

<div class="container" style="margin-top: 120px; margin-bottom: 60px; min-height: 70vh;">
    <div class="text-center mb-5">
        <h3 class="fw-bold text-dark">Publikasi & Galeri Kegiatan</h3>
        <p class="text-muted mx-auto" style="max-width: 600px;">Dokumentasi resmi seluruh agenda serta keseruan aktivitas belajar dan bermain anak-anak di PAUD Harapan Bunda.</p>
        <hr class="mx-auto bg-success" style="width: 80px; height: 3px;">
    </div>

    <div class="row row-cols-1 row-cols-md-3 g-4">
        <?php if (mysqli_num_rows($query_galeri) > 0) : ?>
            <?php while ($g = mysqli_fetch_assoc($query_galeri)) : ?>
                <div class="col">
                    <div class="card h-100 border-0 shadow-sm transition-card" style="border-radius: 15px; overflow: hidden; background: white;">
                        <div style="position: relative; width: 100%; height: 220px; overflow: hidden;">
                            <img src="assets/img/galeri/<?= $g['foto']; ?>" class="card-img-top w-100 h-100" alt="Kegiatan PAUD" style="object-fit: cover;">
                        </div>
                        <div class="card-body p-4">
                            <span class="badge bg-light text-secondary border mb-2">
                                📅 <?= date('d M Y', strtotime($g['tanggal_upload'])); ?>
                            </span>
                            <h5 class="card-title fw-bold text-dark mb-0 fs-6" style="line-height: 1.5;"><?= $g['judul']; ?></h5>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else : ?>
            <div class="col-12 text-center py-5 text-muted">
                <p class="fs-5 mb-1">📷 Galeri foto masih kosong.</p>
                <small>Belum ada dokumentasi publikasi terbaru yang diunggah oleh admin.</small>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
    .transition-card { transition: transform 0.3s ease, box-shadow 0.3s ease; }
    .transition-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important; }
</style>

<?php include 'include/footer.php'; ?>