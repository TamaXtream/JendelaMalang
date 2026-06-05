<?php

include '../backend/koneksi.php';

$nama = $_POST['nama'];
$email = $_POST['email'];
$password = $_POST['password'];
$confirm = $_POST['confirm'];


// cek password sama
if ($password != $confirm) {
    echo "Password tidak sama";
    exit;
}

// hash password
$passwordHash = password_hash(
    $password,
    PASSWORD_DEFAULT
);

// default level user
$level = "user";

// simpan database
$query = mysqli_query(
    $conn,
    "INSERT INTO users
    (nama_lengkap, email, password, level)
    
    VALUES
    ('$nama','$email','$passwordHash','$level')"
);

if ($query) {
    header("Location: ../pages/landingPage.php");
} else {
    echo "Gagal register";
}
?>