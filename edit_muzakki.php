<?php
include 'koneksi.php';

$id_muzakki = $_GET['id_muzakki'];

$query = mysqli_query($conn, "
    SELECT * FROM muzakki 
    WHERE id_muzakki='$id_muzakki'
");

$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Muzakki</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="templatemo-glass-admin-style.css">
</head>

<body>

    <!-- BACKGROUND -->
    <div class="background"></div>
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>

    <div class="dashboard">

        <main class="main-content">

            <nav class="navbar">
                <h1 class="page-title">Edit Data Muzakki</h1>
            </nav>

            <div class="content-wrapper">

                <section class="glass-card">

                    <div class="card-header">
                        <h3>Form Edit Muzakki</h3>
                    </div>

                    <form action="update_muzakki.php" method="POST" class="glass-form">

                        <div class="form-group">
                            <label>ID Muzakki</label>

                            <input type="text"
                                   name="id_muzakki"
                                   value="<?= htmlspecialchars($data['id_muzakki']); ?>"
                                   readonly>
                        </div>

                        <div class="form-row">

                            <div class="form-group">
                                <label>Nama Muzakki</label>

                                <input type="text"
                                       name="nama"
                                       value="<?= htmlspecialchars($data['nama']); ?>"
                                       required>
                            </div>

                            <div class="form-group">
                                <label>No HP</label>

                                <input type="text"
                                       name="no_hp"
                                       value="<?= htmlspecialchars($data['no_hp']); ?>"
                                       required>
                            </div>

                        </div>

                        <div class="form-group">
                            <label>Alamat</label>

                            <textarea name="alamat"
                                      rows="3"
                                      required><?= htmlspecialchars($data['alamat']); ?></textarea>
                        </div>

                        <div class="button-group">

                            <button type="submit" class="btn-primary">
                                Update Data
                            </button>

                            <a href="muzakki.php" class="btn-secondary">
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
            padding: 20px;
        }

        .glass-card{
            background: rgba(255,255,255,0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 20px;
            padding: 30px;
        }

        .card-header h3{
            color: #fff;
            margin-bottom: 25px;
            font-size: 24px;
        }

        .glass-form{
            width: 100%;
        }

        .form-row{
            display: flex;
            gap: 20px;
        }

        .form-group{
            flex: 1;
            display: flex;
            flex-direction: column;
            margin-bottom: 20px;
        }

        .form-group label{
            color: #fff;
            margin-bottom: 10px;
            font-size: 15px;
            font-weight: 500;
        }

        .form-group input,
        .form-group textarea{
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.15);
            border-radius: 12px;
            padding: 14px;
            color: #fff;
            outline: none;
            font-size: 14px;
            transition: 0.3s;
        }

        .form-group input:focus,
        .form-group textarea:focus{
            border-color: #4caf50;
            box-shadow: 0 0 10px rgba(76,175,80,0.3);
        }

        .button-group{
            display: flex;
            gap: 15px;
            margin-top: 10px;
        }

        .btn-primary{
            background: linear-gradient(135deg, #4caf50, #2ecc71);
            border: none;
            padding: 12px 25px;
            border-radius: 10px;
            color: white;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            transition: 0.3s;
            text-decoration: none;
        }

        .btn-primary:hover{
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(76,175,80,0.3);
        }

        .btn-secondary{
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.1);
            padding: 12px 25px;
            border-radius: 10px;
            color: white;
            text-decoration: none;
            transition: 0.3s;
        }

        .btn-secondary:hover{
            background: rgba(255,255,255,0.15);
        }

        @media(max-width:768px){

            .form-row{
                flex-direction: column;
            }

            .button-group{
                flex-direction: column;
            }

        }

    </style>

</body>
</html>