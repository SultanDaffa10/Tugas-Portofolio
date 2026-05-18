<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<nav class="navbar navbar-expand-lg navbar-dark px-4 py-2 mb-3">

<a class="navbar-brand fw-bold" href="index.php">My Web</a>

<ul class="navbar-nav ms-auto">

<li class="nav-item">
<a class="nav-link" href="?hal=home">Home</a>
</li>

<li class="nav-item">
<a class="nav-link" href="?hal=about">About</a>
</li>

<li class="nav-item">
<a class="nav-link" href="?hal=contact">Contact</a>
</li>

<li class="nav-item dropdown">
<a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
My Studies
</a>

<ul class="dropdown-menu">
<li><a class="dropdown-item" href="?hal=level">Level</a></li>
<li><a class="dropdown-item" href="?hal=studies">Studies</a></li>
</ul>

</li>

<?php if(isset($_SESSION['user'])): ?>

<li class="nav-item dropdown">
<a class="nav-link dropdown-toggle text-warning fw-bold" href="#" data-bs-toggle="dropdown">
<?= htmlspecialchars($_SESSION['user']); ?>
</a>

<ul class="dropdown-menu dropdown-menu-end">

<li><a class="dropdown-item" href="?hal=cv">CV</a></li>

<li><hr></li>

<li><a class="dropdown-item text-danger" href="?hal=logout">Logout</a></li>

</ul>
</li>

<?php else: ?>

<li class="nav-item">
<a class="nav-link" href="?hal=form_login">Login</a>
</li>

<?php endif; ?>

</ul>
</nav>