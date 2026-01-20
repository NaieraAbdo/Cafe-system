<?php
session_start();
include '../includes/db_connect.php';



// حماية الأدمن
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../customer/login.php");
    exit();
}





/* -------------------------------
   Search logic
---------------------------------*/
$search_category = isset($_GET['search_category']) ? trim($_GET['search_category']) : '';
$search_item     = isset($_GET['search_item']) ? trim($_GET['search_item']) : '';

$where_clauses = [];
$params = [];
$types = '';

if($search_category !== '') {
    $where_clauses[] = 'categories.name LIKE ?';
    $params[] = "%$search_category%";
    $types .= 's';
}

if($search_item !== '') {
    $where_clauses[] = 'products.name LIKE ?';
    $params[] = "%$search_item%";
    $types .= 's';
}

$where_sql = '';
if(count($where_clauses) > 0) {
    $where_sql = 'WHERE ' . implode(' AND ', $where_clauses);
}

/* -------------------------------
   جلب كل المنتجات
---------------------------------*/
$sql = "SELECT products.*, categories.name AS category_name 
        FROM products 
        LEFT JOIN categories ON products.category_id = categories.id
        $where_sql
        ORDER BY products.id DESC";

$stmt = $conn->prepare($sql);

if(!empty($params)){
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$items = $stmt->get_result();

/* -------------------------------
   الفئات لعرضها في Select
---------------------------------*/
$categories = mysqli_query($conn, "SELECT * FROM categories ORDER BY name ASC");

?>

<?php include 'includes/admin_header.php'; ?>
<?php include 'includes/admin_sidebar.php'; ?>

<div class="main-content">

    <!-- العنوان مع الأيقونة -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2><i class="bi bi-box-seam"></i> Products Management</h2>

        <button class="btn-add" data-bs-toggle="modal" data-bs-target="#addModal">
            <i class="bi bi-plus-circle"></i> Add New Item
        </button>
    </div>

    <!-- كارت البحث -->
    <div class="search-card mb-4">
        <form class="d-flex" method="GET" action="items.php">
            <input type="text" name="search_category" class="form-control me-2" placeholder="Search by Category" value="<?= htmlspecialchars($search_category) ?>">
            <input type="text" name="search_item" class="form-control me-2" placeholder="Enter Search Item" value="<?= htmlspecialchars($search_item) ?>">
            <button class="btn btn-purple btn-search" type="submit">
                <i class="bi bi-search"></i> Search
            </button>
        </form>
    </div>

    <!-- المنتجات كروت -->
     <div class="row">
    <?php while($item = $items->fetch_assoc()): ?>
    <div class="col-md-4 mb-4">
        <div class="item-card p-3 shadow-sm bg-white rounded">
            <img src="../uploads/<?= !empty($item['image']) ? $item['image'] : 'default.png' ?>" class="item-img mb-3">
            <h5><?= htmlspecialchars($item['name']) ?></h5>
            <p><?= htmlspecialchars($item['description']) ?></p>
            
            <!-- Badge الأخضر البيضاوي -->
            <span class="badge rounded-pill bg-success text-white"><?= !empty($item['category_name']) ? htmlspecialchars($item['category_name']) : 'Unknown' ?></span>
            
            <p class="mt-2 mb-1"><strong>Price:</strong> $<?= $item['price'] ?></p>
            
            <!-- أزرار Edit/Delete بجانب بعض وقريبة -->
            <div class="d-flex gap-2 mt-3"> <!-- gap-2 يخليهم قريبين -->
                <a href="edit_item.php?id=<?= $item['id'] ?>" class="btn btn-sm btn-purple">
                    <i class="bi bi-pencil"></i> Edit
                </a>
                <a href="items.php?delete_id=<?= $item['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                    <i class="bi bi-trash"></i> Delete
                </a>
            </div>
        </div>
    </div>
    <?php endwhile; ?>
</div>
<!-- Modal Add -->
<div class="modal fade" id="addModal">
    <div class="modal-dialog">
        <form method="POST" enctype="multipart/form-data" class="modal-content">

            <div class="modal-header">
                <h5>Add New Item</h5>
            </div>

            <div class="modal-body">
                <input type="text" name="name" placeholder="Item Name" class="form-control mb-2" required>
                <input type="number" name="price" step="0.01" placeholder="Price" class="form-control mb-2" required>
                <select name="category_id" class="form-control mb-2" required>
                    <option value="">Select Category</option>
                    <?php 
                    mysqli_data_seek($categories, 0);
                    while($cat = mysqli_fetch_assoc($categories)): ?>
                        <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                    <?php endwhile; ?>
                </select>
                <textarea name="description" placeholder="Description" class="form-control mb-2" required></textarea>
                <input type="file" name="image" class="form-control mb-2">
            </div>

            <div class="modal-footer">
                <button class="btn-add" name="add_item">Add</button>
            </div>

        </form>
    </div>
</div>

<?php include 'includes/admin_footer.php'; ?>
