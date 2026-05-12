<?php
include 'koneksi.php';

$id_muzakki = $_GET['id_muzakki'];

$query = mysqli_query($conn, "
    DELETE FROM muzakki
    WHERE id_muzakki='$id_muzakki'
");

if ($query) {

    header("Location: muzakki.php");

} else {

    echo "Gagal menghapus data";

}
?>