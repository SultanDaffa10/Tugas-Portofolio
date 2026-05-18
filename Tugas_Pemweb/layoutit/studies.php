<?php
include_once 'koneksi.php';
?>

<!-- Bootstrap Icons -->
<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<h4>Data Studies</h4>

<a href="?hal=studies_tambah" class="btn btn-primary mb-3">
    + Tambah
</a>

<table class="table table-bordered table-hover align-middle">

    <tr>
        <th>Nama Sekolah</th>
        <th>Level</th>
        <th>Foto</th>
        <th>Tahun</th>
        <th>Aksi</th>
    </tr>

<?php
$query = mysqli_query($conn, "
SELECT studies.*, level.nama AS level_nama
FROM studies
JOIN level ON studies.idlevel = level.id
");

while($row = mysqli_fetch_assoc($query)){
?>

    <tr>

        <td><?= $row['nama'] ?></td>

        <td><?= $row['level_nama'] ?></td>

        <!-- FOTO -->
        <td>
            <?php if(!empty($row['foto_sekolah'])): ?>
                <img src="img/<?= $row['foto_sekolah'] ?>"
                     width="80"
                     class="img-thumbnail">
            <?php else: ?>
                Tidak ada foto
            <?php endif; ?>
        </td>

        <td><?= $row['tahun_lulus'] ?></td>

        <td>

            <!-- DETAIL -->
            <a href="?hal=studies_detail&id=<?= $row['id'] ?>"
               class="btn btn-info btn-sm">
                <i class="bi bi-eye"></i>
            </a>

            <!-- EDIT -->
            <a href="?hal=studies_edit&id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">
                <i class="bi bi-pencil"></i>
            </a>


            <!-- HAPUS -->
            <a href="?hal=studies_hapus&id=<?= $row['id'] ?>"
               class="btn btn-danger btn-sm"
               onclick="return confirm('Yakin hapus?')">
                <i class="bi bi-trash"></i>
            </a>

        </td>

    </tr>

<?php } ?>

</table>