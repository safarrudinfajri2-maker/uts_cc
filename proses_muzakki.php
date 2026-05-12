<?php
include 'koneksi.php';

// Ambil data
$id_muzakki = trim($_POST['id_muzakki']);
$nama       = trim($_POST['nama']);
$alamat     = trim($_POST['alamat']);
$no_hp      = trim($_POST['no_hp']);

// Cek ID sudah ada atau belum
$cek = mysqli_query($conn, "SELECT * FROM muzakki WHERE id_muzakki='$id_muzakki'");

if (mysqli_num_rows($cek) > 0) {

    header("Location: muzakki.php?status=gagal&id=duplikat");
    exit;

}

// Simpan data
$query = mysqli_query($conn, "
    INSERT INTO muzakki (id_muzakki, nama, alamat, no_hp)
    VALUES ('$id_muzakki', '$nama', '$alamat', '$no_hp')
");

if ($query) {

    header("Location: muzakki.php?status=sukses");

} else {

    echo "Gagal menyimpan data";

}
?>