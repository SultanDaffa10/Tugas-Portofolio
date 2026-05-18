<?php
include_once 'koneksi.php';

$id = $_GET['id'];

mysqli_query($conn,"DELETE FROM level WHERE id='$id'");

header("Location: index.php?hal=level");
exit;
?>