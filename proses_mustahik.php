<?php
include 'koneksi.php';

// Ambil data
$id_mustahik = trim($_POST['id_mustahik']);
$nama        = trim($_POST['nama']);
$alamat      = trim($_POST['alamat']);
$no_hp       = trim($_POST['no_hp']);
$kategori    = trim($_POST['kategori']);

// Cek ID sudah ada atau belum
$cek = mysqli_query($conn, "
    SELECT * FROM mustahik
    WHERE id_mustahik='$id_mustahik'
");

if (mysqli_num_rows($cek) > 0) {

    echo "
    <script>
        alert('ID Mustahik sudah digunakan!');
        window.location='mustahik.php';
    </script>
    ";

    exit;
}

// Simpan data
$query = mysqli_query($conn, "
    INSERT INTO mustahik
    (id_mustahik, nama, no_hp, alamat, kategori)
    VALUES
    ('$id_mustahik', '$nama', '$no_hp', '$alamat', '$kategori')
");

if ($query) {

    echo "
    <script>
        alert('Data berhasil ditambahkan!');
        window.location='mustahik.php';
    </script>
    ";

} else {

    echo "
    <script>
        alert('Gagal menyimpan data!');
        window.location='mustahik.php';
    </script>
    ";

}
?>