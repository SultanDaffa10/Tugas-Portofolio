<?php
include_once 'koneksi.php';

$id = $_GET['id'];

$data = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT * FROM studies WHERE id='$id'"
));

if(isset($_POST['update'])){

    $nama = $_POST['nama'];

    if($_FILES['foto']['name'] != ""){
        $foto = $_FILES['foto']['name'];
        $tmp = $_FILES['foto']['tmp_name'];
        move_uploaded_file($tmp,"img/".$foto);

        mysqli_query($conn,"
        UPDATE studies 
        SET nama='$nama', foto='$foto'
        WHERE id='$id'
        ");
    } else {
        mysqli_query($conn,"
        UPDATE studies 
        SET nama='$nama'
        WHERE id='$id'
        ");
    }

    header("Location: index.php?hal=studies");
    exit;
}
?>

<h3>Edit Studies</h3>

<form method="POST" enctype="multipart/form-data">

<input type="text" name="nama" value="<?= $data['nama'] ?>" class="form-control mb-2">

<input type="file" name="foto" class="form-control mb-2">

<button name="update" class="btn btn-primary">Update</button>

</form>