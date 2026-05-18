<?php
include_once 'koneksi.php';

if($_POST){
    $nama = $_POST['nama'];

    mysqli_query($conn,"INSERT INTO level (nama) VALUES ('$nama')");

    header("Location: index.php?hal=level");
    exit;
}
?>

<h4>Tambah Level</h4>

<form method="POST">

<input type="text" name="nama" class="form-control mb-2" required>

<button class="btn btn-success">Simpan</button>

</form>