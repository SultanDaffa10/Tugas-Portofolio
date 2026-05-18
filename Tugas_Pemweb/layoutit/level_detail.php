<?php
include_once 'koneksi.php';

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM level WHERE id='$id'"));
?>

<h3>Detail Level</h3>

<div class="card-custom p-4">

<div class="row mb-3">
<div class="col-md-3 fw-bold">ID</div>
<div class="col-md-9"><?= $data['id'] ?></div>
</div>

<hr>

<div class="row mb-3">
<div class="col-md-3 fw-bold">Nama Level</div>
<div class="col-md-9"><?= $data['nama'] ?></div>
</div>

<a href="?hal=level" class="btn btn-secondary mt-3">Kembali</a>

</div>