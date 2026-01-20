<?php
session_start();
include '../includes/db_connect.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if(isset($_POST['cart_id'])){
    $cart_id = $_POST['cart_id'];

    // نتأكد أن المنتج في السلة تابع للمستخدم
    $stmt = $conn->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $cart_id, $user_id);
    $stmt->execute();
    $stmt->close();
}

// بعد الحذف ارجع للcart.php
header("Location: cart.php");
exit();
?>