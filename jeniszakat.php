<?php
// 1. KONEKSI DATABASE
$host = "localhost";
$user = "root";
$pass = "";
$db   = "zakat"; // GANTI DENGAN NAMA DATABASEMU

$conn = mysqli_connect($host, $user, $pass, $db);

// 2. PROSES SIMPAN & UPDATE
if (isset($_POST['btn_simpan'])) {
    $id = $_POST['id_jenis'];
    $nama = $_POST['nama_zakat'];
    $satuan = $_POST['satuan'];
    $nisab = $_POST['keterangan_nisab'];

    if ($_POST['aksi'] == "tambah") {
        $query = "INSERT INTO jenis_zakat VALUES ('$id', '$nama', '$satuan', '$nisab')";
    } else {
        $query = "UPDATE jenis_zakat SET nama_zakat='$nama', satuan='$satuan', keterangan_nisab='$nisab' WHERE id_jenis='$id'";
    }
    
    mysqli_query($conn, $query);
    header("Location: jeniszakat.php");
}

// 3. PROSES HAPUS
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM jenis_zakat WHERE id_jenis='$id'");
    header("Location: jeniszakat.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zakat | Jenis Zakat</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="templatemo-glass-admin-style.css">
    
    <style>
        /* CSS UNTUK SUBMENU (DARI CODINGANMU) */
        .has-submenu .submenu {
            list-style: none; padding-left: 15px; margin: 0;
            max-height: 0; overflow: hidden; transition: max-height 0.35s ease;
        }
        .sub-link { font-size: 14px; opacity: 0.85; }
        .submenu-arrow { margin-left: auto; transition: transform 0.3s ease; }
        .has-submenu.active .submenu { max-height: 200px; }
        .has-submenu.active .submenu-arrow { transform: rotate(180deg); }

        /* CSS UNTUK MODAL FORM (TETAP KONSISTEN GLASSMORPHISM) */
        .modal {
            display: none; position: fixed; z-index: 2000;
            left: 0; top: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.7); backdrop-filter: blur(10px);
        }
        .modal-content {
            background: rgba(255, 255, 255, 0.1);
            margin: 8% auto; padding: 30px;
            border: 1px solid rgba(255,255,255,0.2);
            width: 450px; border-radius: 20px; color: white;
            box-shadow: 0 25px 50px rgba(0,0,0,0.5);
        }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 8px; font-size: 13px; color: rgba(255,255,255,0.8); }
        .form-group input, .form-group textarea {
            width: 100%; padding: 12px; border-radius: 10px;
            background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.2);
            color: white; outline: none;
        }
        .form-group input:focus { border-color: #4caf50; }

        /* Style Manual Fixes */
        .content-wrapper { padding: 25px; }
        .glass-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; }
        .info-card { background: rgba(255, 255, 255, 0.08); backdrop-filter: blur(12px); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 20px; padding: 20px; }
        .glass-card { background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 20px; padding: 25px; margin-top: 20px; }
        .glass-table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        .glass-table th { text-align: left; padding: 15px; color: rgba(255,255,255,0.6); border-bottom: 1px solid rgba(255,255,255,0.1); font-size: 14px; }
        .glass-table td { padding: 15px; color: #fff; border-bottom: 1px solid rgba(255,255,255,0.05); font-size: 14px; }
        .btn-primary { background: #4caf50; color: #fff; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer; font-weight: 600; }
        .action-buttons { display: flex; gap: 15px; }
        .btn-edit { color: #ffca28; text-decoration: none; cursor: pointer; }
        .btn-delete { color: #ff5252; text-decoration: none; cursor: pointer; }
    </style>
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
                            <a href="javascript:void(0)" class="nav-link toggle-submenu">
                                Master Data <span class="submenu-arrow">▾</span>
                            </a>
                            <ul class="submenu">
                                <li><a href="muzakki.php" class="nav-link sub-link">Data Pemberi Zakat (Muzakki)</a></li>
                                <li><a href="mustahik.php" class="nav-link sub-link">Data Penerima Zakat (Mustahik)</a></li>
                            </ul>
                        </li>

                        <li class="nav-item">
                            <a href="jeniszakat.php" class="nav-link active">Jenis Zakat</a>
                        </li>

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
                                <li><a href="laporan-muzakki.php" class="nav-link sub-link">Laporan Data Pemberi</a></li>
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
                                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:18px; margin-right:10px;">
                                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" /><polyline points="16 17 21 12 16 7" /><line x1="21" y1="12" x2="9" y2="12" />
                                </svg>
                                Logout
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </aside>

        <main class="main-content">
            <nav class="navbar">
                <h1 class="page-title">Jenis Zakat</h1>
            </nav>

            <div class="content-wrapper">
                <div class="glass-row mb-4">
                    <div class="info-card">
                        <div class="info-icon">🌾</div>
                        <h4>Zakat Fitrah</h4>
                        <p>Zakat yang wajib dikeluarkan setiap jiwa muslim pada bulan Ramadhan.</p>
                    </div>
                    <div class="info-card">
                        <div class="info-icon">💰</div>
                        <h4>Zakat Maal</h4>
                        <p>Zakat harta yang telah mencapai nisab dan haul (2.5%).</p>
                    </div>
                    <div class="info-card">
                        <div class="info-icon">🏗️</div>
                        <h4>Zakat Profesi</h4>
                        <p>Zakat dari penghasilan rutin (gaji/pendapatan) saat mencapai nisab.</p>
                    </div>
                </div>

                <div class="glass-card">
                    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
                        <h3>Master Data Jenis Zakat</h3>
                        <button class="btn-primary" onclick="tampilModalTambah()">+ Tambah Jenis</button>
                    </div>
                    
                    <div class="table-container mt-3">
                        <table class="glass-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nama Jenis Zakat</th>
                                    <th>Satuan</th>
                                    <th>Keterangan Nisab</th>
                                    <th style="text-align: center;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $tampil = mysqli_query($conn, "SELECT * FROM jenis_zakat ORDER BY id_jenis ASC");
                                while($data = mysqli_fetch_array($tampil)):
                                ?>
                                <tr>
                                    <td><?= $data['id_jenis'] ?></td>
                                    <td><?= $data['nama_zakat'] ?></td>
                                    <td><?= $data['satuan'] ?></td>
                                    <td><?= $data['keterangan_nisab'] ?></td>
                                    <td class="action-buttons">
                                        <a onclick="tampilModalEdit('<?= $data['id_jenis'] ?>', '<?= $data['nama_zakat'] ?>', '<?= $data['satuan'] ?>', '<?= $data['keterangan_nisab'] ?>')" class="btn-edit">Edit</a>
                                        <a href="jeniszakat.php?hapus=<?= $data['id_jenis'] ?>" class="btn-delete" onclick="return confirm('Hapus data ini?')">Hapus</a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <div id="modalForm" class="modal">
        <div class="modal-content">
            <h3 id="modalTitle">Tambah Jenis Zakat</h3>
            <hr style="opacity: 0.1; margin: 15px 0;">
            <form action="" method="POST">
                <input type="hidden" name="aksi" id="formAksi" value="tambah">
                <div class="form-group">
                    <label>ID Jenis</label>
                    <input type="text" name="id_jenis" id="id_jenis" placeholder="Contoh: JZ-01" required>
                </div>
                <div class="form-group">
                    <label>Nama Jenis Zakat</label>
                    <input type="text" name="nama_zakat" id="nama_zakat" required>
                </div>
                <div class="form-group">
                    <label>Satuan</label>
                    <input type="text" name="satuan" id="satuan" placeholder="Kg / Rupiah" required>
                </div>
                <div class="form-group">
                    <label>Keterangan Nisab</label>
                    <textarea name="keterangan_nisab" id="keterangan_nisab" rows="3" required></textarea>
                </div>
                <div style="text-align: right; margin-top: 20px; display: flex; gap: 10px; justify-content: flex-end;">
                    <button type="button" class="btn-delete" style="background: rgba(255,82,82,0.2); padding: 10px 20px; border-radius: 8px;" onclick="tutupModal()">Batal</button>
                    <button type="submit" name="btn_simpan" class="btn-primary">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Toggle Submenu (Dari Codinganmu)
        document.querySelectorAll('.toggle-submenu').forEach(menu => {
            menu.addEventListener('click', function () {
                this.parentElement.classList.toggle('active');
            });
        });

        // Modal Logic
        const modal = document.getElementById("modalForm");

        function tampilModalTambah() {
            document.getElementById("modalTitle").innerText = "Tambah Jenis Zakat";
            document.getElementById("formAksi").value = "tambah";
            document.getElementById("id_jenis").readOnly = false;
            document.getElementById("id_jenis").value = "";
            document.getElementById("nama_zakat").value = "";
            document.getElementById("satuan").value = "";
            document.getElementById("keterangan_nisab").value = "";
            modal.style.display = "block";
        }

        function tampilModalEdit(id, nama, satuan, nisab) {
            document.getElementById("modalTitle").innerText = "Edit Jenis Zakat";
            document.getElementById("formAksi").value = "edit";
            document.getElementById("id_jenis").value = id;
            document.getElementById("id_jenis").readOnly = true;
            document.getElementById("nama_zakat").value = nama;
            document.getElementById("satuan").value = satuan;
            document.getElementById("keterangan_nisab").value = nisab;
            modal.style.display = "block";
        }

        function tutupModal() { modal.style.display = "none"; }
        window.onclick = function(event) { if (event.target == modal) tutupModal(); }
    </script>
    <script src="templatemo-glass-admin-script.js"></script>
</body>
</html>