<?php
session_start();
include "koneksi.php";

// Cek apakah form dikirim
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Ambil data dari form
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Validasi kosong
    if (empty($username) || empty($password)) {

        echo "
        <script>
            alert('Username dan Password wajib diisi!');
            window.location='login.php';
        </script>
        ";
        exit;

    }

    // Query cek username
    $query = "SELECT * FROM admin WHERE username = ?";
    $stmt = mysqli_prepare($conn, $query);

    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    // Cek apakah username ditemukan
    if ($data = mysqli_fetch_assoc($result)) {

        // Verifikasi password hash
        if (password_verify($password, $data['password'])) {

            // Simpan session
            $_SESSION['admin'] = $data['id'];
            $_SESSION['username'] = $data['username'];

            echo "
            <script>
                alert('Login berhasil!');
                window.location='index.php';
            </script>
            ";

        } else {

            echo "
            <script>
                alert('Password salah!');
                window.location='login.php';
            </script>
            ";

        }

    } else {

        echo "
        <script>
            alert('Username tidak ditemukan!');
            window.location='login.php';
        </script>
        ";

    }

} else {

    header("Location: login.php");
    exit;

}
?>