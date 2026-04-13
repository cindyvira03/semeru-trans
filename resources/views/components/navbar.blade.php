<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm fixed-top">
    <div class="container-fluid px-4">

        <!-- BRAND -->
        <a class="navbar-brand d-flex align-items-center fw-semibold fs-4" href="#">
            <img src="{{ asset('logo-semeru.jpeg') }}" alt="Logo" height="60" width="60" class="me-3">
            Semeru Trans
        </a>

        <!-- TOGGLER -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- MENU -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto mobile-menu">
                <li class="nav-item">
                    <a class="nav-link active" href="#">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#">Sewa Mobil</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#">Paket Wisata</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#">Destinasi</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#">About</a>
                </li>

                <li class="nav-item">
                    <a class="btn btn-warning ms-3" href="#">Contact</a>
                </li>
            </ul>
        </div>

    </div>
</nav>

<!-- ================= STYLE ================= -->
<style>
/* ================= MOBILE STYLE ================= */
@media (max-width: 991.98px) {

    /* CENTER MENU */
    .mobile-menu {
        text-align: center;
        margin-top: 15px;
    }

    /* GARIS PEMBATAS */
    .mobile-menu .nav-item {
        border-bottom: 1px solid rgba(255,255,255,0.15);
    }

    /* NAV LINK */
    .mobile-menu .nav-link {
        padding: 14px 0;
        font-size: 18px;
    }

    /* HOVER EFFECT */
    .mobile-menu .nav-link:hover {
        background: rgba(255,255,255,0.05);
    }

    /* BUTTON CONTACT */
    .mobile-menu .btn {
        margin-top: 15px;
        width: 100%;
    }

    /* HAPUS MARGIN KIRI */
    .mobile-menu .ms-3 {
        margin-left: 0 !important;
    }

    /* HAPUS GARIS TERAKHIR */
    .mobile-menu .nav-item:last-child {
        border-bottom: none;
    }
}
</style>