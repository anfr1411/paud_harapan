<?php 
session_start();
require_once 'config/koneksi.php'; 
include 'include/header.php';
include 'include/navbar.php';

// Ambil data statistik asli dari database
$q_guru = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM users"); // atau tabel guru
$res_guru = mysqli_fetch_assoc($q_guru);

$q_siswa = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM siswa");
$res_siswa = mysqli_fetch_assoc($q_siswa);
?>

<div class="hero-section px-4 px-md-5">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <span class="badge bg-white text-primary rounded-pill px-3 py-2 mb-3 fw-bold">SELAMAT DATANG DI WEBSITE</span>
                <h1 class="display-3 fw-bold mb-0">PAUD HARAPAN BUNDA</h1>
                <h3 class="fw-light mb-5">Kabupaten Karawang, Provinsi Jawa Barat</h3>

                <form action="pencarian.php" method="GET" class="d-flex w-75 shadow-lg mb-5">
                    <input type="text" name="keyword" class="form-control form-control-lg search-box" placeholder="CARI NAMA SISWA..." required autocomplete="off">
                    <button type="submit" class="btn btn-search fw-bold">CARI</button>
                </form>

                <div class="d-flex">
                    <div class="stat-box me-4">
                        <h2 class="fw-bold mb-0"><?= $res_guru['total']; ?></h2>
                        <p class="small">Jumlah Guru</p>
                    </div>
                    <div>
                        <h2 class="fw-bold mb-0"><?= $res_siswa['total']; ?></h2>
                        <p class="small">Jumlah Siswa</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-5 text-center d-none d-lg-block mt-5">
                <img src="assets/img/logo.png" alt="Logo PAUD Harapan Bunda" class="img-fluid" style="max-height: 450px;">
            </div>
        </div>
    </div>
</div>

<?php include 'include/footer.php'; ?>