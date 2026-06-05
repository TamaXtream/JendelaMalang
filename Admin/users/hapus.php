<?php

session_start();

require_once '../../src/backend/koneksi.php';
require_once '../../src/backend/function.php';

requireLogin();

$id = (int)($_GET['id'] ?? 0);

$user = $conn->query("
    SELECT *
    FROM users
    WHERE id='$id'
")->fetch_assoc();

if($user){

    if($user['level'] != 'admin'){

        $conn->query("
            DELETE FROM users
            WHERE id='$id'
        ");

    }

}

header("Location: index.php");
exit;