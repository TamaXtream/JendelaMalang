<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');

require_once 'koneksi.php';

$q = $_GET['q'] ?? '';

if (strlen($q) < 2) {
    echo json_encode([]);
    exit;
}

$keyword = "%$q%";
$data = [];

/* ================= WISATA ================= */
$sql = "SELECT id, nama FROM wisata_detail WHERE nama LIKE ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $keyword);
$stmt->execute();
$res = $stmt->get_result();

while ($row = $res->fetch_assoc()) {
    $data[] = [
        "nama" => $row['nama'],
        "slug" => $row['id'], // pakai id sebagai pengganti slug
        "tipe" => "wisata"
    ];
}

/* ================= BUDAYA ================= */
$sql = "SELECT id, nama FROM budaya_artikel WHERE nama LIKE ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $keyword);
$stmt->execute();
$res = $stmt->get_result();

while ($row = $res->fetch_assoc()) {
    $data[] = [
        "nama" => $row['nama'],
        "slug" => $row['id'],
        "tipe" => "budaya"
    ];
}

/* ================= KULINER MAKANAN ================= */
$sql = "SELECT id, nama FROM kuliner_makanan WHERE nama LIKE ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $keyword);
$stmt->execute();
$res = $stmt->get_result();

while ($row = $res->fetch_assoc()) {
    $data[] = [
        "nama" => $row['nama'],
        "slug" => $row['id'],
        "tipe" => "kuliner_makanan"
    ];
}

/* ================= KULINER TEMPAT ================= */
$sql = "SELECT id, nama FROM kuliner_tempat WHERE nama LIKE ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $keyword);
$stmt->execute();
$res = $stmt->get_result();

while ($row = $res->fetch_assoc()) {
    $data[] = [
        "nama" => $row['nama'],
        "slug" => $row['id'],
        "tipe" => "kuliner_tempat"
    ];
}

/* ================= SEJARAH ================= */
$sql = "SELECT id, judul FROM sejarah WHERE judul LIKE ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $keyword);
$stmt->execute();
$res = $stmt->get_result();

while ($row = $res->fetch_assoc()) {
    $data[] = [
        "nama" => $row['judul'],
        "slug" => $row['id'],
        "tipe" => "sejarah"
    ];
}

echo json_encode($data);