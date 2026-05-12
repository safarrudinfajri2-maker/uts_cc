<?php
include 'koneksi.php';

/* =========================
   TAMBAH PENYALURAN
========================= */

$id_mustahik    = $_POST['id_mustahik'];
$id_jenis       = $_POST['id_jenis'];
$nominal        = $_POST['nominal'];
$tanggal_keluar = $_POST['tanggal_keluar'];
$petugas        = $_POST['petugas'];

$query = mysqli_query($conn, "
    INSERT INTO transaksi_keluar
    (
        id_mustahik,
        id_jenis,
        nominal,
        tanggal_keluar,
        petugas
    )

    VALUES
    (
        '$id_mustahik',
        '$id_jenis',
        '$nominal',
        '$tanggal_keluar',
        '$petugas'
    )
");

if ($query) {

    header("Location: transaksi-keluar.php");

} else {

    echo "Gagal menyimpan transaksi keluar";

}
?>