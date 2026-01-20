<?php
session_start();
include '../includes/db_connect.php';

if(!isset($_POST['order_id'], $_POST['new_status'])){
    die("Invalid order id or status");
}

$order_id = (int)$_POST['order_id'];
$new_status = trim($_POST['new_status']);

// تحقق من أن الحالة الجديدة صحيحة
$allowed_statuses = ['Pending', 'Confirmed', 'Canceled', 'Completed'];
if(!in_array($new_status, $allowed_statuses)){
    die("Invalid status value");
}

// تحديث حالة الأوردر في الداتا بيز
$stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
$stmt->bind_param('si', $new_status, $order_id);
if($stmt->execute()){
    // Redirect للصفحة الرئيسية أو نفس الصفحة بعد التحديث
    header("Location: orders.php");
    exit();
} else {
    die("Failed to update status: " . $conn->error);
}
?>