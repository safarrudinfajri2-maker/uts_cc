<?php
session_start();
include "koneksi.php";

// Cek apakah form dikirim
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Ambil data
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    // Validasi kosong
    if (empty($username) || empty($password) || empty($confirm_password)) {

        echo "
        <script>
            alert('Semua field wajib diisi!');
            window.location='register.php';
        </script>
        ";
        exit;

    }

    // Cek konfirmasi password
    if ($password != $confirm_password) {

        echo "
        <script>
            alert('Konfirmasi password tidak cocok!');
            window.location='register.php';
        </script>
        ";
        exit;

    }

    // Cek username sudah ada atau belum
    $cek = "SELECT * FROM admin WHERE username = ?";
    $stmt = mysqli_prepare($conn, $cek);

    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {

        echo "
        <script>
            alert('Username sudah digunakan!');
            window.location='register.php';
        </script>
        ";
        exit;

    }

    // Hash password
    $hash_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert ke database
    $query = "INSERT INTO admin (username, password) VALUES (?, ?)";
    $stmt = mysqli_prepare($conn, $query);

    mysqli_stmt_bind_param($stmt, "ss", $username, $hash_password);

    if (mysqli_stmt_execute($stmt)) {

        echo "
        <script>
            alert('Registrasi berhasil!');
            window.location='login.php';
        </script>
        ";

    } else {

        echo "
        <script>
            alert('Registrasi gagal!');
            window.location='register.php';
        </script>
        ";

    }

} else {

    header('Location: register.php');
    exit;

}
?>