<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../pages/login.php"); // Chuyển hướng nếu chưa đăng nhập
    exit();
}
include_once "../includes/header.php";
include_once "../includes/sidebar.php";
include_once "../includes/db.php";

// Kiểm tra kết nối cơ sở dữ liệu
if (!$conn) {
    die("Kết nối cơ sở dữ liệu thất bại.");
}

// Số lượng nhân viên hiển thị mỗi trang (mặc định 5)
$limit = isset($_GET['limit']) && is_numeric($_GET['limit']) ? intval($_GET['limit']) : 5;

// Trang hiện tại (mặc định là trang 1)
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? intval($_GET['page']) : 1;

// Tính vị trí bắt đầu
$start = ($page - 1) * $limit;

// Xử lý tìm kiếm
$search_id = isset($_GET['search_id']) ? trim($_GET['search_id']) : '';
$search_name = isset($_GET['search_name']) ? trim($_GET['search_name']) : '';

// Truy vấn tổng số bản ghi
$count_query = "SELECT COUNT(*) as total FROM staff WHERE 1=1";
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
$query = "SELECT * FROM staff WHERE 1=1";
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
    <!-- Tiêu đề chính -->
    <div class="container mt-5">
        <h1 class="mb-4">Quản lý nhân viên</h1>

        <!-- Phần thông báo trạng thái -->
        <?php if (isset($_GET['message'])): ?>
            <?php if ($_GET['message'] === 'success_add'): ?>
                <div class="alert alert-success">Thêm nhân viên thành công!</div>
            <?php elseif ($_GET['message'] === 'error_add'): ?>
                <div class="alert alert-danger">Thêm nhân viên thất bại!</div>
            <?php elseif ($_GET['message'] === 'success_delete'): ?>
                <div class="alert alert-success">Xóa nhân viên thành công!</div>
            <?php elseif ($_GET['message'] === 'error_delete'): ?>
                <div class="alert alert-danger">Xóa nhân viên thất bại!</div>
            <?php elseif ($_GET['message'] === 'success_update'): ?>
                <div class="alert alert-success">Cập nhật nhân viên thành công!</div>
            <?php elseif ($_GET['message'] === 'error_update'): ?>
                <div class="alert alert-danger">Cập nhật nhân viên thất bại!</div>
            <?php endif; ?>
        <?php endif; ?>

        <!-- Thanh tìm kiếm -->
        <!-- `form-control`, `btn`, `btn-primary` -->
        <form method="GET" class="row mb-4">
            <div class="col-md-4">
                <input type="text" name="search_id" class="form-control" placeholder="Tìm kiếm theo ID" value="<?= isset($_GET['search_id']) ? $_GET['search_id'] : '' ?>">
            </div>
            <div class="col-md-4">
                <input type="text" name="search_name" class="form-control" placeholder="Tìm kiếm theo tên nhân viên" value="<?= isset($_GET['search_name']) ? $_GET['search_name'] : '' ?>">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Tìm kiếm</button>
            </div>
            <div class="col-md-2">
                <a href="manage_staff.php" class="btn btn-secondary w-100">Xóa tìm kiếm</a>
            </div>
        </form>

        <!-- Lựa chọn số lượng nhân viên hiển thị -->
        <!--  select và button -->
        <form method="GET" class="mb-4">
            <label for="limit" class="form-label">Hiển thị số lượng:</label>
            <select name="limit" id="limit" class="form-select w-auto d-inline">
                <option value="5" <?= $limit === 5 ? 'selected' : '' ?>>5</option>
                <option value="10" <?= $limit === 10 ? 'selected' : '' ?>>10</option>
                <option value="20" <?= $limit === 20 ? 'selected' : '' ?>>20</option>
            </select>
            <button type="submit" class="btn btn-primary">Cập nhật</button>
        </form>

        <!-- Bảng danh sách nhân viên -->
        <!-- `table`, `table-bordered`, `table-dark` -->
        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>STT</th>
                    <th>ID</th>
                    <th>Họ và Tên</th>
                    <th>SĐT</th>
                    <th>Email</th>
                    <th>Vai trò</th>
                    <th>Lương</th>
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
                            <td><?= $row['phone'] ?></td>
                            <td><?= $row['email'] ?></td>
                            <td><?= $row['role'] ?></td>
                            <td><?= number_format($row['salary'], 0) ?></td>
                            <td>
                                <!-- Bootstrap button với class: `btn`, `btn-warning`, `btn-danger` -->
                                <a href="edit_staff.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Sửa</a>
                                <a href="delete_staff.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Bạn có chắc chắn muốn xóa nhân viên này?');">Xóa</a>
                            </td>
                        </tr>
                <?php endwhile;
                } else {
                    echo "<tr><td colspan='8' class='text-center'>Không có dữ liệu phù hợp</td></tr>";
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

        <!-- Nút thêm nhân viên -->
        <!-- Bootstrap modal kích hoạt bằng nút -->
        <div class="d-flex justify-content-end mt-3">
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addStaffModal">Thêm nhân viên</button>
        </div>
    </div>

    <!-- Modal Thêm Nhân Viên -->
    <div class="modal fade" id="addStaffModal" tabindex="-1" aria-labelledby="addStaffModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addStaffModalLabel">Thêm nhân viên</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="add_staff.php" method="POST">
                    <div class="modal-body">
                        <!-- Bootstrap form control -->
                        <div class="mb-3">
                            <label for="name" class="form-label">Họ và Tên</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="phone" class="form-label">SĐT</label>
                            <input type="text" class="form-control" id="phone" name="phone" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="role" class="form-label">Vai trò</label>
                            <select class="form-select" id="role" name="role">
                                <option value="Thu ngân">Thu ngân</option>
                                <option value="Phục vụ">Phục vụ</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="salary" class="form-label">Lương</label>
                            <input type="number" class="form-control" id="salary" name="salary" required>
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

<!-- Liên kết file CSS có cache-busting -->
<link rel="stylesheet" href="../assets/css/dashboard.css?v=<?= time(); ?>">
<link rel="stylesheet" href="../assets/css/manage_staff.css?v=<?= time(); ?>">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>