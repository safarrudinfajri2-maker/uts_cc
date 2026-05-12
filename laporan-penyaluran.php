*<?php
    include "koneksi.php";

    /* DATA LAPORAN */
    $data = mysqli_query($conn, "
    SELECT 
        tk.tanggal_keluar,
        m.id_mustahik AS kode_mustahik,
        m.nama AS nama_penerima,
        m.kategori AS kategori_asnaf,
        j.nama_zakat,
        tk.nominal,
        tk.petugas

    FROM transaksi_keluar tk

    JOIN mustahik m
    ON tk.id_mustahik = m.id_mustahik

    JOIN jenis_zakat j
    ON tk.id_jenis = j.id_jenis

    ORDER BY tk.tanggal_keluar ASC
");
    if (!$data) {
        die('Query Error: ' . mysqli_error($conn));
    }

    /* TOTAL PENYALURAN */
    $q_total = mysqli_query($conn, "SELECT SUM(nominal) AS total FROM transaksi_keluar");
    if (!$q_total) {
        die('Query Total Error: ' . mysqli_error($conn));
    }
    $total_penyaluran = mysqli_fetch_assoc($q_total)['total'] ?? 0;
    ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zakat | Laporan Penyaluran & Pendayagunaan</title>
    <meta name="description" content="3D Glassmorphism Dashboard Template by TemplateMo">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Space+Mono:wght@400;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="templatemo-glass-admin-style.css">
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
                            <a href="index.php" class="nav-link">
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
                                    <a href="muzakki.php" class="nav-link sub-link">
                                        Data Pemberi Zakat (Muzakki)
                                    </a>
                                </li>
                                <li>
                                    <a href="mustahik.php" class="nav-link sub-link">
                                        Data Penerima Zakat (Mustahik)
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <li class="nav-item">
                            <a href="jeniszakat.php" class="nav-link">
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
                                    <a href="transaksi-masuk.php" class="nav-link sub-link">
                                        Data Transaksi Masuk
                                    </a>
                                </li>
                                <li>
                                    <a href="transaksi-keluar.php" class="nav-link sub-link">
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
                                    <a href="laporan-muzakki.php" class="nav-link sub-link">
                                        Laporan Data Pemberi (Muzakki)
                                    </a>
                                </li>
                                <li>
                                    <a href="laporan-zakat-masuk.php" class="nav-link sub-link">
                                        Laporan Zakat Masuk
                                    </a>
                                </li>
                                <li>
                                    <a href="laporan-penyaluran.php" class="nav-link sub-link active">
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
                            <a href="login.php" class="nav-link">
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

                .table-container {
                    overflow-x: auto;
                }

                .glass-table tr:hover {
                    background: rgba(255, 255, 255, 0.05);
                    transition: 0.3s;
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
                <h1 class="page-title">Laporan Penyaluran & Pendayagunaan</h1>
                <div class="navbar-right"></div>
            </nav>

            <div class="content-wrapper">

                <div class="report-controls glass-card mb-4">
                    <div class="control-left">
                        <h3>Laporan Penyaluran & Pendayagunaan</h3>
                        <p>Laporan distribusi zakat kepada Mustahik (8 Asnaf)</p>
                    </div>
                    <div class="control-right">
                        <button class="btn-export-pdf" onclick="window.print()">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" style="margin-right: 8px;">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                <polyline points="14 2 14 8 20 8"></polyline>
                                <line x1="16" y1="13" x2="8" y2="13"></line>
                                <line x1="16" y1="17" x2="8" y2="17"></line>
                                <polyline points="10 9 9 9 8 9"></polyline>
                            </svg>
                            Export PDF / Print
                        </button>
                    </div>
                </div>

                <section class="glass-card printable-area">
                    <div class="table-container">
                        <table class="glass-table">
                            <thead>
                                <tr>
                                    <th>ID Mustahik</th>
                                    <th>Tgl Salur</th>
                                    <th>Nama Penerima</th>
                                    <th>Kategori Asnaf</th>
                                    <th>Sumber Zakat</th>
                                    <th>Nominal</th>
                                    <th>Petugas</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php if (mysqli_num_rows($data) > 0): ?>
                                    <?php while ($row = mysqli_fetch_assoc($data)): ?>
                                        <tr>
                                            <td><strong><?= htmlspecialchars($row['kode_mustahik']); ?></strong></td>
                                            <td><?= date('d M Y', strtotime($row['tanggal_keluar'])); ?></td>
                                            <td><?= htmlspecialchars($row['nama_penerima']); ?></td>
                                            <td>
                                                <span class="badge-asnaf">
                                                    <?= htmlspecialchars($row['kategori_asnaf']); ?>
                                                </span>
                                            </td>
                                            <td><?= htmlspecialchars($row['nama_zakat']); ?></td>
                                            <td class="text-out">
                                                - Rp <?= number_format($row['nominal'], 0, ',', '.'); ?>
                                            </td>
                                            <td><?= htmlspecialchars($row['petugas']); ?></td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7" style="text-align:center;">
                                            Belum ada data penyaluran
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>

                            <tfoot>
                                <tr class="table-total">
                                    <td colspan="5" style="text-align:right; padding-right:20px;">
                                        <strong>TOTAL PENYALURAN</strong>
                                    </td>
                                    <td colspan="2">
                                        <strong>Rp <?= number_format($total_penyaluran, 0, ',', '.'); ?></strong>
                                    </td>
                                </tr>
                            </tfoot>

                        </table>
                    </div>
                </section>

            </div>

            <style>
                .content-wrapper {
                    padding: 25px;
                }

                .report-controls {
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    padding: 20px 30px;
                }

                .btn-export-pdf {
                    background: #e53935;
                    color: white;
                    border: none;
                    padding: 12px 24px;
                    border-radius: 10px;
                    cursor: pointer;
                    display: flex;
                    align-items: center;
                    font-weight: 600;
                    box-shadow: 0 4px 15px rgba(229, 57, 53, 0.3);
                    transition: 0.3s;
                }

                .btn-export-pdf:hover {
                    background: #c62828;
                    transform: translateY(-2px);
                }

                .glass-card {
                    background: rgba(255, 255, 255, 0.05);
                    backdrop-filter: blur(10px);
                    border: 1px solid rgba(255, 255, 255, 0.1);
                    border-radius: 15px;
                    padding: 25px;
                }

                .glass-table {
                    width: 100%;
                    border-collapse: collapse;
                    color: #fff;
                }

                .glass-table th {
                    background: rgba(255, 255, 255, 0.1);
                    padding: 15px;
                    text-align: left;
                    font-size: 13px;
                    color: rgba(255, 255, 255, 0.8);
                }

                .glass-table td {
                    padding: 15px;
                    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
                    font-size: 14px;
                }

                .text-out {
                    color: #ff8a80;
                    font-weight: 600;
                }

                .badge-asnaf {
                    background: rgba(255, 255, 255, 0.1);
                    padding: 4px 10px;
                    border-radius: 5px;
                    font-size: 11px;
                    text-transform: uppercase;
                }

                .table-total {
                    background: rgba(229, 57, 53, 0.1);
                }

                .table-total td {
                    border-top: 2px solid #e53935;
                    color: #fff;
                    font-size: 16px;
                }

                @media print {
                    @page {
                        size: landscape;
                    }

                    body {
                        background: white !important;
                    }

                    .sidebar,
                    .navbar,
                    .btn-export-pdf,
                    .site-footer {
                        display: none !important;
                    }

                    .printable-area {
                        position: absolute;
                        left: 0;
                        top: 0;
                        width: 100%;
                        background: white !important;
                        color: black !important;
                        box-shadow: none !important;
                        border: none !important;
                    }

                    .glass-table th {
                        background: #f2f2f2 !important;
                        color: #000 !important;
                        border: 1px solid #ddd;
                    }

                    .glass-table td {
                        color: #000 !important;
                        border: 1px solid #ddd;
                    }

                    .badge-asnaf {
                        border: 1px solid #ccc;
                        color: #000 !important;
                    }

                    .text-out {
                        color: #d32f2f !important;
                    }

                    .table-total td {
                        color: #000 !important;
                        border-top: 2px solid #000 !important;
                    }
                }

                .mb-4 {
                    margin-bottom: 2rem;
                }
            </style>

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
            menu.addEventListener('click', function() {
                this.parentElement.classList.toggle('active');
            });
        });
    </script>

    <script src="templatemo-glass-admin-script.js"></script>
</body>

</html>