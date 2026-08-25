<?php
require_once __DIR__ . '/../config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login");
    exit;
}

$id = $_GET['id'] ?? null;

if ($id !== null) {
    $sql = "DELETE FROM employees WHERE id = '$id'";
    mysqli_query($conn, $sql);
}

header("Location: create.php");
exit;
