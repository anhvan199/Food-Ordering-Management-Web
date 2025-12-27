<?php
$currentPage = basename($_SERVER['PHP_SELF']); // Lấy tên file hiện tại
?>
<div class="d-flex">
    <div class="sidebar-container">
        <div class="sidebar bg-dark text-white p-3" style="height: 100vh;">
        <h4 class="mb-4" style="font-size: 24px; font-weight: bold; color: #6f4f28;">Quản lý quán cafe</h4>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link d-flex align-items-center <?= $currentPage == 'dashboard.php' ? 'bg-primary text-white' : 'text-white' ?>" href="dashboard.php">
                        <i class="fas fa-home me-2"></i> TỔNG QUAN
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link d-flex align-items-center <?= $currentPage == 'manage_staff.php' ? 'bg-primary text-white' : 'text-white' ?>" href="manage_staff.php">
                        <i class="fas fa-users me-2"></i> Quản lý nhân viên
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link d-flex align-items-center <?= $currentPage == 'manage_drinks.php' ? 'bg-primary text-white' : 'text-white' ?>" href="manage_drinks.php">
                        <i class="fas fa-coffee me-2"></i> Danh sách đồ uống
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link d-flex align-items-center <?= $currentPage == 'manage_order.php' ? 'bg-primary text-white' : 'text-white' ?>" href="manage_order.php">
                        <i class="fas fa-shopping-cart me-2"></i> Quản lý đơn hàng
                    </a>
                </li>

            </ul>
        </div>
    </div>

    <div class="flex-grow-1 p-3">
        <!-- Nội dung chính -->