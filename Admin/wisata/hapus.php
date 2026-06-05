<?php
session_start();

require_once '../../src/backend/koneksi.php';
require_once '../../src/backend/function.php';

requireLogin();

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = (int) $_GET['id'];

$uploadDir = "../../uploads/gallery/";

// Ambil data gambar
$query = $conn->query("
    SELECT gambar
    FROM wisata_galeri
    WHERE id = $id
");

$data = $query->fetch_assoc();

if ($data) {

    // Hapus file fisik
    if (!empty($data['gambar'])) {

        $file = $uploadDir . $data['gambar'];

        if (file_exists($file)) {
            unlink($file);
        }
    }

    // Hapus data database
    $conn->query("
        DELETE FROM wisata_galeri
        WHERE id = $id
    ");
}

header("Location: index.php");
exit;
?>