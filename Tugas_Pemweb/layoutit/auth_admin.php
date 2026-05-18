<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if(!isset($_SESSION['user']) || $_SESSION['role'] != 'admin'){
    echo "<script>
        alert('Akses ditolak! Hanya admin yang boleh mengakses halaman ini');
        window.location='index.php';
    </script>";
    exit;
}
?>