<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start(); // Chỉ khởi động session nếu chưa được khởi động
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <title>Quản lý quán cafe</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .header {
            background-color: #f8f1e7;
            /* Màu nền tương đồng với giao diện */
            padding: 10px 20px;
            display: flex;
            justify-content: flex-end;
            /* Đẩy nút sang phải */
            align-items: center;
        }

        .btn-logout {
            background-color: #e63946;
            /* Màu đỏ nhạt */
            color: #ffffff;
            border: none;
            border-radius: 8px;
            padding: 8px 15px;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }

        .btn-logout:hover {
            background-color: #d62839;
            /* Màu đỏ đậm hơn khi hover */
        }
    </style>
</head>

<body>
    <div class="header">
        <?php if (isset($_SESSION['user_id'])): ?> <!-- Hiển thị nút đăng xuất nếu người dùng đã đăng nhập -->
            <a href="../pages/logout.php" class="btn btn-logout">Đăng xuất</a>
        <?php endif; ?>
    </div>