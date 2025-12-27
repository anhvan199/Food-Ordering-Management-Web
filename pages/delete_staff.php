<?php
include_once "../includes/db.php";

// Kiểm tra nếu có ID trong URL
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Truy vấn xóa nhân viên
    $query = "DELETE FROM staff WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: manage_staff.php?message=success_delete");
    } else {
        header("Location: manage_staff.php?message=error_delete");
    }
} else {
    header("Location: manage_staff.php");
}
