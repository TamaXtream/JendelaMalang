<?php
session_start();

require_once '../../../src/backend/koneksi.php';
require_once '../../../src/backend/function.php';

requireLogin();

/* =====================
   GET ID
===================== */
$id = intval($_GET['id'] ?? 0);

if ($id <= 0) {

    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'ID tidak valid'
    ];

    header("Location: index.php");
    exit;
}

/* =====================
   AMBIL DATA
===================== */
$stmt = $conn->prepare("
    SELECT *
    FROM budaya_event
    WHERE id = ?
    LIMIT 1
");

$stmt->bind_param("i", $id);
$stmt->execute();

$data = $stmt->get_result()->fetch_assoc();

if (!$data) {

    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'Data tidak ditemukan'
    ];

    header("Location: index.php");
    exit;
}

/* =====================
   HAPUS GAMBAR
===================== */
if (!empty($data['gambar'])) {

    $file = '../../../src/assets/uploads/' . $data['gambar'];

    if (file_exists($file)) {
        unlink($file);
    }
}

/* =====================
   DELETE DATA
===================== */
$stmt = $conn->prepare("
    DELETE FROM budaya_event
    WHERE id = ?
");

$stmt->bind_param("i", $id);

if ($stmt->execute()) {

    $_SESSION['flash'] = [
        'type' => 'success',
        'message' => 'Event berhasil dihapus'
    ];

} else {

    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'Gagal menghapus event'
    ];
}

header("Location: index.php");
exit;