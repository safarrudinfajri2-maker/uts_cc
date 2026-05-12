<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zakat | Data Penerima (Mustahik)</title>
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
                        <li class="nav-item has-submenu active">
                            <a href="javascript:void(0)" class="nav-link toggle-submenu">
                                Master Data <span class="submenu-arrow">▾</span>
                            </a>
                            <ul class="submenu">
                                <li><a href="muzakki.php" class="nav-link sub-link">Data Pemberi Zakat (Muzakki)</a></li>
                                <li><a href="mustahik.php" class="nav-link sub-link active">Data Penerima Zakat (Mustahik)</a></li>
                            </ul>
                        </li>
                        <li class="nav-item"><a href="jeniszakat.php" class="nav-link">Jenis Zakat</a></li>
                        <li class="nav-item has-submenu">
                            <a href="javascript:void(0)" class="nav-link toggle-submenu">
                                Transaksi <span class="submenu-arrow">▾</span>
                            </a>
                            <ul class="submenu">
                                <li><a href="transaksi-masuk.php" class="nav-link sub-link">Data Transaksi Masuk</a></li>
                                <li><a href="transaksi-keluar.php" class="nav-link sub-link">Data Penyaluran Zakat (Keluar)</a></li>
                            </ul>
                        </li>
                        <li class="nav-item has-submenu">
                            <a href="javascript:void(0)" class="nav-link toggle-submenu">
                                Laporan <span class="submenu-arrow">▾</span>
                            </a>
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
                                </svg>
                                Logout
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>

            <style>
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
                <h1 class="page-title">Data Penerima (Mustahik)</h1>
            </nav>

            <div class="content-wrapper">

                <!-- FORM TAMBAH -->
                <section class="glass-card mb-4">
                    <div class="card-header">
                        <h3>Tambah Data Penerima (Mustahik)</h3>
                    </div>

                    <?php
                    $q = mysqli_query($conn, "
    SELECT MAX(CAST(SUBSTRING(id_mustahik, 5) AS UNSIGNED)) AS max_kode
    FROM mustahik
");
                    $d = mysqli_fetch_assoc($q);

                    $urutan = ($d['max_kode'] ?? 0) + 1;
                    $id_mustahik = 'MST-' . str_pad($urutan, 3, '0', STR_PAD_LEFT);
                    ?>


                    <form action="proses_mustahik.php" method="POST" class="glass-form">

                        <!-- ID MUSTAHIK -->
                        <div class="form-group">
                            <label>ID Mustahik</label>
                            <input
                                type="text"
                                name="id_mustahik"
                                value="<?= $id_mustahik; ?>"
                                readonly
                                required>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>Nama Penerima</label>
                                <input type="text" name="nama" placeholder="Nama lengkap penerima" required>
                            </div>

                            <div class="form-group">
                                <label>No HP / WhatsApp</label>
                                <input type="text" name="no_hp" placeholder="08..." required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Alamat Lengkap</label>
                            <textarea name="alamat" rows="2" placeholder="Alamat lengkap penerima..." required></textarea>
                        </div>

                        <div class="form-group">
                            <label>Kategori Mustahik</label>
                            <select name="kategori" class="glass-select">
                                <option value="Fakir">Fakir</option>
                                <option value="Miskin">Miskin</option>
                                <option value="Amil">Amil</option>
                                <option value="Mualaf">Mualaf</option>
                                <option value="Gharimin">Gharimin</option>
                                <option value="Fi Sabilillah">Fi Sabilillah</option>
                                <option value="Ibnu Sabil">Ibnu Sabil</option>
                            </select>
                        </div>

                        <button type="submit" name="submit" class="btn-primary">
                            Tambah Penerima
                        </button>
                    </form>
                </section>

                <!-- TABEL DATA -->
                <section class="glass-card">
                    <div class="card-header">
                        <h3>Daftar Penerima Zakat</h3>
                    </div>

                    <div class="table-container">
                        <table class="glass-table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>ID Mustahik</th>
                                    <th>Nama</th>
                                    <th>Kategori</th>
                                    <th>Alamat</th>
                                    <th>No HP</th>
                                    <th style="text-align:center;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                $query = mysqli_query($conn, "SELECT * FROM mustahik ORDER BY id_mustahik DESC");
                                while ($data = mysqli_fetch_assoc($query)) {
                                ?>
                                    <tr>
                                        <td><?= $no++; ?></td>
                                        <td><strong><?= $data['id_mustahik']; ?></strong></td>
                                        <td><?= htmlspecialchars($data['nama']); ?></td>
                                        <td>
                                            <span class="badge badge-miskin">
                                                <?= $data['kategori']; ?>
                                            </span>
                                        </td>
                                        <td><?= htmlspecialchars($data['alamat']); ?></td>
                                        <td><?= htmlspecialchars($data['no_hp']); ?></td>
                                        <td class="action-buttons">
                                            <a href="edit_mustahik.php?id_mustahik=<?= $data['id_mustahik']; ?>" class="btn-edit">Edit</a>
                                            <a href="hapus_mustahik.php?id_mustahik=<?= $data['id_mustahik']; ?>"
                                                class="btn-delete"
                                                onclick="return confirm('Yakin ingin menghapus data ini?')">
                                                Hapus
                                            </a>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </section>

            </div>

            <!-- STYLE (tetap sama, aman) -->
            <style>
                .content-wrapper {
                    padding: 20px;
                }

                .glass-card {
                    background: rgba(255, 255, 255, 0.05);
                    backdrop-filter: blur(10px);
                    border: 1px solid rgba(255, 255, 255, 0.1);
                    border-radius: 15px;
                    padding: 25px;
                    margin-bottom: 30px;
                }

                .card-header h3 {
                    color: #fff;
                    margin-bottom: 20px;
                }

                .form-row {
                    display: flex;
                    gap: 20px;
                }

                .form-group {
                    flex: 1;
                    display: flex;
                    flex-direction: column;
                    margin-bottom: 15px;
                }

                .form-group label {
                    color: rgba(255, 255, 255, 0.8);
                    margin-bottom: 8px;
                }

                .form-group input,
                textarea,
                .glass-select {
                    background: rgba(255, 255, 255, 0.1);
                    border: 1px solid rgba(255, 255, 255, 0.2);
                    border-radius: 8px;
                    padding: 12px;
                    color: #fff;
                }

                .btn-primary {
                    background: linear-gradient(135deg, #4caf50, #2e7d32);
                    padding: 12px 25px;
                    border-radius: 8px;
                    color: white;
                    font-weight: 600;
                    border: none;
                }

                .glass-table {
                    width: 100%;
                    border-collapse: collapse;
                    color: #fff;
                }

                .glass-table th {
                    background: rgba(255, 255, 255, 0.1);
                    padding: 15px;
                }

                .glass-table td {
                    padding: 15px;
                    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
                }

                .badge {
                    padding: 4px 10px;
                    border-radius: 20px;
                    font-size: 11px;
                }

                .badge-miskin {
                    background: rgba(255, 193, 7, 0.2);
                    color: #ffc107;
                    border: 1px solid #ffc107;
                }

                .action-buttons {
                    display: flex;
                    gap: 15px;
                    justify-content: center;
                }

                .btn-edit {
                    color: #4db6ac;
                }

                .btn-delete {
                    color: #ff5252;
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
    <script src="templatemo-glass-admin-script.js"></script>
</body>

</html>