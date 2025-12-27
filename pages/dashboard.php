<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../pages/login.php");
    exit();
}
include_once "../includes/header.php";
include_once "../includes/sidebar.php";
include_once "../includes/db.php";

// Kiểm tra kết nối cơ sở dữ liệu
if (!$conn) {
    die("Kết nối cơ sở dữ liệu thất bại.");
}

// Truy vấn tổng số nhân viên
$result = $conn->query("SELECT COUNT(*) AS total FROM staff");
$totalStaff = $result->fetch_assoc()['total'] ?? 0;

// Truy vấn tổng tiền chi lương
$resultSalary = $conn->query("SELECT SUM(salary) AS total_salary FROM staff");
$totalSalary = $resultSalary->fetch_assoc()['total_salary'] ?? 0;

// Truy vấn tổng tiền đơn hàng
$resultOrder = $conn->query("SELECT SUM(total) AS total_orders FROM orders");
$totalOrders = $resultOrder->fetch_assoc()['total_orders'] ?? 0;


// Truy vấn top 5 nhân viên có lương cao nhất
$topStaffQuery = $conn->query("SELECT name, salary, role FROM staff ORDER BY salary DESC LIMIT 5");
$topStaff = [];
while ($row = $topStaffQuery->fetch_assoc()) {
    $topStaff[] = $row;
}
?>
<div class="content" style="margin-left: 250px; padding: 20px;">
    <!-- Nội dung chính -->
    <div class="content">
        <h1>Tổng quan</h1>
        <div class="row">
            <!-- Ô Tổng nhân viên -->
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">Tổng nhân viên</div>
                    <div class="card-body">
                        <h5 class="card-title"><?= $totalStaff ?></h5>
                    </div>
                </div>
            </div>

            <!-- Ô Tổng tiền chi lương -->
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">Tổng tiền chi lương</div>
                    <div class="card-body">
                        <h5 class="card-title"><?= number_format($totalSalary, 0, ',', '.') ?> VND</h5>
                    </div>
                </div>
            </div>

            <!-- Ô Tổng tiền đơn hàng -->
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">Tổng doanh thu</div>
                    <div class="card-body">
                        <h5 class="card-title"><?= number_format($totalOrders, 0, ',', '.') ?> VND</h5>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bảng xếp hạng top 5 nhân viên xuất sắc -->
        <div class="row mt-5">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header bg-dark text-white">Top 5 nhân viên xuất sắc</div>
                    <div class="card-body">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Tên nhân viên</th>
                                    <th>Chức vụ</th>
                                    <th>Lương (VND)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($topStaff as $index => $staff): ?>
                                    <tr>
                                        <td><?= $index + 1 ?></td>
                                        <td><?= $staff['name'] ?></td>
                                        <td><?= $staff['role'] ?></td>
                                        <td><?= number_format($staff['salary'], 0, ',', '.') ?></td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (empty($topStaff)): ?>
                                    <tr>
                                        <td colspan="4" class="text-center">Không có dữ liệu</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Liên kết file CSS và JavaScript -->
<link rel="stylesheet" href="../assets/css/dashboard.css?v=<?= time(); ?>">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
