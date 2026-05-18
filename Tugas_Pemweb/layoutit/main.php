<?php
$page = $_GET['page'] ?? 'home';

if ($page == 'home') {
    include 'pages/home.php';
} elseif ($page == 'about') {
    include 'pages/about.php';
} elseif ($page == 'contact') {
    include 'pages/contact.php';
} elseif ($page == 'level') {
    include 'level/index.php';
} elseif ($page == 'studies') {
    include 'studies/index.php';
}
?>