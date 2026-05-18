<?php
include_once 'koneksi.php';

if($_POST){

    $nama = $_POST['nama'];
    $idlevel = $_POST['idlevel'];
    $ket = $_POST['keterangan'];
    $tahun = $_POST['tahun'];

    $foto = $_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];

    if($foto != ''){
        move_uploaded_file($tmp, "img/".$foto);
    } else {
        $foto = NULL;
    }

    mysqli_query($conn, "
        INSERT INTO studies (nama, idlevel, keterangan, tahun_lulus, foto_sekolah)
        VALUES ('$nama','$idlevel','$ket','$tahun','$foto')
    ");

    header("Location: index.php?hal=studies");
    exit;
}
?>

<h4>Tambah Studies</h4>

<form method="POST" enctype="multipart/form-data">

<input type="text" name="nama" class="form-control mb-2" placeholder="Nama Sekolah" required>

<select name="idlevel" class="form-control mb-2" required>
<option value="">Pilih Level</option>
<?php
$lvl = mysqli_query($conn, "SELECT * FROM level");
while($l = mysqli_fetch_assoc($lvl)){
    echo "<option value='{$l['id']}'>{$l['nama']}</option>";
}
?>
</select>

<textarea name="keterangan" class="form-control mb-2"></textarea>

<input type="number" name="tahun" class="form-control mb-2">

<input type="file" name="foto" class="form-control mb-2">

<button class="btn btn-success">Simpan</button>

</form>