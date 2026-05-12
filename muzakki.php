<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zakat | Data Pemberi (Muzakki)</title>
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
                                Master Data
                                <span class="submenu-arrow">▾</span>
                            </a>
                            <ul class="submenu">
                                <li><a href="muzakki.php" class="nav-link sub-link active">Data Pemberi Zakat (Muzakki)</a></li>
                                <li><a href="mustahik.php" class="nav-link sub-link">Data Penerima Zakat (Mustahik)</a></li>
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
                <h1 class="page-title"> Data Pemberi (Muzakki)</h1>
            </nav>

            <div class="content-wrapper">
                <section class="glass-card mb-4">
                    <div class="card-header">
                        <h3>Tambah Data Muzakki</h3>
                    </div>

                    <!-- NOTIFIKASI -->
                    <?php if (isset($_GET['status']) && $_GET['status'] == 'gagal' && isset($_GET['id']) && $_GET['id'] == 'duplikat') : ?>
                        <div style="background: rgba(255, 82, 82, 0.15); border: 1px solid rgba(255, 82, 82, 0.4); padding: 12px; border-radius: 10px; color: #ff5252; margin-bottom: 15px;">
                            ID Muzakki sudah digunakan, silakan pakai ID lain.
                        </div>
                    <?php endif; ?>

                    <?php if (isset($_GET['status']) && $_GET['status'] == 'sukses') : ?>
                        <div style="background: rgba(76, 175, 80, 0.15); border: 1px solid rgba(76, 175, 80, 0.4); padding: 12px; border-radius: 10px; color: #4caf50; margin-bottom: 15px;">
                            Data berhasil disimpan.
                        </div>
                    <?php endif; ?>
                    <!-- END NOTIFIKASI -->

                    <form action="proses_muzakki.php" method="POST" class="glass-form">

                        <div class="form-group">
                            <label for="id_muzakki">ID Muzakki</label>
                            <input
                                type="text"
                                id="id_muzakki"
                                name="id_muzakki"
                                placeholder="Contoh: MZK-001"
                                required>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="nama">Nama Muzakki</label>
                                <input type="text" id="nama" name="nama" placeholder="Masukkan nama lengkap" required>
                            </div>
                            <div class="form-group">
                                <label for="no_hp">No HP</label>
                                <input type="text" id="no_hp" name="no_hp" placeholder="0812..." required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="alamat">Alamat</label>
                            <textarea id="alamat" name="alamat" rows="2" placeholder="Alamat lengkap..." required></textarea>
                        </div>

                        <button type="submit" class="btn-primary">Simpan Data</button>
                    </form>

                </section>

                <section class="glass-card">
                    <div class="card-header">
                        <h3>Daftar Riwayat Muzakki</h3>
                    </div>
                    <div class="table-container">
                        <table class="glass-table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>ID Muzakki</th>
                                    <th>Nama</th>
                                    <th>Alamat</th>
                                    <th>No HP</th>
                                    <th style="text-align: center;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                include 'koneksi.php';

                                $query = mysqli_query($conn, "SELECT * FROM muzakki ORDER BY id_muzakki ASC");

                                $no = 1;
                                while ($data = mysqli_fetch_assoc($query)) {
                                ?>
                                    <tr>
                                        <td><?= $no++; ?></td>
                                        <td><?= htmlspecialchars($data['id_muzakki']); ?></td>
                                        <td><?= htmlspecialchars($data['nama']); ?></td>
                                        <td><?= htmlspecialchars($data['alamat']); ?></td>
                                        <td><?= htmlspecialchars($data['no_hp']); ?></td>
                                        <td class="action-buttons">

                                            <a href="edit_muzakki.php?id_muzakki=<?= $data['id_muzakki']; ?>"
                                                class="btn-edit">
                                                Edit
                                            </a>

                                            <a href="hapus_muzakki.php?id_muzakki=<?= $data['id_muzakki']; ?>"
                                                class="btn-delete"
                                                onclick="return confirm('Yakin ingin menghapus data?')">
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
                    font-weight: 500;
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
                    color: #fff;
                    margin-bottom: 8px;
                    font-size: 14px;
                }

                .form-group input,
                .form-group textarea {
                    background: rgba(255, 255, 255, 0.1);
                    border: 1px solid rgba(255, 255, 255, 0.2);
                    border-radius: 8px;
                    padding: 10px;
                    color: #fff;
                    outline: none;
                }

                .btn-primary {
                    background: #4caf50;
                    color: white;
                    border: none;
                    padding: 10px 25px;
                    border-radius: 8px;
                    cursor: pointer;
                    transition: 0.3s;
                    width: fit-content;
                }

                .btn-primary:hover {
                    background: #45a049;
                }

                .table-container {
                    overflow-x: auto;
                }

                .glass-table {
                    width: 100%;
                    border-collapse: collapse;
                    color: #fff;
                }

                .glass-table th {
                    background: rgba(255, 255, 255, 0.1);
                    padding: 12px;
                    text-align: left;
                }

                .glass-table td {
                    padding: 12px;
                    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
                }

                .action-buttons {
                    display: flex;
                    gap: 15px;
                    justify-content: center;
                }

                .btn-edit {
                    color: #ffca28;
                    text-decoration: none;
                    font-weight: 500;
                }

                .btn-delete {
                    color: #ff5252;
                    text-decoration: none;
                    font-weight: 500;
                }
            </style>
        </main>
    </div>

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