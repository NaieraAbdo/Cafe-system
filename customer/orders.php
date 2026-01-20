<?php
session_start();
include '../includes/db_connect.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_name = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'Guest';

// جلب عدد العناصر في الكارت
$cart_count_query = "SELECT SUM(quantity) as total_items FROM cart WHERE user_id = $user_id";
$cart_result = mysqli_query($conn, $cart_count_query);
$cart_count = 0;
if($row = mysqli_fetch_assoc($cart_result)){
    $cart_count = $row['total_items'] ?? 0;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Orders</title>
<link rel="stylesheet" href="../assets/css/bootstrap.min.css">
<style>
body {
    font-family: Arial, sans-serif;
    background-color: #f8f9fa;
    margin: 0;
    padding: 0;
}
.navbar {
    background-color: #4b0082;
}
.navbar a { color: white !important; }
.navbar .welcome { color: white; margin-right: 15px; font-weight: bold; }
.navbar .cart-icon {
    position: relative; margin-left: 10px; color: white; font-size: 20px;
}
.navbar .cart-icon span {
    position: absolute; top: -8px; right: -10px; background: red; color: white;
    border-radius: 50%; padding: 2px 6px; font-size: 12px;
}
.card { margin-bottom: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
.filter-card input { margin-right: 10px; }
.items-container {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 10px;
}
.item-card {
    background: #fff;
    border: 1px solid #ddd;
    padding: 10px;
    width: calc(33.33% - 10px); /* 3 كروت في الصف */
    border-radius: 5px;
    text-align: center;
    box-shadow: 0 1px 4px rgba(0,0,0,0.1);
}
.btn-cancel { background-color: #dc3545; color: white; font-size: 12px; padding: 2px 6px; }

.orders-title {
    text-align: center;
    margin: 30px 0 20px 0;
    font-size: 28px;
    font-weight: bold;
}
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
        <li class="nav-item"><a href="#our-menu" class="nav-link">Menu</a></li>
        <li class="nav-item"><a href="orders.php" class="nav-link">My Orders</a></li>
        <li class="nav-item welcome">Welcome <?= htmlspecialchars($user_name) ?></li>
        <li class="nav-item"><a href="../logout.php" class="nav-link">Logout</a></li>
        <li class="nav-item">
            <a href="cart.php" class="nav-link cart-icon">
                🛒
                <?php if($cart_count > 0) echo "<span>$cart_count</span>"; ?>
            </a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container">

    <!-- Page Title -->
    <div class="orders-title">My Orders</div>

    <!-- Filter Card -->
    <div class="card filter-card p-3">
        <form method="GET" class="d-flex align-items-end">
            <div class="me-2">
                <label>From Date:</label>
                <input type="date" name="from_date" class="form-control" value="<?= $_GET['from_date'] ?? '' ?>">
            </div>
            <div class="me-2">
                <label>To Date:</label>
                <input type="date" name="to_date" class="form-control" value="<?= $_GET['to_date'] ?? '' ?>">
            </div>
            <div>
                <button type="submit" class="btn btn-primary">Filter</button>
            </div>
        </form>
    </div>

    <!-- Orders List -->
    <?php
    $from_date = $_GET['from_date'] ?? '';
    $to_date = $_GET['to_date'] ?? '';

    $query = "SELECT * FROM orders WHERE user_id = $user_id";
    if($from_date) $query .= " AND DATE(created_at) >= '$from_date'";
    if($to_date) $query .= " AND DATE(created_at) <= '$to_date'";
    $query .= " ORDER BY created_at DESC";

    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) > 0){
        while($order = mysqli_fetch_assoc($result)){
            $order_id = $order['id'];
            $items_query = "SELECT * FROM order_items WHERE order_id = $order_id";
            $items_result = mysqli_query($conn, $items_query);
    ?>
        <div class="card p-3">
            <div class="d-flex justify-content-between">
                <div>
                    <strong>Order ID:</strong> <?= $order['id'] ?><br>
                    <strong>Date:</strong> <?= $order['created_at'] ?><br>
                    <strong>Status:</strong> <?= $order['status'] ?>
                </div>
                <div>
                    <a href="order_details.php?order_id=<?= $order['id'] ?>" class="btn btn-info btn-sm">View Details</a>
                    <?php if($order['status'] == 'Pending'): ?>
                        <a href="cancel_order.php?order_id=<?= $order['id'] ?>" class="btn btn-cancel btn-sm">Cancel</a>
                    <?php endif; ?>
                </div>
            </div>
            <hr>
            <div>
                <strong>Items Ordered:</strong>
                <div class="items-container">
                <?php if(mysqli_num_rows($items_result) > 0): ?>
                    <?php while($item = mysqli_fetch_assoc($items_result)): ?>
                        <div class="item-card">
                            <?= isset($item['product_name']) ? htmlspecialchars($item['product_name']) : 'Unnamed' ?><br>
                            <?= isset($item['category']) ? htmlspecialchars($item['category']) : 'N/A' ?><br>
                            $<?= isset($item['total_price']) ? $item['total_price'] : '0.00' ?>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p>No items found.</p>
                <?php endif; ?>
                </div>
            </div>
        </div>
    <?php
        }
    } else {
        echo '<p class="text-center mt-3">You have no orders yet.</p>';
    }
    ?>

</div>

<script src="../assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>