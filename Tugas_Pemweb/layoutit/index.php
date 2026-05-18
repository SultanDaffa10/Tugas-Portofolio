<?php
ob_start(); // WAJIB: biar tidak kena header error
session_start();
include_once 'koneksi.php';
?>

<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Personal Web</title>

<link rel="stylesheet" href="css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
body {
    background: linear-gradient(135deg, #eef2f7, #ffffff);
    font-family: 'Segoe UI', sans-serif;
}

.card-custom {
    border-radius: 20px;
    background: white;
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    transition: 0.3s;
}
.card-custom:hover {
    transform: translateY(-5px);
}

.sidebar {
    border-radius: 20px;
}

.dropdown-menu {
    border-radius: 10px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

.carousel-img {
    height: 250px;
    object-fit: cover;
}
@media (max-width:768px){
    .carousel-img {
        height: 180px;
    }
}

.carousel {
    border-radius: 20px;
    overflow: hidden;
}

.accordion-button {
    border-radius: 12px !important;
}
.accordion-item {
    border: none;
    overflow: hidden;
}
.accordion-button:not(.collapsed) {
    background: linear-gradient(135deg, #007bff, #4facfe);
    color: white;
}
.accordion-button:focus {
    box-shadow: none;
}

.fade-in {
    animation: fade 0.6s ease-in-out;
}
@keyframes fade {
    from {opacity:0; transform: translateY(10px);}
    to {opacity:1; transform: translateY(0);}
}

.navbar {
    border-radius: 15px;
    backdrop-filter: blur(10px);
    background: linear-gradient(135deg, #007bff, #4facfe) !important;
}

.navbar .nav-link {
    color: white !important;
    font-weight: 500;
}

.navbar .nav-link:hover {
    color: #ffd43b !important;
}

.navbar-brand {
    color: white !important;
}
</style>

</head>

<body>

<div class="container mt-3 fade-in">

    <!-- HEADER -->
    <?php include 'header.php'; ?>

    <!-- NAVBAR -->
    <?php include 'menu.php'; ?>

    <!-- CONTENT -->
    <div class="row mt-3">

        <!-- SIDEBAR -->
        <div class="col-md-3 order-md-1 order-2">
            <?php include 'sidebar.php'; ?>
        </div>

        <!-- MAIN -->
        <div class="col-md-9 order-md-2 order-1">
            <div class="card-custom p-4">

                <?php
                $page = $_GET['hal'] ?? 'home';

                //  ROUTING LENGKAP
                $allowed = [

                    // GENERAL
                    'home','about','contact','form_login',

                    // CV
                    'cv','cv_tambah','cv_edit','cv_hapus','cv_detail',

                    // LEVEL
                    'level','level_tambah','level_edit','level_hapus','level_detail',

                    // STUDIES
                    'studies','studies_tambah','studies_edit','studies_hapus','studies_detail',

                    // AUTH
                    'logout'
                ];

                //  VALIDASI FILE + ROUTING
                if (in_array($page, $allowed) && file_exists($page . '.php')) {

                    //  KHUSUS LOGOUT (HARUS DI ATAS OUTPUT)
                    if ($page === 'logout') {
                        include 'logout.php';
                        exit;
                    }

                    include $page . '.php';

                } else {
                    include 'home.php';
                }
                ?>

            </div>
        </div>

    </div>

    <!-- FOOTER -->
    <?php include 'footer.php'; ?>

</div>

<script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>