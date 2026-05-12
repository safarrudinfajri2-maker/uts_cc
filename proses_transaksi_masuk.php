<?php
include 'koneksi.php';

/* =========================
   HAPUS TRANSAKSI
========================= */

if (isset($_GET['hapus'])) {

    $id = $_GET['hapus'];

    mysqli_query($conn, "
        DELETE FROM transaksi_masuk
        WHERE id_transaksi='$id'
    ");

    header("Location: transaksi-masuk.php");
    exit;
}

/* =========================
   TAMBAH / UPDATE
========================= */

$id_transaksi = $_POST['id_transaksi'] ?? '';

$id_muzakki   = $_POST['id_muzakki'];
$id_jenis     = $_POST['id_jenis'];
$jumlah       = $_POST['jumlah'];
$tanggal      = $_POST['tanggal_bayar'];

/* =========================
   UPDATE
========================= */

if (!empty($id_transaksi)) {

    mysqli_query($conn, "
        UPDATE transaksi_masuk SET
            id_muzakki='$id_muzakki',
            id_jenis='$id_jenis',
            jumlah='$jumlah',
            tanggal_bayar='$tanggal'
        WHERE id_transaksi='$id_transaksi'
    ");

} else {

    /* =========================
       INSERT
    ========================= */

    mysqli_query($conn, "
        INSERT INTO transaksi_masuk
        (id_muzakki, id_jenis, jumlah, tanggal_bayar)

        VALUES
        ('$id_muzakki', '$id_jenis', '$jumlah', '$tanggal')
    ");
}

header("Location: transaksi-masuk.php");
?>