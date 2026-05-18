<?php
include_once 'koneksi.php';
?>

<h4>Data Level</h4>

<a href="?hal=level_tambah" class="btn btn-primary mb-3">+ Tambah</a>

<table class="table table-bordered table-hover">

<tr>
<th>Nama Level</th>
<th>Aksi</th>
</tr>

<?php
$query = mysqli_query($conn, "SELECT * FROM level");

while($row = mysqli_fetch_assoc($query)){
?>

<tr>
<td><?= $row['nama'] ?></td>

<td>

<!-- DETAIL -->
<a href="?hal=level_detail&id=<?= $row['id'] ?>" class="btn btn-info btn-sm">
<i class="bi bi-eye"></i>
</a>

<!-- EDIT -->
<a href="?hal=level_edit&id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">
<i class="bi bi-pencil"></i>
</a>

<!-- HAPUS -->
<a href="?hal=level_hapus&id=<?= $row['id'] ?>" class="btn btn-danger btn-sm"
onclick="return confirm('Yakin hapus?')">
<i class="bi bi-trash"></i>
</a>

</td>

</tr>

<?php } ?>

</table>