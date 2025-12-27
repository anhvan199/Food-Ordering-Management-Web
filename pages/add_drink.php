<?php
include_once "../includes/db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $status = $_POST['status'];

    // Thêm đồ uống vào cơ sở dữ liệu
    $query = "INSERT INTO drinks (name, price, status) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sds", $name, $price, $status);

    if ($stmt->execute()) {
        header("Location: manage_drinks.php?message=Thêm thành công");
    } else {
        header("Location: manage_drinks.php?message=Thêm thất bại");
    }
} else {
    header("Location: manage_drinks.php");
}
