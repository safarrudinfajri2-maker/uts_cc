<?php
include 'koneksi.php';

// Menghitung total muzakki untuk ditampilkan di header
$query_count = mysqli_query($conn, "SELECT COUNT(*) as total FROM muzakki");
$data_count = mysqli_fetch_assoc($query_count);
$total_muzakki = $data_count['total'];

// Mengambil semua data muzakki dari tabel database kamu
$result = mysqli_query($conn, "
    SELECT * FROM muzakki 
    ORDER BY id_muzakki ASC
");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Master Data Muzakki</title>
    <meta name="description" content="3D Glassmorphism Dashboard Template by TemplateMo">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="templatemo-glass-admin-style.css">
</head>

<body>
    <div class="background"></div>
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>

    <div class="dashboard">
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
                            <a href="index.php" class="nav-link">Dashboard</a>
                        </li>
                        <li class="nav-item has-submenu">
                            <a href="javascript:void(0)" class="nav-link toggle-submenu">
                                Master Data
                                <span class="submenu-arrow">▾</span>
                            </a>
                            <ul class="submenu">
                                <li>
                                    <a href="muzakki.php" class="nav-link sub-link">Data Pemberi Zakat (Muzakki)</a>
                                </li>
                                <li>
                                    <a href="mustahik.php" class="nav-link sub-link">Data Penerima Zakat (Mustahik)</a>
                                </li>
                            </ul>
                        </li>

                        <li class="nav-item">
                            <a href="jeniszakat.php" class="nav-link">Jenis Zakat</a>
                        </li>
                        <li class="nav-item has-submenu">
                            <a href="javascript:void(0)" class="nav-link toggle-submenu">
                                Transaksi
                                <span class="submenu-arrow">▾</span>
                            </a>
                            <ul class="submenu">
                                <li>
                                    <a href="transaksi-masuk.php" class="nav-link sub-link">Data Transaksi Masuk</a>
                                </li>
                                <li>
                                    <a href="transaksi-keluar.php" class="nav-link sub-link">Data Penyaluran Zakat (Keluar)</a>
                                </li>
                            </ul>
                        </li>

                        <li class="nav-item has-submenu active">
                            <a href="javascript:void(0)" class="nav-link toggle-submenu">
                                Laporan
                                <span class="submenu-arrow">▾</span>
                            </a>
                            <ul class="submenu">
                                <li>
                                    <a href="laporan-muzakki.php" class="nav-link sub-link active">Laporan Data Pemberi (Muzakki)</a>
                                </li>
                                <li>
                                    <a href="laporan-zakat-masuk.php" class="nav-link sub-link">Laporan Zakat Masuk</a>
                                </li>
                                <li>
                                    <a href="laporan-penyaluran.php" class="nav-link sub-link">Laporan Penyaluran Zakat</a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </li>

                <li class="nav-section">
                    <ul>
                        <li class="nav-item">
                            <a href="login.php" class="nav-link">
                                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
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
                /* SUBMENU STYLE ASLI */
                .has-submenu .submenu {
                    list-style: none;
                    padding-left: 15px;
                    margin: 0;
                    max-height: 0;
                    overflow: hidden;
                    transition: max-height 0.35s ease;
                }

                .sub-link {
                    font-size: 14px;
                    opacity: 0.85;
                }

                .submenu-arrow {
                    margin-left: auto;
                    transition: transform 0.3s ease;
                }

                .has-submenu.active .submenu {
                    max-height: 200px;
                }

                .has-submenu.active .submenu-arrow {
                    transform: rotate(180deg);
                }
            </style>
        </aside>

        <main class="main-content">
            <nav class="navbar">
                <h1 class="page-title">Laporan Master Data Muzakki</h1>
                <div class="navbar-right"></div>
            </nav>

            <div class="content-wrapper">
                <div class="report-controls glass-card mb-4">
                    <div class="control-left">
                        <h3>Laporan Master Data Muzakki</h3>
                        <p>Total Muzakki Terdaftar: <strong><?php echo $total_muzakki; ?> Orang</strong></p>
                    </div>
                    <div class="control-right" style="display: flex; gap: 10px;">
                        <button class="btn-download" onclick="exportTableToCSV('laporan_muzakki.csv')" style="background: #2196F3; border-color: #2196F3;">
                            Export Excel (CSV)
                        </button>
                        <button class="btn-download" onclick="window.print()">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-right: 8px;">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v4"></path>
                                <polyline points="7 10 12 15 17 10"></polyline>
                                <line x1="12" y1="15" x2="12" y2="3"></line>
                            </svg>
                            Export PDF / Cetak
                        </button>
                    </div>
                </div>

                <section class="glass-card" id="printableArea">
                    <div class="print-only-header" style="display:none; text-align:center; margin-bottom:20px; color: black;">
                        <h2 style="margin-bottom: 5px;">LAPORAN DATA MUZAKKI</h2>
                        <p>Sistem Informasi Pengelolaan Zakat</p>
                        <p style="font-size: 12px;">Dicetak pada: <?php echo date('d F Y, H:i'); ?></p>
                        <hr style="border: 1px solid #000; margin-top: 10px;">
                    </div>

                    <div class="table-container">
                        <table class="glass-table" id="muzakkiTable">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>ID Muzakki</th>
                                    <th>Nama Lengkap</th>
                                    <th>Alamat</th>
                                    <th>No. Telepon</th>
                                    <th>Tgl Terdaftar</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                while ($row = mysqli_fetch_assoc($result)) {
                                ?>
                                    <tr>
                                        <td><?php echo $no++; ?></td>
                                        <td><strong><?php echo htmlspecialchars($row['id_muzakki']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($row['nama']); ?></td>
                                        <td><?php echo htmlspecialchars($row['alamat']); ?></td>
                                        <td><?php echo htmlspecialchars($row['no_hp']); ?></td>
                                        <td>-</td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- ===== TANDA TANGAN (HANYA SAAT PRINT) ===== -->
                    <div class="print-signature">
                        <div class="sig-right">
                            Dumai, <?php echo date('d F Y'); ?><br><br><br><br>
                            <strong>Admin</strong><br>

                        </div>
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

                .report-controls h3 {
                    color: #fff;
                    margin: 0;
                }

                .report-controls p {
                    color: rgba(255, 255, 255, 0.6);
                    margin: 5px 0 0 0;
                    font-size: 14px;
                }

                .btn-download {
                    background: #ffffff15;
                    color: white;
                    border: 1px solid rgba(255, 255, 255, 0.2);
                    padding: 10px 20px;
                    border-radius: 10px;
                    cursor: pointer;
                    display: flex;
                    align-items: center;
                    font-weight: 500;
                    transition: 0.3s;
                }

                .btn-download:hover {
                    background: #4caf50;
                    border-color: #4caf50;
                }

                .glass-card {
                    background: rgba(255, 255, 255, 0.05);
                    backdrop-filter: blur(10px);
                    border: 1px solid rgba(255, 255, 255, 0.1);
                    border-radius: 15px;
                    padding: 25px;
                }

                .glass-table {
                    .table-container {
                        overflow-x: auto;
                    }

                    .glass-table tr:hover {
                        background: rgba(255, 255, 255, 0.05);
                        transition: 0.3s;
                    }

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
                    text-transform: uppercase;
                    letter-spacing: 1px;
                }

                .glass-table td {
                    padding: 15px;
                    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
                    font-size: 14px;
                }

                .mb-4 {
                    margin-bottom: 2rem;
                }

                /* Tanda tangan - default jangan tampil (biar tidak muncul di halaman web) */
                .print-signature {
                    display: none;
                    margin-top: 30px;
                }

                .sig-right {
                    text-align: right;
                    color: black;
                }

                @media print {
                    body * {
                        visibility: hidden;
                    }

                    #printableArea,
                    #printableArea * {
                        visibility: visible;
                    }

                    .print-only-header {
                        display: block !important;
                    }

                    #printableArea {
                        position: absolute;
                        left: 0;
                        top: 0;
                        width: 100%;
                        background: white !important;
                        color: black !important;
                    }

                    .glass-table th,
                    .glass-table td {
                        color: black !important;
                        border: 1px solid #ddd !important;
                    }

                    .sidebar,
                    .navbar,
                    .btn-download,
                    .site-footer {
                        display: none !important;
                    }

                    /* munculkan tanda tangan saat print */
                    .print-signature {
                        display: block !important;
                    }

                    .sig-right {
                        text-align: right !important;
                    }
                }
            </style>
        </main>
    </div>

    <button class="mobile-menu-toggle">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <line x1="3" y1="12" x2="21" y2="12" />
            <line x1="3" y1="6" x2="21" y2="6" />
            <line x1="3" y1="18" x2="21" y2="18" />
        </svg>
    </button>

    <footer class="site-footer">
        <p>Copyright © 2026 Zakat.</p>
    </footer>

    <script>
        // JS SUBMENU ASLI
        document.querySelectorAll('.toggle-submenu').forEach(menu => {
            menu.addEventListener('click', function() {
                this.parentElement.classList.toggle('active');
            });
        });

        // Fungsi Export Excel (CSV)
        function exportTableToCSV(filename) {
            var csv = [];
            var rows = document.querySelectorAll("#muzakkiTable tr");
            for (var i = 0; i < rows.length; i++) {
                var row = [],
                    cols = rows[i].querySelectorAll("td, th");
                for (var j = 0; j < cols.length; j++)
                    row.push('"' + cols[j].innerText + '"');
                csv.push(row.join(","));
            }
            var csvFile = new Blob([csv.join("\n")], {
                type: "text/csv"
            });
            var downloadLink = document.createElement("a");
            downloadLink.download = filename;
            downloadLink.href = window.URL.createObjectURL(csvFile);
            downloadLink.style.display = "none";
            document.body.appendChild(downloadLink);
            downloadLink.click();
        }
    </script>
    <script src="templatemo-glass-admin-script.js"></script>

</body>

</html>