<?php
include_once 'koneksi.php';

$id = $_GET['id'];

$data = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT studies.*, level.nama AS level_nama
FROM studies
JOIN level ON studies.idlevel = level.id
WHERE studies.id='$id'"
));
?>

<h3 class="mb-4">Detail Studies</h3>

<div class="card-custom p-4">

<div class="row mb-3">
<div class="col-md-3 fw-bold">Nama Sekolah</div>
<div class="col-md-9"><?= $data['nama'] ?></div>
</div>

<hr>

<div class="row mb-3">
<div class="col-md-3 fw-bold">Level</div>
<div class="col-md-9"><?= $data['level_nama'] ?></div>
</div>

<hr>

<div class="row mb-3">
<div class="col-md-3 fw-bold">Keterangan</div>
<div class="col-md-9"><?= $data['keterangan'] ?></div>
</div>

<hr>

<div class="row mb-3">
<div class="col-md-3 fw-bold">Foto</div>
<div class="col-md-9">

<?php if(!empty($data['foto_sekolah'])): ?>
    <img src="img/<?= $data['foto_sekolah'] ?>" width="150" class="rounded shadow">
<?php else: ?>
    <span class="text-muted">Tidak ada foto</span>
<?php endif; ?>

</div>
</div>

<a href="?hal=studies" class="btn btn-secondary mt-3">Kembali</a>

</div>