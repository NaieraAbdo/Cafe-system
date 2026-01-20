<?php
session_start();
include '../includes/db_connect.php';

// منع الوصول بدون login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Our Menu</title>
<link rel="stylesheet" href="../assets/css/bootstrap.min.css">
<style>
body {
    background-color: #f8f9fa;
    font-family: Arial, sans-serif;
}
.menu-header {
    text-align: center;
    margin: 40px 0 20px 0;
}
.product-card {
    border: 1px solid #ddd;
    border-radius: 10px;
    overflow: hidden;
    text-align: center;
    background: white;
    margin-bottom: 20px;
}
.product-card img {
    width: 100%;
    height: 200px;
    object-fit: cover;
}
.product-card .card-body {
    padding: 15px;
}
.product-card h5 {
    font-size: 1.2rem;
    margin-bottom: 10px;
}
.product-card p {
    font-size: 0.9rem;
    color: #555;
}
.product-card .price {
    font-weight: bold;
    margin-top: 10px;
    color: #6f42c1;
}
</style>
</head>
<body>

<div class="container">
    <h1 class="menu-header">Our Menu</h1>

    <!-- Tabs -->
    <ul class="nav nav-tabs justify-content-center mb-4" id="menuTabs" role="tablist">
        <?php
        $categories = ['All','Hot Drinks','Fresh Drinks','Sweets','Cold Drinks','Smoothie Drinks','Sodas'];
        foreach($categories as $index => $cat){
            $active = $index === 0 ? 'active' : '';
            $cat_id = strtolower(str_replace(' ','_',$cat));
            echo "<li class='nav-item' role='presentation'>
                    <button class='nav-link $active' id='{$cat_id}-tab' data-bs-toggle='tab' data-bs-target='#$cat_id' type='button' role='tab'>$cat</button>
                  </li>";
        }
        ?>
    </ul>

    <!-- Tab Contents -->
    <div class="tab-content">
        <?php
        foreach($categories as $index => $cat){
            $active = $index === 0 ? 'show active' : '';
            $cat_id = strtolower(str_replace(' ','_',$cat));

            echo "<div class='tab-pane fade $active' id='$cat_id' role='tabpanel'> <div class='row'>";
            
            if($cat === 'All'){
                $query = "SELECT * FROM products ORDER BY id DESC";
            } else {
                $query = "SELECT * FROM products WHERE category = '$cat' ORDER BY id DESC";
            }
            $result = mysqli_query($conn, $query);
            if(mysqli_num_rows($result) > 0){
                while($product = mysqli_fetch_assoc($result)){
                    echo "<div class='col-md-4'>
                            <div class='product-card'>
                                <img src='../uploads/{$product['image']}' alt='{$product['name']}'>
                                <div class='card-body'>
                                    <h5>{$product['name']}</h5>
                                    <p>{$product['description']}</p>
                                    <div class='price'>\${$product['price']}</div>
                                </div>
                            </div>
                          </div>";
                }
            } else {
                echo "<p class='text-center'>No products found in this category.</p>";
            }
            
            echo "</div> </div>";
        }
        ?>
    </div>
</div>

<script src="../assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>