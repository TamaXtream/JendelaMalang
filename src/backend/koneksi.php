<?php
date_default_timezone_set('Asia/Jakarta');

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'jendela_malang');

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

function redirect($url) {
    header("Location: $url");
    exit;
}

function sanitize($conn, $str) {
    return $conn->real_escape_string(trim($str));
}

function isLoggedIn() {
    return isset($_SESSION['id']) && !empty($_SESSION['id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        redirect(BASE_URL . 'index.php');
    }
}

function formatDate($date) {
    if (!$date) return '-';
    return date('d M Y', strtotime($date));
}

function formatDateTime($date) {
    if (!$date) return '-';
    return date('d M Y H:i', strtotime($date));
}

function timeAgo($datetime)
{
    if (!$datetime) {
        return '-';
    }

    $timestamp = strtotime($datetime);

    if (!$timestamp) {
        return '-';
    }

    $diff = time() - $timestamp;

    if ($diff < 0) {
        return 'Baru saja';
    }

    if ($diff < 60) {
        return $diff . ' detik lalu';
    }

    if ($diff < 3600) {
        return floor($diff / 60) . ' menit lalu';
    }

    if ($diff < 86400) {
        return floor($diff / 3600) . ' jam lalu';
    }

    if ($diff < 604800) {
        return floor($diff / 86400) . ' hari lalu';
    }

    if ($diff < 2592000) {
        return floor($diff / 604800) . ' minggu lalu';
    }

    return formatDate($datetime);
}

define('BASE_URL', 'http://localhost:8080/PJBL%20smt%202/');
define('UPLOAD_DIR', __DIR__ . '/../assets/uploads/');
define('UPLOAD_URL', BASE_URL . 'src/assets/uploads/');
define('MAX_FILE_SIZE', 2 * 1024 * 1024);
define('ALLOWED_TYPES', ['image/jpeg', 'image/jpg', 'image/png', 'image/webp']);