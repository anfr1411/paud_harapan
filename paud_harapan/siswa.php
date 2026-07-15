<?php
session_start();

// Proteksi Halaman: Hanya orang tua/siswa yang sudah login yang bisa melihat halaman ini
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'siswa') {
    header("Location: index.php");
    exit;
}

require_once 'config/koneksi.php';
include 'include/header.php';
include 'include/navbar.php';

// Mengambil NIS siswa yang sedang login
$nis_login = $_SESSION['nis'];

// 1. Mengambil data spesifik siswa tersebut dari database
$query_siswa = mysqli_query($koneksi, "SELECT * FROM siswa WHERE nis = '$nis_login'");
$data_siswa = mysqli_fetch_assoc($query_siswa);

// 2. Mengambil riwayat pembayaran SPP spesifik untuk siswa ini saja
$query_spp = mysqli_query($koneksi, "SELECT * FROM pembayaran WHERE nis = '$nis_login' ORDER BY tanggal_bayar DESC");
?>

<div class="container" style="margin-top: 120px; margin-bottom: 50px; min-height: 70vh;">
    <div class="row justify-content-center g-4">
        
        <div class="col-md-5">
            <div class="card shadow border-0 h-100" style="border-radius: 20px; overflow: hidden;">
                <div class="card-header bg-success text-white text-center py-3">
                    <h5 class="mb-0 fw-bold">Identification Card</h5>
                </div>
                <div class="card-body p-4 text-center bg-white">
                    <img src="assets/img/logo.png" alt="Logo PAUD" width="80" class="mb-3">
                    <h6 class="fw-bold text-secondary mb-3">BIODATA SISWA PAUD</h6>
                    
                    <div class="table-responsive text-start">
                        <table class="table table-borderless table-sm">
                            <tr>
                                <td class="text-muted small fw-bold" style="width: 120px;">NIS</td>
                                <td>:</td>
                                <td><span class="badge bg-primary"><?= $data_siswa['nis']; ?></span></td>
                            </tr>
                            <tr>
                                <td class="text-muted small fw-bold">Nama Lengkap</td>
                                <td>:</td>
                                <td class="fw-bold text-dark"><?= $data_siswa['nama_lengkap']; ?></td>
                            </tr>
                            <tr>
                                <td class="text-muted small fw-bold">Jenis Kelamin</td>
                                <td>:</td>
                                <td><?= $data_siswa['jenis_kelamin']; ?></td>
                            </tr>
                            <tr>
                                <td class="text-muted small fw-bold">Orang Tua/Wali</td>
                                <td>:</td>
                                <td><?= $data_siswa['nama_ortu']; ?></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-7">
            <div class="card shadow border-0 h-100" style="border-radius: 20px; overflow: hidden;">
                <div class="card-header bg-primary text-white py-3">
                    <h5 class="mb-0 fw-bold">📋 Riwayat Pembayaran SPP</h5>
                </div>
                <div class="card-body p-4 bg-white">
                    <p class="text-muted small">Berikut adalah catatan pembayaran SPP bulanan anak Bapak/Ibu yang telah dikonfirmasi oleh Bendahara Sekolah:</p>
                    
                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle small">
                            <thead class="table-light">
                                <tr>
                                    <th class="text-center" style="width: 50px;">No</th>
                                    <th>Bulan</th>
                                    <th>Tanggal Bayar</th>
                                    <th>Jumlah</th>
                                    <th class="text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $no = 1;
                                if (mysqli_num_rows($query_spp) > 0) {
                                    while ($spp = mysqli_fetch_assoc($query_spp)) {
                                ?>
                                    <tr>
                                        <td class="text-center"><?= $no++; ?></td>
                                        <td class="fw-bold text-primary"><?= $spp['bulan']; ?></td>
                                        <td><?= date('d-m-Y', strtotime($spp['tanggal_bayar'])); ?></td>
                                        <td class="fw-bold text-success">Rp <?= number_format($spp['jumlah'], 0, ',', '.'); ?></td>
                                        <td class="text-center">
                                            <span class="badge bg-success py-1 px-2">Lunas</span>
                                        </td>
                                    </tr>
                                <?php 
                                    } 
                                } else {
                                ?>
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">Belum ada catatan pembayaran SPP yang diinput oleh admin.</td>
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

<?php include 'include/footer.php'; ?>