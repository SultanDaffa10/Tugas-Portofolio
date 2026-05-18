<style>
/* SIDEBAR CONTAINER */
.sidebar {
    border-radius: 20px;
    background: linear-gradient(145deg, #ffffff, #f4f7ff);
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    padding: 15px;
}

/* TITLE */
.sidebar h5 {
    font-weight: 700;
    margin-bottom: 15px;
    color: #0d6efd;
}

/* LIST ITEM */
.sidebar .list-group-item {
    border: none;
    border-radius: 12px;
    margin-bottom: 8px;
    padding: 10px 12px;
    transition: all 0.3s ease;
    background: transparent;
}

/* LINK */
.sidebar a {
    text-decoration: none;
    color: #333;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 8px;
}

/* HOVER EFFECT */
.sidebar .list-group-item:hover {
    background: #e8f0ff;
    transform: translateX(6px);
    box-shadow: 0 5px 15px rgba(13,110,253,0.15);
}

/* ACTIVE MENU */
.sidebar .active {
    background: linear-gradient(135deg, #0d6efd, #4facfe);
    color: white !important;
}

.sidebar .active a {
    color: white !important;
}
</style>

<div class="card-custom sidebar">

    <h5><i class="bi bi-grid-fill"></i> Menu</h5>

    <ul class="list-group">

        <li class="list-group-item active">
            <a href="?hal=home"><i class="bi bi-house"></i> Home</a>
        </li>

        <li class="list-group-item">
            <a href="?hal=about"><i class="bi bi-info-circle"></i> About</a>
        </li>

        <li class="list-group-item">
            <a href="?hal=contact"><i class="bi bi-telephone"></i> Contact</a>
        </li>

        <li class="list-group-item">
            <a href="?hal=level"><i class="bi bi-layers"></i> Level</a>
        </li>

        <li class="list-group-item">
            <a href="?hal=studies"><i class="bi bi-journal-bookmark"></i> Studies</a>
        </li>

    </ul>

</div>