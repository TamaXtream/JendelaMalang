<?php
session_start();
require_once '../../../src/backend/koneksi.php';
require_once '../../../src/backend/function.php';
requireLogin();

$id = intval($_GET['id'] ?? 0);
$row = $conn->query("SELECT * FROM wisata_detail WHERE id = $id LIMIT 1")->fetch_assoc();

if (!$row) {
    $_SESSION['flash'] = ['type' => 'error', 'message' => 'Data tidak ditemukan'];
    redirect('index.php');
}

deleteGambar($row['gambar']);
$conn->query("DELETE FROM wisata_detail WHERE id = $id");

$_SESSION['flash'] = ['type' => 'success', 'message' => 'Wisata berhasil dihapus'];
redirect('index.php');