<?php
session_start();
include '../includes/db_connect.php';

// حماية الصفحة: تأكد من تسجيل دخول الأدمن
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'){
    header("Location: ../customer/login.php");
    exit();
}

// جلب آخر 10 أوردرز
$latest_orders = mysqli_query($conn, "
    SELECT orders.id, users.name as user_name, orders.total_price, orders.status, orders.created_at
    FROM orders
    JOIN users ON orders.user_id = users.id
    ORDER BY orders.created_at DESC
    LIMIT 10
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Latest Orders</title>
<link rel="stylesheet" href="../assets/css/bootstrap.min.css">
<style>
body { font-family: Arial, sans-serif; background-color: #f4f4f4; }
.sidebar { width: 220px; height: 100vh; position: fixed; top:0; left:0; background-color: #4b0082; color: white; padding-top: 20px; }
.sidebar a { color: white; display: block; padding: 12px 20px; text-decoration: none; }
.sidebar a:hover { background-color: #6f42c1; }
.main-content { margin-left: 220px; padding: 20px; }
.table th, .table td { vertical-align: middle; text-align: center; }
</style>
</head>
<body>

<div class="sidebar">
    <h3 class="text-center mb-4">Admin Panel</h3>
    <a href="dashboard.php">Dashboard</a>
    <a href="users.php">Users</a>
    <a href="categories.php">Categories</a>
    <a href="items.php">Items</a>
    <a href="add_order.php">Add Order</a>
    <a href="confirm_orders.php">Confirm Orders</a>
    <a href="latest_orders.php">Latest Orders</a>
    <a href="receipts.php">Receipts</a>
    <a href="settings.php">Settings</a>
    <a href="../logout.php">Logout</a>
</div>

<div class="main-content">
    <h2>Latest Orders</h2>
    <table class="table table-bordered bg-white">
        <thead>
            <tr>
                <th>Order ID</th>
                <th>User</th>
                <th>Total Price</th>
                <th>Status</th>
                <th>Created At</th>
            </tr>
        </thead>
        <tbody>
            <?php while($order = mysqli_fetch_assoc($latest_orders)): ?>
                <tr>
                    <td><?= $order['id'] ?></td>
                    <td><?= htmlspecialchars($order['user_name']) ?></td>
                    <td>$<?= $order['total_price'] ?></td>
                    <td><?= $order['status'] ?></td>
                    <td><?= $order['created_at'] ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<script src="../assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>