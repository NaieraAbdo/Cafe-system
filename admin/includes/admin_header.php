<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// **تأكد من مسار db_connect.php**
include __DIR__ . '/../../Includes/db_connect.php';

// حماية الصفحة: تأكد تسجيل دخول الادمين
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'){
    header("Location: ../customer/login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>
<link rel="stylesheet" href="../assets/css/bootstrap.min.css">
<link rel="stylesheet" href="assets/css/admin.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>
<body>