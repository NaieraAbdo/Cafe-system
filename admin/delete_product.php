<?php
session_start();
include '../includes/db_connect.php';
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}
if (!isset($_GET['id'])) { header("Location: dashboard.php"); exit; }
$id = $_GET['id'];
$stmt = $conn->prepare("DELETE FROM products WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->close();
header("Location: dashboard.php");
exit;