<?php
include 'koneksi.php';

$id_muzakki = $_POST['id_muzakki'];
$nama       = $_POST['nama'];
$alamat     = $_POST['alamat'];
$no_hp      = $_POST['no_hp'];

$query = mysqli_query($conn, "
    UPDATE muzakki SET
        nama='$nama',
        alamat='$alamat',
        no_hp='$no_hp'
    WHERE id_muzakki='$id_muzakki'
");

if ($query) {

    header("Location: muzakki.php");

} else {

    echo "Gagal update data";

}
?>