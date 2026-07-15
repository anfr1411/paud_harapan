<?php
session_start();

// Jika sudah login, alihkan sesuai role-nya
if (isset($_SESSION['login'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: ../admin/dashboard.php");
    } else {
        header("Location: ../siswa/dashboard.php");
    }
    exit;
}

require_once '../config/koneksi.php';
$error = '';

if (isset($_POST['submit_login'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password'];

    // 1. CEK APAKAH LOGIN SEBAGAI ADMIN
    $q_admin = mysqli_query($koneksi, "SELECT * FROM users WHERE username = '$username'");
    if (mysqli_num_rows($q_admin) === 1) {
        $row_admin = mysqli_fetch_assoc($q_admin);
        if ($password === $row_admin['password']) {
            $_SESSION['login'] = true;
            $_SESSION['role'] = 'admin';
            $_SESSION['username'] = $row_admin['username'];
            $_SESSION['nama_lengkap'] = $row_admin['nama_lengkap'];
            header("Location: ../admin/dashboard.php");
            exit;
        }
    }

    // 2. CEK APAKAH LOGIN SEBAGAI SISWA / ORANG TUA (Menggunakan NIS)
    $q_siswa = mysqli_query($koneksi, "SELECT * FROM siswa WHERE nis = '$username'");
    if (mysqli_num_rows($q_siswa) === 1) {
        $row_siswa = mysqli_fetch_assoc($q_siswa);
        if ($password === $row_siswa['password']) {
            $_SESSION['login'] = true;
            $_SESSION['role'] = 'siswa';
            $_SESSION['nis'] = $row_siswa['nis'];
            $_SESSION['nama_lengkap'] = $row_siswa['nama_lengkap'];
            
            // Alihkan kembali ke halaman utama (Landing Page)
            header("Location: ../index.php");
            exit;
        }
    }

    $error = "Username/NIS atau Password salah!";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login SISTEM INFORMASI - PAUD Harapan Bunda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(180deg, #007bff 0%, #ffc107 100%);
            min-height: 100vh;
            display: flex; align-items: center; justify-content: center;
        }
        .login-card {
            border: none; border-radius: 15px; background: #ffffff; padding: 30px; width: 100%; max-width: 400px;
            box-shadow: 0px 10px 30px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>

<div class="login-card text-center">
    <img src="../assets/img/logo.png" alt="Logo PAUD" width="80" class="mb-3">
    <h4 class="fw-bold text-dark mb-1">SISTEM INFORMASI</h4>
    <p class="text-muted small mb-4">Masuk menggunakan NIS Siswa</p>

    <?php if ($error) : ?>
        <div class="alert alert-danger py-2 small"><?= $error; ?></div>
    <?php endif; ?>

    <form action="" method="POST">
        <div class="mb-3 text-start">
            <label class="form-label small fw-bold">Username / NIS</label>
            <input type="text" name="username" class="form-control" placeholder="Masukkan Username atau NIS" required autocomplete="off">
        </div>
        <div class="mb-4 text-start">
            <label class="form-label small fw-bold">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
        </div>
        <button type="submit" name="submit_login" class="btn btn-primary w-100 py-2 fw-bold" style="border-radius:20px;">MASUK</button>
    </form>
    
    <div class="mt-4">
        <a href="../index.php" class="text-decoration-none small text-secondary">← Kembali ke Beranda</a>
    </div>
</div>

</body>
</html>