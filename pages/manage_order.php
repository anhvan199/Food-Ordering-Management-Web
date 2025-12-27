<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../pages/login.php"); // Redirect if not logged in
    exit();
}
include_once "../includes/header.php";
include_once "../includes/sidebar.php";
include_once "../includes/db.php";

// Check database connection
if (!$conn) {
    die("Kết nối cơ sở dữ liệu thất bại.");
}

// Set number of orders per page
$limit = isset($_GET['limit']) && is_numeric($_GET['limit']) ? intval($_GET['limit']) : 5;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? intval($_GET['page']) : 1;
$start = ($page - 1) * $limit;

// Handle search
$search_id = isset($_GET['search_id']) ? trim($_GET['search_id']) : '';
$search_username = isset($_GET['search_username']) ? trim($_GET['search_username']) : '';

// Count total records
$count_query = "SELECT COUNT(*) as total FROM orders WHERE 1=1";
if ($search_id !== '') {
    $count_query .= " AND id LIKE '%$search_id%'";
}
if ($search_username !== '') {
    $count_query .= " AND username LIKE '%$search_username%'";
}
$count_result = $conn->query($count_query);
$total_records = $count_result->fetch_assoc()['total'];
$total_pages = ceil($total_records / $limit);

// Query for order list
$query = "SELECT id, username, total, payment_method, status, created_at FROM orders WHERE 1=1";
if ($search_id !== '') {
    $query .= " AND id LIKE '%$search_id%'";
}
if ($search_username !== '') {
    $query .= " AND username LIKE '%$search_username%'";
}
$query .= " LIMIT $start, $limit";
$result = $conn->query($query);
?>

<div class="content" style="margin-left: 250px; padding: 20px;">
    <div class="container mt-5">
        <h1 class="mb-4">Quản lý đơn hàng</h1>

        <!-- Search Bar -->
        <form method="GET" class="row mb-4">
            <div class="col-md-4">
                <input type="text" name="search_id" class="form-control" placeholder="Tìm kiếm theo ID" value="<?= $search_id ?>">
            </div>
            <div class="col-md-4">
                <input type="text" name="search_username" class="form-control" placeholder="Tìm kiếm theo tên người dùng" value="<?= $search_username ?>">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Tìm kiếm</button>
            </div>
            <div class="col-md-2">
                <a href="manage_order.php" class="btn btn-secondary w-100">Xóa tìm kiếm</a>
            </div>
        </form>

        <!-- Items per page selection -->
        <form method="GET" class="mb-4">
            <label for="limit" class="form-label">Hiển thị số lượng:</label>
            <select name="limit" id="limit" class="form-select w-auto d-inline">
                <option value="5" <?= $limit === 5 ? 'selected' : '' ?>>5</option>
                <option value="10" <?= $limit === 10 ? 'selected' : '' ?>>10</option>
                <option value="20" <?= $limit === 20 ? 'selected' : '' ?>>20</option>
            </select>
            <button type="submit" class="btn btn-primary">Cập nhật</button>
        </form>

        <!-- Orders Table -->
        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>STT</th>
                    <th>ID</th>
                    <th>Tên người dùng</th>
                    <th>Tổng tiền</th>
                    <th>Phương thức thanh toán</th>
                    <th>Trạng thái</th>
                    <th>Ngày tạo</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stt = $start + 1;
                if ($result && $result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $stt++ ?></td>
                            <td><?= htmlspecialchars($row['id']) ?></td>
                            <td><?= htmlspecialchars($row['username']) ?></td>
                            <td><?= number_format($row['total'], 0) ?> VND</td>
                            <td><?= htmlspecialchars($row['payment_method']) ?></td>
                            <td><?= htmlspecialchars($row['status']) ?></td>
                            <td><?= htmlspecialchars($row['created_at']) ?></td>
                        </tr>
                    <?php endwhile;
                } else {
                    echo "<tr><td colspan='7' class='text-center'>Không có dữ liệu phù hợp</td></tr>";
                }
                ?>
            </tbody>
        </table>

        <!-- Pagination -->
        <nav>
            <ul class="pagination justify-content-center">
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                        <a class="page-link" href="?page=<?= $i ?>&limit=<?= $limit ?>&search_id=<?= $search_id ?>&search_username=<?= $search_username ?>">
                            <?= $i ?>
                        </a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>

        <!-- Add Order Button -->
        <div class="d-flex justify-content-end mt-3">
            <a href="add_order.php" class="btn btn-primary">Thêm đơn hàng</a>
        </div>
    </div>
</div>

<link rel="stylesheet" href="../assets/css/dashboard.css?v=<?= time(); ?>">
<link rel="stylesheet" href="../assets/css/manage_order.css?v=<?= time(); ?>">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
