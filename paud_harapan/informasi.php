<?php
session_start();
require_once 'config/koneksi.php';
include 'include/header.php';
include 'include/navbar.php';

// Ambil semua data informasi dari database
$query_informasi = mysqli_query($koneksi, "SELECT * FROM informasi ORDER BY tanggal_post DESC");
?>

<div class="container" style="margin-top: 120px; margin-bottom: 60px; min-height: 70vh;">
    <div class="text-center mb-5">
        <h3 class="fw-bold text-dark">Papan Informasi & Pengumuman</h3>
        <p class="text-muted">Dapatkan informasi resmi dan agenda kegiatan terbaru seputar PAUD Harapan Bunda.</p>
        <hr class="mx-auto bg-warning" style="width: 80px; height: 3px;">
    </div>

    <div class="row justify-content-center">
        <div class="col-md-9">
            
            <?php 
            if (mysqli_num_rows($query_informasi) > 0) {
                while ($row = mysqli_fetch_assoc($query_informasi)) {
                    
                    // Atur warna badge berdasarkan kategori data database
                    $bg_badge = 'bg-secondary';
                    if ($row['kategori'] == 'PENTING') $bg_badge = 'bg-danger';
                    if ($row['kategori'] == 'AGENDA') $bg_badge = 'bg-info text-dark';
            ?>
                <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px; overflow: hidden;">
                    <div class="card-body p-4 bg-white">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge <?= $bg_badge; ?>"><?= $row['kategori']; ?></span>
                            <small class="text-muted">Diposting pada: <?= date('d F Y', strtotime($row['tanggal_post'])); ?></small>
                        </div>
                        <h5 class="fw-bold text-dark mb-2"><?= $row['judul']; ?></h5>
                        <p class="text-secondary small mb-0" style="line-height: 1.6; text-align: justify; white-space: pre-line;">
                            <?= $row['isi']; ?>
                        </p>
                    </div>
                </div>
            <?php 
                }
            } else {
            ?>
                <div class="text-center text-muted py-5">
                    <p class="fs-5 mb-0">📢 Belum ada pengumuman terbaru.</p>
                    <small>Papan informasi akan segera diperbarui oleh pihak sekolah.</small>
                </div>
            <?php } ?>

        </div>
    </div>
</div>

<?php include 'include/footer.php'; ?>