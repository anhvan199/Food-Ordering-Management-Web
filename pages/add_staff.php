<?php
include_once "../includes/db.php";

// Kiểm tra nếu phương thức là POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    $salary = $_POST['salary'];

    // Truy vấn thêm nhân viên
    $query = "INSERT INTO staff (name, phone, email, role, salary) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ssssd", $name, $phone, $email, $role, $salary);

    // Thực thi và kiểm tra kết quả
    if ($stmt->execute()) {
        header("Location: manage_staff.php?message=Thêm thành công");
    } else {
        header("Location: manage_staff.php?message=Thêm thất bại");
    }
} else {
    header("Location: manage_staff.php");
}
