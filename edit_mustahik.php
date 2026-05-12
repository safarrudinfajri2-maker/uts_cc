<?php
include 'koneksi.php';

$id_mustahik = $_GET['id_mustahik'];

$query = mysqli_query($conn, "
    SELECT * FROM mustahik
    WHERE id_mustahik='$id_mustahik'
");

$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mustahik</title>

    <link rel="stylesheet" href="templatemo-glass-admin-style.css">
</head>

<body>

<div class="background"></div>
<div class="orb orb-1"></div>
<div class="orb orb-2"></div>
<div class="orb orb-3"></div>

<div class="dashboard">

    <main class="main-content">

        <nav class="navbar">
            <h1 class="page-title">Edit Data Mustahik</h1>
        </nav>

        <div class="content-wrapper">

            <section class="glass-card">

                <div class="card-header">
                    <h3>Form Edit Mustahik</h3>
                </div>

                <form action="update_mustahik.php" method="POST" class="glass-form">

                    <div class="form-group">
                        <label>ID Mustahik</label>

                        <input type="text"
                               name="id_mustahik"
                               value="<?= $data['id_mustahik']; ?>"
                               readonly>
                    </div>

                    <div class="form-row">

                        <div class="form-group">
                            <label>Nama</label>

                            <input type="text"
                                   name="nama"
                                   value="<?= $data['nama']; ?>"
                                   required>
                        </div>

                        <div class="form-group">
                            <label>No HP</label>

                            <input type="text"
                                   name="no_hp"
                                   value="<?= $data['no_hp']; ?>"
                                   required>
                        </div>

                    </div>

                    <div class="form-group">
                        <label>Alamat</label>

                        <textarea name="alamat"
                                  rows="3"
                                  required><?= $data['alamat']; ?></textarea>
                    </div>

                    <div class="form-group">
                        <label>Kategori</label>

                        <select name="kategori" class="glass-select">

                            <option value="Fakir" <?= $data['kategori'] == 'Fakir' ? 'selected' : ''; ?>>
                                Fakir
                            </option>

                            <option value="Miskin" <?= $data['kategori'] == 'Miskin' ? 'selected' : ''; ?>>
                                Miskin
                            </option>

                            <option value="Amil" <?= $data['kategori'] == 'Amil' ? 'selected' : ''; ?>>
                                Amil
                            </option>

                            <option value="Mualaf" <?= $data['kategori'] == 'Mualaf' ? 'selected' : ''; ?>>
                                Mualaf
                            </option>

                            <option value="Gharimin" <?= $data['kategori'] == 'Gharimin' ? 'selected' : ''; ?>>
                                Gharimin
                            </option>

                            <option value="Fi Sabilillah" <?= $data['kategori'] == 'Fi Sabilillah' ? 'selected' : ''; ?>>
                                Fi Sabilillah
                            </option>

                            <option value="Ibnu Sabil" <?= $data['kategori'] == 'Ibnu Sabil' ? 'selected' : ''; ?>>
                                Ibnu Sabil
                            </option>

                        </select>
                    </div>

                    <div class="button-group">

                        <button type="submit" class="btn-primary">
                            Update Data
                        </button>

                        <a href="mustahik.php" class="btn-secondary">
                            Kembali
                        </a>

                    </div>

                </form>

            </section>

        </div>

    </main>

</div>

<style>

.content-wrapper{
    padding:20px;
}

.glass-card{
    background: rgba(255,255,255,0.05);
    backdrop-filter: blur(10px);
    border:1px solid rgba(255,255,255,0.1);
    border-radius:20px;
    padding:30px;
}

.form-row{
    display:flex;
    gap:20px;
}

.form-group{
    flex:1;
    display:flex;
    flex-direction:column;
    margin-bottom:20px;
}

.form-group label{
    color:#fff;
    margin-bottom:10px;
}

.form-group input,
.form-group textarea,
.glass-select{
    background: rgba(255,255,255,0.08);
    border:1px solid rgba(255,255,255,0.1);
    border-radius:10px;
    padding:12px;
    color:#fff;
}

.button-group{
    display:flex;
    gap:15px;
}

.btn-primary{
    background:#4caf50;
    color:white;
    border:none;
    padding:12px 25px;
    border-radius:10px;
}

.btn-secondary{
    background: rgba(255,255,255,0.08);
    color:white;
    padding:12px 25px;
    border-radius:10px;
    text-decoration:none;
}

</style>

</body>
</html>