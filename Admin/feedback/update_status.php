<?php

session_start();

require_once '../../src/backend/koneksi.php';
require_once '../../src/backend/function.php';

requireLogin();

$id = (int)($_GET['id'] ?? 0);

if($id > 0){

    $conn->query("
        UPDATE feedback
        SET status = 'selesai'
        WHERE id = '$id'
    ");

}

header("Location: index.php");
exit;