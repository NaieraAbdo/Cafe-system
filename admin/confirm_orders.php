<?php
session_start();
include '../includes/db_connect.php';

// Page protection: make sure admin is logged in
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'){
    header("Location: ../customer/login.php");
    exit();
}

// If Confirm button clicked
if(isset($_GET['confirm_id'])){
    $confirm_id = intval($_GET['confirm_id']);

    // Update order status to Confirmed
    $update = mysqli_query($conn, "UPDATE orders SET status='Confirmed' WHERE id=$confirm_id");

    if($update){
        // Redirect back to Confirm Orders page
        header("Location: confirm_orders.php");
        exit();
    } else {
        echo "<script>alert('Error confirming the order')</script>";
    }
}

// Get all pending orders
$pending_orders = mysqli_query($conn, "SELECT orders.id, users.name AS user_name, orders.total_price, orders.created_at
                                      FROM orders 
                                      JOIN users ON orders.user_id = users.id 
                                      WHERE orders.status='Pending' 
                                      ORDER BY orders.created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Confirm Orders</title>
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

<!-- Sidebar -->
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
    <a href="../logout.php" class="btn btn-danger">Logout</a>
</div>

<!-- Main Content -->
<div class="main-content">
    <h2>Confirm Orders</h2>

    <?php if(mysqli_num_rows($pending_orders) > 0): ?>
        <table class="table table-bordered bg-white">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>User</th>
                    <th>Total Price</th>
                    <th>Created At</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while($order = mysqli_fetch_assoc($pending_orders)): ?>
                    <tr>
                        <td><?= $order['id'] ?></td>
                        <td><?= htmlspecialchars($order['user_name']) ?></td>
                        <td>$<?= $order['total_price'] ?></td>
                        <td><?= $order['created_at'] ?></td>
                        <td>
                            <a href="confirm_orders.php?confirm_id=<?= $order['id'] ?>" 
                               class="btn btn-success btn-sm" 
                               onclick="return confirm('Are you sure you want to confirm this order?')">Confirm</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No pending orders at the moment.</p>
    <?php endif; ?>
</div>

<script src="../assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>