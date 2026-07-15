<?php 
session_start();

// Bersihkan semua variabel session
$_SESSION = [];
session_unset();
session_destroy();

// Kembali ke halaman landing page depan
header("Location: ../index.php");
exit;
?>