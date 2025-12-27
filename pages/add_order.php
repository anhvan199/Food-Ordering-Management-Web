<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../pages/login.php");
    exit();
}
include_once "../includes/header.php";
include_once "../includes/db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $drinks = $_POST['selected_drinks'];
    $quantities = $_POST['quantity'];
    $payment_method = $_POST['payment_method'];

    $total_price = 0;
    foreach ($drinks as $drink_id) {
        $quantity = intval($quantities[$drink_id]);
        $query = "SELECT price FROM drinks WHERE id = $drink_id";
        $result = $conn->query($query);
        $drink = $result->fetch_assoc();
        $total_price += $drink['price'] * $quantity;
    }

    $query = "INSERT INTO orders (username, total, payment_method, status, created_at) 
              VALUES ('$username', $total_price, '$payment_method', 'Pending', NOW())";
    if ($conn->query($query)) {
        header("Location: manage_order.php?message= Thêm thành công");
    } else {
        header("Location: manage_order.php?message= Thêm thất bại");
    }
    exit();
}
?>

<div class="container mt-5">
    <h1>Thêm Đơn Hàng</h1>
    <form method="POST">
        <div class="mb-3">
            <label for="username" class="form-label">Tên Người Dùng</label>
            <input type="text" class="form-control" id="username" name="username" required>
        </div>
        <div class="mb-3">
            <label for="payment_method" class="form-label">Phương Thức Thanh Toán</label>
            <select class="form-control" id="payment_method" name="payment_method" required>
                <option value="Tiền mặt">Tiền mặt</option>
                <option value="Thẻ tín dụng">Thẻ tín dụng</option>
                <option value="Ngân hàng trực tuyến">Ngân hàng trực tuyến</option>
            </select>
        </div>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Chọn</th>
                    <th>Tên Món</th>
                    <th>Giá</th>
                    <th>Số Lượng</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query = "SELECT * FROM drinks";
                $result = $conn->query($query);
                if ($result && $result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>
                                <td><input type='checkbox' name='selected_drinks[{$row['id']}]' value='{$row['id']}'></td>
                                <td>{$row['name']}</td>
                                <td>" . number_format($row['price'], 0) . " VND</td>
                                <td><input type='number' name='quantity[{$row['id']}]' value='1' min='1' class='form-control'></td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='4'>Không có món nào.</td></tr>";
                }
                ?>
            </tbody>
        </table>
        <button type="submit" class="btn btn-primary">Lưu</button>
    </form>
</div>
