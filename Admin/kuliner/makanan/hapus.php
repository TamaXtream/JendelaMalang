<?php
require_once '../../../src/backend/koneksi.php';

$id = $_GET['id'];

$conn->query("DELETE FROM kuliner_makanan WHERE id=$id");

header("Location: index.php");