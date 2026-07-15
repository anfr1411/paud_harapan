<nav class="navbar navbar-expand-lg navbar-light bg-white py-3 shadow-sm fixed-top">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <img src="assets/img/logo.png" alt="Logo PAUD Harapan Bunda" width="55" height="55" class="me-3">
            PAUD HARAPAN BUNDA
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav align-items-center">
    <li class="nav-item"><a class="nav-link mx-2" href="index.php">HOME</a></li>
    <li class="nav-item"><a class="nav-link mx-2" href="profil.php">PROFIL</a></li>
    <li class="nav-item"><a class="nav-link mx-2" href="informasi.php">INFORMASI</a></li>

    <?php if (isset($_SESSION['login'])) : ?>
        <a class="nav-link" href="siswa.php">SISWA</a>
        <a class="nav-link" href="publikasi.php">PUBLIKASI</a>
    <?php endif; ?>
    <?php if (!isset($_SESSION['login'])) : ?>
        <li class="nav-item ms-lg-3">
            <a class="btn btn-login nav-link text-white" href="auth/login.php">LOGIN</a>
        </li>
    <?php else : ?>
        <li class="nav-item ms-lg-3 d-flex align-items-center">
            <span class="badge bg-light text-dark border me-2 py-2">  <?= $_SESSION['nama_lengkap']; ?></span>
            <a class="btn btn-danger nav-link text-white" href="auth/logout.php" style="border-radius: 20px; padding: 5px 20px;" onclick="return confirm('Ingin keluar dari akun?')">LOGOUT</a>
        </li>
    <?php endif; ?>
</ul>
        </div>
    </div>
</nav>