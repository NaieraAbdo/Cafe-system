


<?php
session_start();
include '../includes/db_connect.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_name = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'Guest';
$user_image = isset($_SESSION['user_image']) ? $_SESSION['user_image'] : 'default.png';

// جلب order_id من URL
if(!isset($_GET['order_id'])){
    die("Order ID is missing.");
}
$order_id = intval($_GET['order_id']);

// جلب الأوردر والتحقق من الملكية
$order_query = "SELECT * FROM orders WHERE id = $order_id AND user_id = $user_id";
$order_result = mysqli_query($conn, $order_query);
if(mysqli_num_rows($order_result) == 0){
    die("Order not found or you don't have permission to view it.");
}
$order = mysqli_fetch_assoc($order_result);

// جلب منتجات الأوردر
$items_query = "SELECT oi.*, p.name, p.image, p.price 
                FROM order_items oi 
                JOIN products p ON oi.product_id = p.id 
                WHERE oi.order_id = $order_id";
$items_result = mysqli_query($conn, $items_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Order Details #<?= $order_id ?></title>
<link rel="stylesheet" href="../assets/css/bootstrap.min.css">
<style>
body { font-family: Arial, sans-serif; background-color: #f8f9fa; margin: 0; padding: 0; }
.navbar { background-color: #4b0082; }
.navbar a { color: white !important; }
.profile-img { width: 40px; height: 40px; border-radius: 50%; object-fit: cover; margin-right: 10px; }
.table th, .table td { vertical-align: middle; text-align: center; }
.status { padding: 5px 10px; border-radius: 5px; color: white; font-weight: bold; }
.status.Pending { background-color: #f0ad4e; }
.status.Completed { background-color: #5cb85c; }
.status.Cancelled { background-color: #d9534f; }
.back-btn { margin-top: 20px; }
.product-img { width: 60px; height: 60px; object-fit: cover; border-radius: 5px; }
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="dashboard.php">Mocha</a>
    <div class="collapse navbar-collapse justify-content-end">
      <ul class="navbar-nav align-items-center">
        <li class="nav-item"><a href="dashboard.php" class="nav-link">Home</a></li>
        <li class="nav-item"><a href="orders.php" class="nav-link">My Orders</a></li>
        <li class="nav-item d-flex align-items-center">
            <img src="../uploads/<?= htmlspecialchars($user_image) ?>" alt="Profile" class="profile-img">
            <span class="nav-link"><?= htmlspecialchars($user_name) ?></span>
        </li>
        <li class="nav-item"><a href="../logout.php" class="nav-link">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container my-5">
    <h2 class="text-center mb-4">Order Details #<?= $order_id ?></h2>
    <p class="text-center">
        Status: <span class="status <?= $order['status'] ?>"><?= $order['status'] ?></span> | 
        Created At: <?= $order['created_at'] ?>
    </p>

    <?php if(mysqli_num_rows($items_result) > 0): ?>
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Image</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $total = 0;
                while($item = mysqli_fetch_assoc($items_result)): 
                    $subtotal = $item['price'] * $item['quantity'];
                    $total += $subtotal;
                ?>
                <tr>
                    <td><?= htmlspecialchars($item['name']) ?></td>
                    <td><img src="../uploads/<?= $item['image'] ?>" class="product-img" alt="<?= $item['name'] ?>"></td>
                    <td>$<?= $item['price'] ?></td>
                    <td><?= $item['quantity'] ?></td>
                    <td>$<?= $subtotal ?></td>
                </tr>
                <?php endwhile; ?>
                
                <tr>
    <td colspan="3" class="text-center fw-bold">Total:</td>
    <td class="fw-bold" colspan="2">$<?= $total ?></td>
</tr>
            </tbody>
        </table>
        <div class="text-center back-btn">
            <a href="orders.php" class="btn btn-secondary">Back to My Orders</a>
        </div>
    <?php else: ?>
        <p class="text-center">No items found in this order.</p>
    <?php endif; ?>
</div>

<script src="../assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>