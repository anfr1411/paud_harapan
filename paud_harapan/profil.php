<?php
session_start();
require_once 'config/koneksi.php';
include 'include/header.php';
include 'include/navbar.php';
?>

<div class="container" style="margin-top: 120px; margin-bottom: 60px;">
    <div class="text-center mb-5">
        <img src="assets/img/logo.png" alt="Logo PAUD" width="100" class="mb-3">
        <h2 class="fw-bold text-dark">Profil PAUD Harapan Bunda</h2>
        <p class="text-muted mx-auto" style="max-width: 600px;">Membentuk generasi yang cerdas, ceria, berakhlak mulia, dan siap menyongsong masa depan sejak usia dini.</p>
        <hr class="mx-auto bg-primary" style="width: 80px; height: 3px;">
    </div>

    <div class="row g-4 align-items-center mb-5">
        <div class="col-md-6">
            <h4 class="fw-bold text-primary mb-3">Sejarah Singkat</h4>
            <p class="text-secondary" style="text-align: justify; line-height: 1.8;">
                PAUD Harapan Bunda adalah lembaga pendidikan anak usia dini yang didirikan pada 1 April 2006 oleh Ibu Mila Tresnayanthi, S.Pd. dan berada di bawah naungan Yayasan Harapan Bunda. Berlokasi di Rengasdengklok Selatan, Kabupaten Karawang, PAUD Harapan Bunda berkomitmen memberikan pendidikan yang berkualitas serta menciptakan lingkungan belajar yang aman, nyaman, dan menyenangkan bagi anak usia dini.
            </p>
        </div>
        <div class="col-md-6 text-center">
            <div class="p-4 bg-light rounded-4 shadow-sm">
                <h5 class="fw-bold text-warning mb-3">☀️ Lingkungan Belajar</h5>
                <p class="small text-muted mb-0">Kami menyediakan fasilitas ruang kelas yang penuh warna, ramah anak, serta dilengkapi dengan area bermain *indoor* dan *outdoor* yang aman untuk mendukung stimulasi motorik anak.</p>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100 p-4 bg-success text-white" style="border-radius: 15px;">
                <h4 class="fw-bold mb-3">✨ Visi Kami</h4>
                <p class="fs-5 italic" style="line-height: 1.6;">
                    “Membentuk anak yang sehat, cerdas, cinta lingkungan dan tanah air serta berkebhinekaan global dalam membentuk karakteristik profil pelajar pancasila”.
                </p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100 p-4 bg-white" style="border-radius: 15px;">
                <h4 class="fw-bold text-primary mb-3">🎯 Misi Kami</h4>
                <ul class="text-secondary ps-3" style="line-height: 1.8;">
                    <li>Menumbuhkan anak yang beriman, bertakwa kepada Tuhan yang Maha Esa dan berakhlakul karimah.</li>
                    <li>Mengembangkan proses bermain belajar yang bermakna dan menyenangkan dengan melibatkan lingkungan pasar sebagai awal pembentukan jati diri anak (Learning From Market - Belajar Dari Pasar).</li>
                    <li>Menciptakan budaya sekolah yang memiliki karakter sopan, santun, dan berjiwa sosial.</li>
                    <li>Menciptakan pengalaman bermakna guna mempersiapkan anak untuk menghadapi jenjang selanjutnya</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php include 'include/footer.php'; ?>