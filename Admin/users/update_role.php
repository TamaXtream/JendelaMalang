<?php

session_start();

require_once '../../src/backend/koneksi.php';
require_once '../../src/backend/function.php';

requireLogin();

$id = (int)($_POST['id'] ?? 0);
$level = $_POST['level'] ?? '';

if(
    $id > 0 &&
    in_array($level, ['admin', 'user'])
){

    if(
        isset($_SESSION['user_id']) &&
        $_SESSION['user_id'] == $id &&
        $level == 'user'
    ){
        die('Anda tidak dapat mengubah role akun sendiri.');
    }

    $conn->query("
        UPDATE users
        SET level='$level'
        WHERE id='$id'
    ");

}

header("Location: detail.php?id=".$id);
exit;