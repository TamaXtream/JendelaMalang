<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: ../pages/landingPage.php");
    exit;
}
?>