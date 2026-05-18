<?php
include_once 'koneksi.php';
session_start();

/* 🔐 PROTEKSI ADMIN SAJA */
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    echo "<script>
        alert('Akses ditolak! Hanya admin yang boleh menghapus data.');
        window.location='index.php?hal=studies';
    </script>";
    exit;
}

$id = $_GET['id'];

/* HAPUS DATA */
mysqli_query($conn, "DELETE FROM studies WHERE id='$id'");

header("Location: index.php?hal=studies");
exit;
?>