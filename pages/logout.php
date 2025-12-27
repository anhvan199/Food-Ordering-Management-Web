<?php
session_start();
session_unset(); // Xóa toàn bộ session
session_destroy(); // Hủy session
header("Location: ../pages/login.php"); // Chuyển hướng tới trang đăng nhập
exit();
