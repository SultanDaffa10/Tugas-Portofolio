<?php
include_once 'koneksi.php';

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM level WHERE id='$id'"));

if(isset($_POST['update'])){
    $nama = $_POST['nama'];

    mysqli_query($conn,"UPDATE level SET nama='$nama' WHERE id='$id'");

    header("Location: index.php?hal=level");
    exit;
}
?>

<h3>Edit Level</h3>

<form method="POST">

<input type="text" name="nama" value="<?= $data['nama'] ?>" class="form-control mb-2">

<button name="update" class="btn btn-primary">Update</button>

</form>