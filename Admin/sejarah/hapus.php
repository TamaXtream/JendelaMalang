<?php
session_start();

require_once '../../src/backend/koneksi.php';
require_once '../../src/backend/function.php';
requireLogin();

$id = intval($_GET['id'] ?? 0);

$row = $conn->query("SELECT * FROM sejarah WHERE id=$id")->fetch_assoc();

if ($row) {
    deleteGambar($row['gambar']);
    $conn->query("DELETE FROM sejarah WHERE id=$id");
}

$_SESSION['flash'] = ['type'=>'success','message'=>'Data berhasil dihapus'];
header("Location: index.php");
exit;