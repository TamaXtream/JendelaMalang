<?php

include 'koneksi.php';

$rating = $_POST['rating'];
$nama = $_POST['nama'];
$email = $_POST['email'];
$kategori = $_POST['kategori'];
$pesan = $_POST['pesan'];
$anonim = isset($_POST['anonim']) ? 1 : 0;

if(empty($pesan)){
    die("Pesan wajib diisi");
}

if($anonim){
    $nama = "Anonim";
}

$query = mysqli_query(
    $conn,
    "INSERT INTO feedback
    (rating, nama, email, kategori, pesan, anonim)
    VALUES
    ('$rating','$nama','$email','$kategori','$pesan','$anonim')"
);

if($query){

    echo "success";

} else {

    echo mysqli_error($conn);

}