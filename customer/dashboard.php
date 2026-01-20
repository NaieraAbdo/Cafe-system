<?php
session_start();

// منع الوصول بدون login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

include '../includes/db_connect.php';

// جلب بيانات المستخدم من session
$user_id = $_SESSION['user_id'];
$user_name = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'Guest';
$user_image = isset($_SESSION['user_image']) ? $_SESSION['user_image'] : 'default.png';

// جلب عدد المنتجات في السلة
$cart_count_query = mysqli_query($conn, "SELECT COUNT(*) AS total FROM cart WHERE user_id='$user_id'");
$cart_count = mysqli_fetch_assoc($cart_count_query)['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Cafeteria Dashboard</title>
<link rel="stylesheet" href="../assets/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<style>
/* الكل */
body {
    margin: 0;
    padding: 0;
    font-family: Arial, sans-serif;
    background-color: #f8f9fa;
}

/* Navbar أسود */
.navbar {
    background-color: #000 !important;
}
.navbar a, .nav-link {
    color: white !important;
    font-weight: normal; /* عادي */
}
.profile-img {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    object-fit: cover;
    margin-right: 8px;
}

/* Hero Section */
.hero-section {
    margin-top: 0 !important;
    padding-top: 0 !important;
    background: url('../assets/images/Coffeeshop.jpg') no-repeat center center/cover;
    height: 90vh; /* أكبر من قبل */
    display: flex;
    justify-content: center;
    align-items: center;
    flex-direction: column;
    color: white;
    text-align: center;
    position: relative;
}
.hero-section::after {
    content: '';
    position: absolute;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(0,0,0,0.5);
}
.hero-section h1, .hero-section p, .hero-section a {
    position: relative;
    z-index: 2;
}
.hero-section h1 { font-size: 3rem; margin-bottom: 15px; }
.hero-section p { font-size: 1.2rem; margin-bottom: 25px; }
.hero-section a {
    background: black;
    color: white;
    padding: 12px 25px;
    border-radius: 30px;
    text-decoration: none;
    transition: background 0.3s;
}
.hero-section a:hover { background: black; }

/* كارد المنتج */
.menu-item .card {
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: space-between; 
}
.menu-item .card-img-top {
    width: 100%;
    height: 250px;
    object-fit: cover;
}
.menu-item .card-body {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

/* أزرار التصنيفات */
.filter-btn {
    margin: 2px;
}

/* Orders */
.orders {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    justify-content: center;
    margin-bottom: 50px;
}
.order-card {
    width: 250px;
    border: 1px solid #ddd;
    border-radius: 10px;
    overflow: hidden;
    background: white;
    text-align: center;
}
.order-card img {
    width: 100%;
    height: 200px;
    object-fit: cover;
}
.order-card h5 {
    font-size: 1.2rem;
    font-weight: bold;
    padding: 10px;
}

/* Cart Badge */
#cart-count {
    font-size: 0.75rem;
}
</style>
</head>
<body>

<!-- Navbar -->
<!-- Navbar -->
<nav class="navbar navbar-expand-lg fixed-top">
  <div class="container">
    <a class="navbar-brand" href="dashboard.php">Cafe</a>
    <div class="collapse navbar-collapse justify-content-end">
      <ul class="navbar-nav align-items-center">
        <!-- Links مع مسافة صغيرة بينها وبين الصورة -->
        <li class="nav-item"><a href="dashboard.php" class="nav-link me-3">Home</a></li>
        <li class="nav-item"><a href="#our-menu" class="nav-link me-3">Menu</a></li>
        <li class="nav-item"><a href="orders.php" class="nav-link me-3">My Orders</a></li>

        <!-- صورة واسم المستخدم -->
        <li class="nav-item d-flex align-items-center me-3">
            <img src="../uploads/<?= htmlspecialchars($user_image) ?>" alt="Profile" class="profile-img">
            <span class="nav-link text-white"><?= htmlspecialchars($user_name) ?></span>
        </li>

        <li class="nav-item"><a href="../logout.php" class="nav-link me-3">Logout</a></li>

        <!-- أيقونة السلة وعدادها أصغر وأقرب للأيقونة -->
          
        <li class="nav-item position-relative">
            <a href="cart.php" class="nav-link">

                <i class="bi bi-cart3" style="font-size: 1.4rem; color: white;"></i>
                <span id="cart-count" 
                      class="position-absolute badge rounded-pill bg-danger">
                    <?= $cart_count ?>
                </span>
            </a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- Hero Section -->
<div class="hero-section">
    <h1>Welcome to Our cafe</h1>
    <p>Enjoy the best coffee and snacks in a cozy atmosphere.</p>
    <a href="#our-menu">Order Now</a>
</div>

<!-- Our Menu -->
<div id="our-menu" class="container my-5">
    <h2 class="text-center mb-4">Our Menu</h2>
    
    <!-- أزرار التصنيفات -->
    <div class="text-center mb-4">
        <button class="btn btn-outline-primary filter-btn" data-category="all">All</button>
        <button class="btn btn-outline-primary filter-btn" data-category="hot">Hot Drinks</button>
        <button class="btn btn-outline-primary filter-btn" data-category="fresh">Fresh Juice</button>
        <button class="btn btn-outline-primary filter-btn" data-category="sweets">Sweets</button>
        <button class="btn btn-outline-primary filter-btn" data-category="cold">Cold Drinks</button>
        <button class="btn btn-outline-primary filter-btn" data-category="smoothie">Shakes</button>
        <button class="btn btn-outline-primary filter-btn" data-category="soda">Soda</button>
    </div>

    <!-- المنتجات -->
    <div class="row" id="menu-items">
        <?php
        $menu_query = "SELECT * FROM products ORDER BY name ASC";
        $menu_result = mysqli_query($conn, $menu_query);

        if(mysqli_num_rows($menu_result) > 0){
            while($product = mysqli_fetch_assoc($menu_result)){
                echo '<div class="col-md-4 mb-4 menu-item" data-category="'.$product['category'].'">';
                echo '  <div class="card h-100">';
                echo '      <img src="../uploads/'.$product['image'].'" class="card-img-top" alt="'.$product['name'].'">';
                echo '      <div class="card-body d-flex flex-column">';
                echo '          <h5 class="card-title">'.$product['name'].'</h5>';
                echo '          <p class="card-text">'.$product['description'].'</p>';
                // السعر وزر Add to Cart
                echo '          <div class="mt-auto d-flex justify-content-between align-items-center">';
                echo '              <span class="fw-bold">$'.$product['price'].'</span>';
                echo '              <button type="button" class="btn btn-primary btn-sm add-to-cart-btn" data-id="'.$product['id'].'">🛒</button>';
                echo '          </div>';
                echo '      </div>';
                echo '  </div>';
                echo '</div>';
            }
        } else {
            echo '<p class="text-center">No products available.</p>';
        }
        ?>
    </div>
</div>

<script src="../assets/js/bootstrap.bundle.min.js"></script>
<script>
// فلترة المنتجات حسب التصنيف
const filterButtons = document.querySelectorAll('.filter-btn');
const menuItems = document.querySelectorAll('.menu-item');
filterButtons.forEach(btn => {
    btn.addEventListener('click', () => {
        const category = btn.dataset.category;
        menuItems.forEach(item => {
            item.style.display = (category === 'all' || item.dataset.category === category) ? 'block' : 'none';
        });
    });
});

// إضافة المنتج للسلة بدون تحديث الصفحة
document.querySelectorAll('.add-to-cart-btn').forEach(btn => {
  btn.addEventListener('click', () => {
    const productId = btn.dataset.id;

    fetch('add_to_cart.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: 'product_id=' + productId
    })
    .then(res => res.text())
    .then(data => {
      // تحديث عداد السلة مباشرة
      const cartCountElem = document.getElementById('cart-count');
      cartCountElem.textContent = parseInt(cartCountElem.textContent) + 1;
      alert('✅ تم إضافة المنتج إلى السلة');
    })
    .catch(err => console.error(err));
  });
});
</script>
<!-- هنا باقي الكود والسكريبتات -->
<script src="../assets/js/bootstrap.bundle.min.js"></script>
<script>
  // السكريبتات الخاصة بالفلترة والسلة
</script>

<!-- Footer ثابت أسفل الصفحة -->
<!-- Footer أسفل الصفحة -->
<!-- Footer ثابت -->
<!-- Footer -->


<!-- Footer -->
<footer class="bg-dark text-white text-center" style="padding: 40px 0; line-height: 1.8; margin-top: 50px;">
    <div style="font-size: 1rem;">©️ 2025 Feane Cafe. All Rights Reserved</div>
    <div style="font-size: 0.9rem; margin-top: 10px;">
        <a href="#" class="text-white text-decoration-none me-2">Contact Us</a> |
        <a href="#" class="text-white text-decoration-none mx-2">About Us</a> |
        <a href="#" class="text-white text-decoration-none ms-2">Privacy Policy</a>
    </div>
</footer>
</body>
</html>