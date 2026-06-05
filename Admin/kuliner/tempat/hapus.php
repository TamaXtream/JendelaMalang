<?php
session_start();

require_once '../../../src/backend/koneksi.php';
require_once '../../../src/backend/function.php';
requireLogin();

$id = intval($_GET['id'] ?? 0);

$row = $conn->query("
    SELECT gambar FROM kuliner_tempat WHERE id=$id
")->fetch_assoc();

if ($row) {

    if (!empty($row['gambar'])) {
        deleteGambar($row['gambar']);
    }

    $conn->query("DELETE FROM kuliner_tempat WHERE id=$id");

    $_SESSION['flash'] = [
        'type'=>'success',
        'message'=>'Data berhasil dihapus'
    ];
}

header("Location: index.php");
exit;