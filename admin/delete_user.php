<?php
session_start();
include '../includes/db_connect.php';

// تأكد تسجيل دخول الأدمن
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'){
    header("Location: ../customer/login.php");
    exit();
}

// جلب ID المستخدم من الـ GET
if(isset($_GET['id'])){
    $user_id_to_delete = intval($_GET['id']);

    // منع الحذف لو هو نفسه الأدمن الحالي
    if($user_id_to_delete == $_SESSION['user_id']){
        $_SESSION['error'] = "You cannot delete your own account!";
        header("Location: users.php");
        exit();
    }

    // حذف المستخدم
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id_to_delete);
    $stmt->execute();
    $stmt->close();

    $_SESSION['success'] = "User deleted successfully!";
    header("Location: users.php");
    exit();
} else {
    $_SESSION['error'] = "Invalid request.";
    header("Location: users.php");
    exit();
}
?>