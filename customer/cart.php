<?php
session_start();
include '../includes/db_connect.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Cart</title>
<link rel="stylesheet" href="../assets/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<style>
html, body {
    height: 100%;
    margin: 0;
    font-family: Arial, sans-serif;
    background-color: #f8f9fa;
    display: flex;
    flex-direction: column;
}

/* NAVBAR */
.navbar {
    background-color: black !important;
    padding: 12px 0;
}
.navbar a {
    color: white !important;
    font-weight: normal !important;
}

/* CART CONTAINER */
.container.cart-table {
    flex: 1;
    margin-top: 100px;
    margin-bottom: 50px;
    display: flex;
    justify-content: center;
}

/* MAIN CART CARD */
.main-cart-card {
    background: white;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    width: 90%;
    max-width: 1000px;
    padding: 25px;
}

/* CART HEADER */
.main-cart-card h2 {
    text-align: center;
    margin-bottom: 30px;
}

/* PRODUCT CARD */
.cart-card {
    background: #fefefe;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    padding: 15px;
    transition: transform 0.2s;
}
.cart-card:hover {
    transform: translateY(-3px);
}
.cart-card img {
    width: 100px;
    height: 100px;
    object-fit: cover;
    border-radius: 8px;
    margin-right: 15px;
}
.cart-card .product-info {
    flex: 1;
}
.cart-card h5 {
    margin: 0;
    font-weight: bold;
}
.cart-card p.price, .cart-card p.total {
    margin: 5px 0;
    color: #4b0082;
    font-weight: 600;
}

/* BUTTONS */
.cart-card .btn-group {
    display: flex;
    gap: 10px; /* الزرين جنب بعض */
}
.cart-card .btn-group button {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 5px; /* المسافة بين الأيقونة والكلمة */
    padding: 8px 12px;
    min-width: 120px;
}

/* FOOTER */
.footer {
    background: black;
    color: white;
    padding: 40px 20px;
    text-align: center;
    margin-top: auto;
}
.footer p {
    margin: 0;
    line-height: 1.7;
}
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg fixed-top">
  <div class="container">
    <a class="navbar-brand" href="dashboard.php">Cafe</a>
    <button class="navbar-toggler text-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav align-items-center">
        <li class="nav-item"><a href="dashboard.php" class="nav-link">Home</a></li>
        <li class="nav-item"><a href="#our-menu" class="nav-link">Menu</a></li>
        <li class="nav-item"><a href="../logout.php" class="nav-link">Logout</a></li>
        <li class="nav-item position-relative ms-3">
            <a href="cart.php" class="nav-link">
                <i class="bi bi-cart3" style="font-size: 1.4rem; color: white;"></i>
                <span id="cart-count" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">0</span>
            </a>
        </li>
      </ul>
    </div>
  </div>
</nav>





<!-- CART CONTENT -->
<div class="container cart-table">
    <div class="main-cart-card">
        <h2>My Cart</h2>

        <?php
        $query = "SELECT cart.id as cart_id, products.name, products.price, products.image, cart.quantity 
                  FROM cart 
                  JOIN products ON cart.product_id = products.id 
                  WHERE cart.user_id = $user_id";
        $result = mysqli_query($conn, $query);

        if(mysqli_num_rows($result) > 0){
            $total = 0;
            while($item = mysqli_fetch_assoc($result)){
                $subtotal = $item['price'] * $item['quantity'];
                $total += $subtotal;
                ?>
                <div class="cart-card">
                    <img src="../uploads/<?= $item['image'] ?>" alt="<?= $item['name'] ?>">
                    <div class="product-info">
                        <h5><?= $item['name'] ?></h5>
                        <p class="price">$<?= $item['price'] ?> x <?= $item['quantity'] ?></p>
                        <p class="total">Subtotal: $<?= $subtotal ?></p>
                    </div>
                    <div class="btn-group">
                        <form method="POST" action="place_order.php">
                            <input type="hidden" name="cart_id" value="<?= $item['cart_id'] ?>">
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-bag-check"></i> Place Order
                            </button>
                        </form>
                        <form method="POST" action="remove_from_cart.php">
                            <input type="hidden" name="cart_id" value="<?= $item['cart_id'] ?>">
                            <button type="submit" class="btn btn-danger">
                                <i class="bi bi-trash"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>
                <?php
            }
        } else {
            echo '<p class="text-center">Your cart is empty.</p>';
        }
        ?>
        <div class="text-center mt-3">
            <h4>Total: $<?= isset($total) ? $total : '0' ?></h4>
        </div>
    </div>
</div>

<!-- FOOTER -->
<div class="footer">
    <p>©️ 2025 Feane Cafe. All Rights Reserved</p>
    <p>Contact Us | About Us | Privacy Policy</p>
</div>

<script src="../assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>