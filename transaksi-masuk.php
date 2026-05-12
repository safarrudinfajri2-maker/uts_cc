<style>
/* === AKSI BUTTON TEXT STYLE === */
.aksi-col {
    display: flex;
    justify-content: center;
    gap: 10px;
}

.aksi-text {
    padding: 6px 14px;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 500;
    text-decoration: none;
    color: #fff;
    backdrop-filter: blur(6px);
    background: rgba(255, 255, 255, 0.15);
    border: 1px solid rgba(255, 255, 255, 0.25);
    transition: all 0.25s ease;
}

/* EDIT */
.aksi-text.edit:hover {
    background: rgba(255, 193, 7, 0.35);
    border-color: #ffc107;
    box-shadow: 0 6px 14px rgba(255, 193, 7, 0.45);
    transform: translateY(-1px);
}

/* HAPUS */
.aksi-text.delete:hover {
    background: rgba(220, 53, 69, 0.35);
    border-color: #dc3545;
    box-shadow: 0 6px 14px rgba(220, 53, 69, 0.45);
    transform: translateY(-1px);
}
</style>

    
<?php
include 'koneksi.php';

// Ambil data muzakki
$data_muzakki = mysqli_query($conn, "SELECT id_muzakki, nama FROM muzakki ORDER BY nama ASC");

// Ambil data jenis zakat
$data_jenis = mysqli_query($conn, "SELECT id_jenis, nama_zakat FROM jenis_zakat ORDER BY nama_zakat ASC");

$data_transaksi = mysqli_query($conn, "
    SELECT 
        tm.id_transaksi,
        tm.tanggal_bayar,
        tm.jumlah,
        m.nama AS nama_muzakki,
        j.nama_zakat
    FROM transaksi_masuk tm
    JOIN muzakki m ON tm.id_muzakki = m.id_muzakki
    JOIN jenis_zakat j ON tm.id_jenis = j.id_jenis
    ORDER BY tm.id_transaksi ASC
") or die(mysqli_error($conn));

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zakat | Transaksi Masuk</title>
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
                                    <a href="transaksi-masuk.php" class="nav-link sub-link active">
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
                                    <a href="laporan-penyaluran.php" class="nav-link sub-link">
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
                <h1 class="page-title">Transaksi Masuk</h1>
                <div class="navbar-right">

                </div>
            </nav>

            <div class="content-wrapper">

                <section class="glass-card mb-4">
                    <div class="card-header">
                        <h3>Input Transaksi Zakat Baru</h3>
                    </div>
                    <form action="proses_transaksi_masuk.php" method="POST" class="glass-form">

                        <!-- HIDDEN UNTUK EDIT -->
                        <input type="hidden" name="id_transaksi" value="<?= $edit['id_transaksi'] ?? '' ?>">

                        <div class="form-row">
                            <div class="form-group">
                                <label for="muzakki">Pilih Muzakki (Pemberi)</label>
                                <select id="muzakki" name="id_muzakki" class="glass-select" required>
                                    <option value="">-- Pilih Muzakki --</option>
                                    <?php while ($m = mysqli_fetch_assoc($data_muzakki)) : ?>
                                        <option value="<?= $m['id_muzakki']; ?>"
                                            <?= (isset($edit) && $edit['id_muzakki'] == $m['id_muzakki']) ? 'selected' : '' ?>>
                                            <?= $m['id_muzakki']; ?> - <?= htmlspecialchars($m['nama']); ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="jenis_zakat">Jenis Zakat</label>
                                <select id="jenis_zakat" name="id_jenis" class="glass-select" required>
                                    <option value="">-- Pilih Jenis Zakat --</option>
                                    <?php while ($j = mysqli_fetch_assoc($data_jenis)) : ?>
                                        <option value="<?= $j['id_jenis']; ?>"
                                            <?= (isset($edit) && $edit['id_jenis'] == $j['id_jenis']) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($j['nama_zakat']); ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="jumlah">Jumlah Pembayaran (Rp)</label>
                                <input type="number"
                                    id="jumlah"
                                    name="jumlah"
                                    placeholder="Contoh: 100000"
                                    value="<?= $edit['jumlah'] ?? '' ?>"
                                    required>
                            </div>

                            <div class="form-group">
                                <label for="tanggal">Tanggal Transaksi</label>
                                <input type="date"
                                    id="tanggal"
                                    name="tanggal_bayar"
                                    value="<?= $edit['tanggal_bayar'] ?? '' ?>"
                                    required>
                            </div>
                        </div>

                        <button type="submit" class="btn-primary">
                            <?= isset($edit) ? 'Update Transaksi' : 'Catat Transaksi Masuk' ?>
                        </button>
                    </form>

                </section>

                <section class="glass-card">
                    <div class="card-header">
                        <h3>Riwayat Transaksi Masuk</h3>
                    </div>

                    <div class="table-container">
                        <table class="glass-table">
                            <thead>
                                <tr>
                                    <th>No. Nota</th>
                                    <th>Tanggal</th>
                                    <th>Nama Muzakki</th>
                                    <th>Jenis Zakat</th>
                                    <th>Total Bayar</th>
                                    <th style="text-align:center;">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php if (mysqli_num_rows($data_transaksi) > 0): ?>
                                    <?php while ($row = mysqli_fetch_assoc($data_transaksi)): ?>
                                        <tr>
                                            <td><?= $row['id_transaksi']; ?></td>
                                            <td><?= date('d-m-Y', strtotime($row['tanggal_bayar'])); ?></td>
                                            <td><?= htmlspecialchars($row['nama_muzakki']); ?></td>
                                            <td><?= htmlspecialchars($row['nama_zakat']); ?></td>
                                            <td>Rp <?= number_format($row['jumlah'], 0, ',', '.'); ?></td>
                                            <td class="aksi-col">
    <a href="transaksi-masuk.php?edit=<?= $row['id_transaksi']; ?>"
       class="aksi-btn edit"
       title="Edit Transaksi">
        Edit
    </a>

    <a href="proses_transaksi_masuk.php?hapus=<?= $row['id_transaksi']; ?>"
       class="aksi-btn delete"
       title="Hapus Transaksi"
       onclick="return confirm('Yakin hapus transaksi ini?')">
        Hapus
    </a>
</td>

                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" style="text-align:center;">Belum ada transaksi</td>
                                    </tr>
                                <?php endif; ?>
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
                .glass-select,
                .form-group textarea {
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

                .btn-primary {
                    background: #4caf50;
                    color: white;
                    border: none;
                    padding: 12px 30px;
                    border-radius: 8px;
                    cursor: pointer;
                    font-weight: 600;
                    transition: 0.3s;
                }

                .btn-primary:hover {
                    background: #45a049;
                    transform: scale(1.02);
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
                    font-size: 14px;
                }

                .glass-table td {
                    padding: 15px;
                    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
                    font-size: 14px;
                }

                .text-success {
                    color: #81c784;
                    font-weight: bold;
                }

                .action-buttons {
                    display: flex;
                    gap: 12px;
                    justify-content: center;
                }

                .btn-print {
                    color: #64b5f6;
                    text-decoration: none;
                    font-size: 13px;
                }

                .btn-delete {
                    color: #ef5350;
                    text-decoration: none;
                    font-size: 13px;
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
    <!-- TemplateMo 607 Glass Admin -->
</body>

</html>