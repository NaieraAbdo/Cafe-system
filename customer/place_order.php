<?php
session_start();
include '../includes/db_connect.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// جلب كل منتجات المستخدم في الكارت
$cart_query = "SELECT cart.*, products.price FROM cart JOIN products ON cart.product_id = products.id WHERE cart.user_id = $user_id";
$cart_result = mysqli_query($conn, $cart_query);

if(mysqli_num_rows($cart_result) > 0){
    $total_price = 0;
    $cart_items = [];

    while($item = mysqli_fetch_assoc($cart_result)){
        $subtotal = $item['price'] * $item['quantity'];
        $total_price += $subtotal;
        $cart_items[] = $item; // نخزن كل المنتجات
    }

    // إضافة الأوردر العام
    $stmt = $conn->prepare("INSERT INTO orders (user_id, total_price, status, created_at) VALUES (?, ?, 'Pending', NOW())");
    $stmt->bind_param("id", $user_id, $total_price);
    $stmt->execute();
    $order_id = $stmt->insert_id; // رقم الأوردر الجديد
    $stmt->close();

    // إضافة كل المنتجات في order_items
    foreach($cart_items as $item){
        $subtotal = $item['price'] * $item['quantity'];
        $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, subtotal) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiid", $order_id, $item['product_id'], $item['quantity'], $subtotal);
        $stmt->execute();
        $stmt->close();
    }

    // تفريغ الكارت بعد الطلب
    mysqli_query($conn, "DELETE FROM cart WHERE user_id = $user_id");

    header("Location: dashboard.php?order=success");
    exit();
} else {
    echo "Your cart is empty.";
}
?>