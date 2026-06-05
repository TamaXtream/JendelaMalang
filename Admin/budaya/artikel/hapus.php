<?php
session_start();

require_once '../../../src/backend/koneksi.php';
require_once '../../../src/backend/function.php';
requireLogin();

$id = intval($_GET['id'] ?? 0);

$row = $conn->query("
    SELECT *
    FROM budaya_artikel
    WHERE id = $id
    LIMIT 1
")->fetch_assoc();

if (!$row) {

    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'Data tidak ditemukan'
    ];

    header("Location: index.php");
    exit;
}

/* ==========================
   HAPUS GAMBAR
========================== */

if (!empty($row['gambar'])) {

    $file = '../../../src/assets/uploads/' . $row['gambar'];

    if (file_exists($file)) {
        unlink($file);
    }
}

/* ==========================
   HAPUS DATA
========================== */

$stmt = $conn->prepare("
    DELETE FROM budaya_artikel
    WHERE id = ?
");

$stmt->bind_param("i", $id);

if ($stmt->execute()) {

    $_SESSION['flash'] = [
        'type' => 'success',
        'message' => 'Artikel budaya berhasil dihapus'
    ];

} else {

    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'Gagal menghapus artikel'
    ];
}

header("Location: index.php");
exit;