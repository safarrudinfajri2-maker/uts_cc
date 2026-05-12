<?php
// Pastikan file koneksi sudah benar
include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zakat | Penyaluran Zakat</title>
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
                        <li class="nav-item"><a href="index.php" class="nav-link">Dashboard</a></li>
                        <li class="nav-item has-submenu">
                            <a href="javascript:void(0)" class="nav-link toggle-submenu">Master Data <span class="submenu-arrow">▾</span></a>
                            <ul class="submenu">
                                <li><a href="muzakki.php" class="nav-link sub-link">Data Pemberi Zakat (Muzakki)</a></li>
                                <li><a href="mustahik.php" class="nav-link sub-link">Data Penerima Zakat (Mustahik)</a></li>
                            </ul>
                        </li>
                        <li class="nav-item"><a href="jeniszakat.php" class="nav-link">Jenis Zakat</a></li>
                        <li class="nav-item has-submenu active">
                            <a href="javascript:void(0)" class="nav-link toggle-submenu">Transaksi <span class="submenu-arrow">▾</span></a>
                            <ul class="submenu">
                                <li><a href="transaksi-masuk.php" class="nav-link sub-link">Data Transaksi Masuk</a></li>
                                <li><a href="transaksi-keluar.php" class="nav-link sub-link active">Data Penyaluran Zakat (Keluar)</a></li>
                            </ul>
                        </li>
                        <li class="nav-item has-submenu">
                            <a href="javascript:void(0)" class="nav-link toggle-submenu">Laporan <span class="submenu-arrow">▾</span></a>
                            <ul class="submenu">
                                <li><a href="laporan-muzakki.php" class="nav-link sub-link">Laporan Data Pemberi (Muzakki)</a></li>
                                <li><a href="laporan-zakat-masuk.php" class="nav-link sub-link">Laporan Zakat Masuk</a></li>
                                <li><a href="laporan-penyaluran.php" class="nav-link sub-link">Laporan Penyaluran Zakat</a></li>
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
                                </svg> Logout
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </aside>

        <main class="main-content">
            <nav class="navbar">
                <h1 class="page-title">Penyaluran Zakat (Dana Keluar)</h1>
            </nav>
            <div class="content-wrapper">
                <section class="glass-card mb-4">
                    <div class="card-header">
                        <h3>Input Penyaluran Zakat (Dana Keluar)</h3>
                    </div>
                    <form action="proses_transaksi_keluar.php" method="POST" class="glass-form">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="mustahik">Pilih Penerima (Mustahik)</label>
                                <select id="mustahik" name="id_mustahik" class="glass-select" required>
                                    <option value="">-- Pilih Nama Penerima --</option>
                                    <?php
                                    // Ambil data dari tabel mustahik
                                    $sql_m = mysqli_query($conn, "SELECT id_mustahik, nama, kategori FROM mustahik");
                                    while ($data_m = mysqli_fetch_array($sql_m)) {
                                        echo "<option value='" . $data_m['id_mustahik'] . "'>" . $data_m['nama'] . " (" . $data_m['kategori'] . ")</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="sumber_zakat">Sumber Jenis Zakat</label>
                                <select id="sumber_zakat" name="id_jenis" class="glass-select" required>
                                    <option value="">-- Pilih Sumber Dana --</option>
                                    <?php
                                    // Ambil data dari tabel jenis_zakat
                                    $sql_j = mysqli_query($conn, "SELECT id_jenis, nama_zakat FROM jenis_zakat");
                                    while ($data_j = mysqli_fetch_array($sql_j)) {
                                        echo "<option value='" . $data_j['id_jenis'] . "'>" . $data_j['nama_zakat'] . "</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="nominal">Nominal Disalurkan (Rp)</label>
                                <input type="number" id="nominal" name="nominal" placeholder="Contoh: 500000" required>
                            </div>
                            <div class="form-group">
                                <label for="tgl_keluar">Tanggal Penyaluran</label>
                                <input type="date" id="tgl_keluar" name="tanggal_keluar" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="petugas">Petugas Penyalur</label>
                            <input type="text" id="petugas" name="petugas" placeholder="Nama admin yang menyalurkan" required>
                        </div>

                        <button type="submit" class="btn-out">Konfirmasi Penyaluran</button>
                    </form>
                </section>

                <section class="glass-card">
                    <div class="card-header">
                        <h3>Log Penyaluran Zakat</h3>
                    </div>
                    <div class="table-container">
                        <table class="glass-table">
                            <thead>
                                <tr>
                                    <th>ID Out</th>
                                    <th>Tanggal</th>
                                    <th>Penerima</th>
                                    <th>Kategori</th>
                                    <th>Nominal</th>
                                    <th style="text-align: center;">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                // Query JOIN untuk menampilkan log transaksi
                                $sql_log = mysqli_query($conn, "
    SELECT 
        tk.*,
        m.nama,
        m.kategori,
        j.nama_zakat

    FROM transaksi_keluar tk

    JOIN mustahik m
    ON tk.id_mustahik = m.id_mustahik

    JOIN jenis_zakat j
    ON tk.id_jenis = j.id_jenis

    ORDER BY tk.id_keluar DESC
");
                                while ($log = mysqli_fetch_array($sql_log)) {
                                ?>
                                    <tr>
                                        <td>#OUT-<?php echo sprintf("%03d", $log['id_keluar']); ?></td>
                                        <td><?php echo date('d M Y', strtotime($log['tanggal_keluar'])); ?></td>
                                        <td><?php echo $log['nama']; ?></td>
                                        <td><span class="badge-asnaf"><?php echo $log['kategori']; ?></span></td>
                                        <td><span class="text-danger">- Rp <?php echo number_format($log['nominal'], 0, ',', '.'); ?></span></td>
                                        <td style="text-align: center;"><span class="status-done">Tersalurkan</span></td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>

            <style>
                .content-wrapper {
                    padding: 25px;
                }

                .glass-card {
                    background: rgba(255, 255, 255, 0.05);
                    backdrop-filter: blur(10px);
                    border: 1px solid rgba(255, 255, 255, 0.1);
                    border-radius: 15px;
                    padding: 25px;
                    margin-bottom: 25px;
                }

                .card-header h3 {
                    color: #fff;
                    margin-bottom: 20px;
                    font-weight: 500;
                    font-size: 1.2rem;
                }

                .form-row {
                    display: flex;
                    gap: 20px;
                }

                .form-group {
                    flex: 1;
                    margin-bottom: 15px;
                    display: flex;
                    flex-direction: column;
                }

                .form-group label {
                    color: rgba(255, 255, 255, 0.7);
                    margin-bottom: 8px;
                    font-size: 14px;
                }

                .form-group input,
                .glass-select {
                    background: rgba(255, 255, 255, 0.1);
                    border: 1px solid rgba(255, 255, 255, 0.2);
                    border-radius: 8px;
                    padding: 12px;
                    color: #fff;
                    outline: none;
                }

                .glass-select option {
                    background: #1a1a1a;
                    color: #fff;
                }

                .btn-out {
                    background: linear-gradient(135deg, #ff9800, #f44336);
                    color: white;
                    border: none;
                    padding: 12px 30px;
                    border-radius: 8px;
                    cursor: pointer;
                    font-weight: 600;
                    transition: 0.3s;
                }

                .btn-out:hover {
                    opacity: 0.9;
                    transform: translateY(-2px);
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
                    color: rgba(255, 255, 255, 0.6);
                }

                .glass-table td {
                    padding: 15px;
                    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
                    font-size: 14px;
                }

                .text-danger {
                    color: #ff8a80;
                    font-weight: bold;
                }

                .badge-asnaf {
                    background: rgba(255, 255, 255, 0.1);
                    padding: 4px 8px;
                    border-radius: 4px;
                    font-size: 12px;
                }

                .status-done {
                    color: #4caf50;
                    font-size: 12px;
                    font-weight: bold;
                    border: 1px solid #4caf50;
                    padding: 2px 8px;
                    border-radius: 12px;
                }

                .mb-4 {
                    margin-bottom: 2rem;
                }

                /* Submenu Style */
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
        </main>
    </div>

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
</body>

</html>