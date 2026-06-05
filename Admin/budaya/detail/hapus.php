<?php
session_start();

require_once '../../../src/backend/koneksi.php';
require_once '../../../src/backend/function.php';

requireLogin();

/* ==========================
   AMBIL ID
========================== */
$id = intval($_GET['id'] ?? 0);

if ($id <= 0) {
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'ID tidak valid'
    ];
    header("Location: index.php");
    exit;
}

/* ==========================
   AMBIL DATA
========================== */
$stmt = $conn->prepare("
    SELECT *
    FROM budaya_detail
    WHERE id = ?
    LIMIT 1
");

$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if (!$row) {
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'Data tidak ditemukan'
    ];
    header("Location: index.php");
    exit;
}

/* ==========================
   FUNGSI HAPUS FILE GAMBAR
========================== */
function deleteFile($filename)
{
    if (!empty($filename)) {
        $filePath = '../../../src/assets/uploads/' . $filename;

        if (file_exists($filePath)) {
            unlink($filePath);
        }
    }
}

/* ==========================
   HAPUS SEMUA GAMBAR
========================== */
deleteFile($row['gambar']);
deleteFile($row['gallery1']);
deleteFile($row['gallery2']);
deleteFile($row['gallery3']);

/* ==========================
   HAPUS DATA DATABASE
========================== */
$stmt = $conn->prepare("
    DELETE FROM budaya_detail
    WHERE id = ?
");

$stmt->bind_param("i", $id);

if ($stmt->execute()) {

    $_SESSION['flash'] = [
        'type' => 'success',
        'message' => 'Data budaya berhasil dihapus'
    ];

} else {

    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'Gagal menghapus data'
    ];
}

header("Location: index.php");
exit;