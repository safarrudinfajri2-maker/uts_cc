<?php
include 'koneksi.php';

$id_mustahik = $_POST['id_mustahik'];
$nama        = $_POST['nama'];
$alamat      = $_POST['alamat'];
$no_hp       = $_POST['no_hp'];
$kategori    = $_POST['kategori'];

$query = mysqli_query($conn, "
    UPDATE mustahik SET
        nama='$nama',
        alamat='$alamat',
        no_hp='$no_hp',
        kategori='$kategori'
    WHERE id_mustahik='$id_mustahik'
");

if ($query) {

    echo "
    <script>
        alert('Data berhasil diupdate!');
        window.location='mustahik.php';
    </script>
    ";

} else {

    echo "Gagal update data";

}
?>