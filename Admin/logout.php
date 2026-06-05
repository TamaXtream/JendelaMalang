<?php

session_start();

/* Hapus semua session */
$_SESSION = [];

/* Hancurkan session */
session_destroy();

/* Hapus cookie session jika ada */
if (ini_get("session.use_cookies")) {

    $params = session_get_cookie_params();

    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

/* Kembali ke halaman login */
header("Location: ../src/pages/landingPage.php");
exit;