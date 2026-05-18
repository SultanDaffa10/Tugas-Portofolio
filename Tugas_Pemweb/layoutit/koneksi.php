<?php
$conn = mysqli_connect("localhost", "root", "", "cv");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>