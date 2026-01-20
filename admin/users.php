<?php
// بدء الجلسة والتحقق
if (session_status() == PHP_SESSION_NONE) session_start();
include __DIR__ . '/../Includes/db_connect.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'){
    header("Location: ../customer/login.php");
    exit();
}

// حذف المستخدم
if(isset($_GET['delete_id'])){
    $delete_id = intval($_GET['delete_id']);
    if($delete_id == $_SESSION['user_id']){
        echo "<script>alert('You cannot delete your own account!'); window.location.href='users.php';</script>";
        exit();
    }
    $check_orders = mysqli_query($conn, "SELECT COUNT(*) as total FROM orders WHERE user_id = $delete_id");
    $order_count = mysqli_fetch_assoc($check_orders)['total'];
    if($order_count > 0){
        echo "<script>alert('Cannot delete this user because there are orders linked to this account.'); window.location.href='users.php';</script>";
        exit();
    }
    mysqli_query($conn, "DELETE FROM users WHERE id = $delete_id");
    header("Location: users.php");
    exit();
}

// معالجة البحث والفيلتر
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$filter_role = isset($_GET['role']) ? $_GET['role'] : 'All';

$sql = "SELECT * FROM users WHERE 1";
if($search != ''){
    $search_safe = mysqli_real_escape_string($conn, $search);
    $sql .= " AND (name LIKE '%$search_safe%' OR email LIKE '%$search_safe%')";
}
if($filter_role != 'All'){
    $filter_safe = mysqli_real_escape_string($conn, $filter_role);
    $sql .= " AND role='$filter_safe'";
}
$sql .= " ORDER BY id DESC";
$users = mysqli_query($conn, $sql);
?>

<?php include __DIR__ . '/includes/admin_header.php'; ?>
<?php include __DIR__ . '/includes/admin_sidebar.php'; ?>

<div class="main-content" style="margin-left: 220px; padding: 20px; background-color: #f4f4f4; min-height:100vh;">
    <div class="header-container" style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
        <h2><i class="bi bi-people"></i> Users Management</h2>
        <a href="add_user.php" class="btn btn-add" style="background-color:#4b0082;color:white;border:none;padding:6px 15px;border-radius:5px;">
            <i class="bi bi-plus-circle"></i> Add New User
        </a>
    </div>

    <!-- Search + Filter -->
    <form method="GET" class="filter-container" style="display:flex; flex-wrap:wrap; gap:20px; margin-bottom:15px; align-items:center;">
        <div style="display:flex; align-items:center; gap:10px;">
            <div>
                <label for="search" style="font-weight:bold; font-size:1.2rem; color:black;">Search User</label><br>
                <input type="text" name="search" id="search" placeholder="Name or Email" value="<?= htmlspecialchars($search) ?>" style="padding:5px 10px; border-radius:5px; border:1px solid #ccc; background-color:#fff; color:black;">
            </div>
            <div>
                <label for="role" style="font-weight:bold; font-size:1.2rem; color:black;">Filter</label><br>
                <select name="role" id="role" style="padding:5px 10px; border-radius:5px; border:1px solid #ccc; background-color:#fff; color:black;">
                    <option value="All" <?= $filter_role=='All'?'selected':'' ?>>All</option>
                    <option value="Admin" <?= $filter_role=='Admin'?'selected':'' ?>>Admin</option>
                    <option value="Customer" <?= $filter_role=='Customer'?'selected':'' ?>>Customer</option>
                </select>
            </div>
            <div style="margin-top:24px;">
                <button type="submit" class="btn-search" style="background-color:#4b0082;color:white;border:none;padding:6px 12px; border-radius:5px; display:flex; align-items:center; justify-content:center; cursor:pointer;">
                    <i class="bi bi-search" style="margin-right:5px;"></i>Search
                </button>
            </div>
        </div>
    </form>

    <!-- Users Table -->
    <table class="table table-bordered bg-white mt-2">
        <thead>
            <tr>
                <th>Profile</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while($user = mysqli_fetch_assoc($users)): ?>
            <tr>
                <td><img src="../uploads/<?= !empty($user['profile_pic']) ? $user['profile_pic'] : 'default.png' ?>" class="profile-img" style="width:40px;height:40px;border-radius:50%;object-fit:cover;"></td>
                <td><?= htmlspecialchars($user['name']) ?></td>
                <td><?= htmlspecialchars($user['email']) ?></td>
                <td><?= ucfirst($user['role']) ?></td>
                <td>
                    <a href="edit_user.php?id=<?= $user['id'] ?>" class="btn btn-edit btn-sm me-2" style="background-color:#4b0082;color:white;border:none;padding:5px 10px;border-radius:4px;">
                        <i class="bi bi-pencil-square"></i> Edit
                    </a>
                    <a href="users.php?delete_id=<?= $user['id'] ?>" class="btn btn-delete btn-sm" style="background-color:#dc3545;color:white;border:none;padding:5px 10px;border-radius:4px;">
                        <i class="bi bi-trash"></i> Delete
                    </a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/includes/admin_footer.php'; ?>



