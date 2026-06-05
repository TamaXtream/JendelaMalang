<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include '../backend/koneksi.php';

$email = $_POST['email'];
$password = $_POST['password'];

$query = mysqli_query(
    $conn,
    "SELECT * FROM users
    WHERE email='$email'"
);

$data = mysqli_fetch_assoc($query);


// cek email
if ($data) {
    if (
        password_verify(
            $password,
            $data['password']
        )
    ) {
        $_SESSION['id'] = $data['id'];
        $_SESSION['nama'] = $data['nama_lengkap'];
        $_SESSION['level'] = $data['level'];

        if ($data['level'] == 'admin') {
            header("Location: ../../Admin/dashboard.php");
        } else {
            header("Location: ../pages/landingPage.php");
        }

    } else {
        echo "Password salah";
    }

} else {
    echo "Email tidak ditemukan";
}
?>