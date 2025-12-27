<?php
include_once "../includes/header.php";
include_once "../includes/sidebar.php";
include_once "../includes/db.php";

if (!$conn) {
    die("Kết nối cơ sở dữ liệu thất bại.");
}

// Số lượng đồ uống hiển thị mỗi trang
$limit = isset($_GET['limit']) && is_numeric($_GET['limit']) ? intval($_GET['limit']) : 5;

// Trang hiện tại
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? intval($_GET['page']) : 1;

// Tính vị trí bắt đầu
$start = ($page - 1) * $limit;

// Xử lý tìm kiếm
$search_id = isset($_GET['search_id']) ? trim($_GET['search_id']) : '';
$search_name = isset($_GET['search_name']) ? trim($_GET['search_name']) : '';

// Câu lệnh truy vấn tổng số bản ghi
$count_query = "SELECT COUNT(*) as total FROM drinks WHERE 1=1";
if ($search_id !== '') {
    $count_query .= " AND id LIKE '%$search_id%'";
}
if ($search_name !== '') {
    $count_query .= " AND name LIKE '%$search_name%'";
}
$count_result = $conn->query($count_query);
$total_records = $count_result->fetch_assoc()['total'];

// Tính tổng số trang
$total_pages = ceil($total_records / $limit);

// Câu lệnh truy vấn dữ liệu
$query = "SELECT * FROM drinks WHERE 1=1";
if ($search_id !== '') {
    $query .= " AND id LIKE '%$search_id%'";
}
if ($search_name !== '') {
    $query .= " AND name LIKE '%$search_name%'";
}
$query .= " LIMIT $start, $limit";
$result = $conn->query($query);
?>
<div class="content" style="margin-left: 250px; padding: 20px;">
    <!-- Nội dung chính -->
    <div class="container mt-5">
        <h1 class="mb-4">Danh sách đồ uống</h1>

        <!-- Thanh tìm kiếm -->
        <!-- `form-control`nhap, `btn` button, `btn-primary`, `btn-secondary` -->
        <form method="GET" class="row mb-4">
            <div class="col-md-4">
                <input type="text" name="search_id" class="form-control" placeholder="Tìm kiếm theo ID" value="<?= isset($_GET['search_id']) ? $_GET['search_id'] : '' ?>">
            </div>
            <div class="col-md-4">
                <input type="text" name="search_name" class="form-control" placeholder="Tìm kiếm theo tên món" value="<?= isset($_GET['search_name']) ? $_GET['search_name'] : '' ?>">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Tìm kiếm</button>
            </div>
            <div class="col-md-2">
                <a href="manage_drinks.php" class="btn btn-secondary w-100">Xóa tìm kiếm</a>
            </div>
        </form>

        <!-- Lựa chọn số lượng hiển thị -->
        <!--  `form-select`, `btn` -->
        <form method="GET" class="mb-4">
            <label for="limit" class="form-label">Hiển thị số lượng:</label>
            <select name="limit" id="limit" class="form-select w-auto d-inline">
                <option value="5" <?= $limit === 5 ? 'selected' : '' ?>>5</option>
                <option value="10" <?= $limit === 10 ? 'selected' : '' ?>>10</option>
                <option value="20" <?= $limit === 20 ? 'selected' : '' ?>>20</option>
            </select>
            <button type="submit" class="btn btn-primary">Cập nhật</button>
        </form>

        <!-- Bảng danh sách đồ uống -->
        <!-- S`table`, `table-bordered`, `table-dark` -->
        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>STT</th>
                    <th>ID</th>
                    <th>Tên đồ uống</th>
                    <th>Giá bán</th>
                    <th>Trạng thái</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stt = $start + 1;
                if ($result && $result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $stt++ ?></td>
                            <td><?= $row['id'] ?></td>
                            <td><?= $row['name'] ?></td>
                            <td><?= number_format($row['price'], 0) ?></td>
                            <td><?= $row['status'] ?></td>
                            <td>
                                <a href="edit_drink.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Sửa</a>
                                <a href="delete_drink.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Bạn có chắc chắn muốn xóa đồ uống này?');">Xóa</a>
                            </td>
                        </tr>
                <?php endwhile;
                } else {
                    echo "<tr><td colspan='6' class='text-center'>Không có dữ liệu phù hợp</td></tr>";
                }
                ?>
            </tbody>
        </table>

        <!-- Phân trang -->
        <!--  `pagination`, `page-item`, `page-link` -->
        <nav>
            <ul class="pagination justify-content-center">
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                        <a class="page-link" href="?page=<?= $i ?>&limit=<?= $limit ?>&search_id=<?= $search_id ?>&search_name=<?= $search_name ?>">
                            <?= $i ?>
                        </a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>

        <!-- Nút Thêm đồ uống -->
        <!-- Sử dụng Bootstrap: `btn`, `btn-primary`, `modal` -->
        <div class="d-flex justify-content-end mt-3">
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addDrinkModal">Thêm đồ uống</button>
        </div>
    </div>

    <!-- Modal Thêm Đồ Uống -->
    <!-- `modal`, `modal-dialog`, `modal-content` => tạo hộp thoai-->
    <div class="modal fade" id="addDrinkModal" tabindex="-1" aria-labelledby="addDrinkModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addDrinkModalLabel">Thêm đồ uống</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="add_drink.php" method="POST">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="name" class="form-label">Tên đồ uống</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="price" class="form-label">Giá bán</label>
                            <input type="number" class="form-control" id="price" name="price" required>
                        </div>
                        <div class="mb-3">
                            <label for="status" class="form-label">Trạng thái</label>
                            <select class="form-select" id="status" name="status">
                                <option value="Còn">Còn</option>
                                <option value="Hết">Hết</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                        <button type="submit" class="btn btn-primary">Lưu</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Liên kết file CSS với cache-busting -->
<link rel="stylesheet" href="../assets/css/dashboard.css?v=<?= time(); ?>">
<link rel="stylesheet" href="../assets/css/manage_drinks.css?v=<?= time(); ?>">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>