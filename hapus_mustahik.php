<?php
include 'koneksi.php';

$id_mustahik = $_GET['id_mustahik'];

$query = mysqli_query($conn, "
    DELETE FROM mustahik
    WHERE id_mustahik='$id_mustahik'
");

if ($query) {

    header("Location: mustahik.php");

} else {

    echo "Gagal menghapus data";

}
?>