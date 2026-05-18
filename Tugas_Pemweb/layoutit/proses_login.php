<?php
session_start();
include_once 'koneksi.php';

$username = $_POST['username'];
$password = md5($_POST['password']);

$query = mysqli_query($conn, "SELECT * FROM user WHERE username='$username' AND password='$password'");
$user = mysqli_fetch_assoc($query);

if($user){
    $_SESSION['user'] = $user['username'];
    $_SESSION['role'] = $user['role'];
    header("Location:index.php");
} else {
    echo "<script>alert('Login gagal');window.location='index.php?hal=form_login';</script>";
}
?>