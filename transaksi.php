<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zakat | Dashboard</title>
    <meta name="description" content="3D Glassmorphism Dashboard Template by TemplateMo">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Space+Mono:wght@400;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="templatemo-glass-admin-style.css">
    <!--

TemplateMo 607 Glass Admin

https://templatemo.com/tm-607-glass-admin

-->
</head>

<body>
    <!-- Animated Background -->
    <div class="background"></div>
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>

    <div class="dashboard">
        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <div class="logo">Z</div>
                <span class="logo-text">Zakat</span>
            </div>

            <ul class="nav-menu">
                <li class="nav-section">
                    <span class="nav-section-title">Main Menu</span>
                    <ul>
                        <li class="nav-item">
                            <a href="index.html" class="nav-link active">
                                Dashboard
                            </a>
                        </li>
                        <li class="nav-item has-submenu">
                            <a href="javascript:void(0)" class="nav-link toggle-submenu">
                                Master Data
                                <span class="submenu-arrow">▾</span>
                            </a>
                            <ul class="submenu">
                                <li>
                                    <a href="muzakki.html" class="nav-link sub-link">
                                        Data Pemberi Zakat (Muzakki)
                                    </a>
                                </li>
                                <li>
                                    <a href="mustahik.html" class="nav-link sub-link">
                                        Data Penerima Zakat (Mustahik)
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <li class="nav-item">
                            <a href="jeniszakat.html" class="nav-link">
                                Jenis Zakat
                            </a>
                        </li>
                        <li class="nav-item has-submenu">
    <a href="javascript:void(0)" class="nav-link toggle-submenu">
        Transaksi
        <span class="submenu-arrow">▾</span>
    </a>
    <ul class="submenu">
        <li>
            <a href="transaksi-masuk.html" class="nav-link sub-link">
                Data Transaksi Masuk
            </a>
        </li>
        <li>
            <a href="transaksi-keluar.html" class="nav-link sub-link">
                Data Penyaluran Zakat (Keluar)
            </a>
        </li>
    </ul>
</li>

                        <li class="nav-item has-submenu">
    <a href="javascript:void(0)" class="nav-link toggle-submenu">
        Laporan
        <span class="submenu-arrow">▾</span>
    </a>
    <ul class="submenu">
        <li>
            <a href="laporan-muzakki.html" class="nav-link sub-link">
                Laporan Data Pemberi (Muzakki)
            </a>
        </li>
        <li>
            <a href="laporan-zakat-masuk.html" class="nav-link sub-link">
                Laporan Zakat Masuk
            </a>
        </li>
        <li>
            <a href="laporan-penyaluran.html" class="nav-link sub-link">
                Laporan Penyaluran Zakat
            </a>
        </li>
    </ul>
</li>

                    </ul>
                </li>

                <li class="nav-section">
                    <ul>
                        <li class="nav-item">
                            <a href="login.html" class="nav-link">
                                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2">
                                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                                    <polyline points="16 17 21 12 16 7" />
                                    <line x1="21" y1="12" x2="9" y2="12" />
                                </svg>
                                Logout
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>

<style>
/* SUBMENU */
.has-submenu .submenu {
    list-style: none;
    padding-left: 15px;
    margin: 0;
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.35s ease;
}

/* SUBMENU LINK */
.sub-link {
    font-size: 14px;
    opacity: 0.85;
}

/* ARROW */
.submenu-arrow {
    margin-left: auto;
    transition: transform 0.3s ease;
}

/* ACTIVE */
.has-submenu.active .submenu {
    max-height: 200px;
}

.has-submenu.active .submenu-arrow {
    transform: rotate(180deg);
}
</style>

        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Top Navbar -->
            <nav class="navbar">
                <h1 class="page-title">Dashboard Overview</h1>
                <div class="navbar-right">

                </div>
            </nav>


        </main>
    </div>

    <!-- Mobile Menu Toggle -->
    <button class="mobile-menu-toggle">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <line x1="3" y1="12" x2="21" y2="12" />
            <line x1="3" y1="6" x2="21" y2="6" />
            <line x1="3" y1="18" x2="21" y2="18" />
        </svg>
    </button>

    <!-- Footer -->
    <footer class="site-footer">
        <p>Copyright © 2026 Zakat.</p>
    </footer>
<script>
document.querySelectorAll('.toggle-submenu').forEach(menu => {
    menu.addEventListener('click', function () {
        this.parentElement.classList.toggle('active');
    });
});
</script>

    <script src="templatemo-glass-admin-script.js"></script>
    <!-- TemplateMo 607 Glass Admin -->
</body>

</html>