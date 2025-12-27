<?php
include_once "../includes/db.php";

// Lấy thông tin đồ uống hiện tại
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $query = "SELECT * FROM drinks WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $drink = $result->fetch_assoc();
}

// Xử lý cập nhật đồ uống
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $status = $_POST['status'];

    $query = "UPDATE drinks SET name = ?, price = ?, status = ? WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sdsi", $name, $price, $status, $id);

    if ($stmt->execute()) {
        header("Location: manage_drinks.php?message=success_update");
    } else {
        header("Location: manage_drinks.php?message=error_update");
    }
}
?>

<!-- Form sửa đồ uống -->
<?php include_once "../includes/header.php"; ?>
<div class="container mt-5">
    <h1 class="mb-4">Sửa đồ uống</h1>
    <form method="POST">
        <div class="mb-3">
            <label for="name" class="form-label">Tên đồ uống</label>
            <input type="text" class="form-control" id="name" name="name" value="<?= $drink['name'] ?>" required>
        </div>
        <div class="mb-3">
            <label for="price" class="form-label">Giá bán</label>
            <input type="number" class="form-control" id="price" name="price" value="<?= $drink['price'] ?>" required>
        </div>
        <div class="mb-3">
            <label for="status" class="form-label">Trạng thái</label>
            <select class="form-select" id="status" name="status">
                <option value="Còn" <?= $drink['status'] === 'Còn' ? 'selected' : '' ?>>Còn</option>
                <option value="Hết" <?= $drink['status'] === 'Hết' ? 'selected' : '' ?>>Hết</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Cập nhật</button>
        <a href="manage_drinks.php" class="btn btn-secondary">Hủy</a>
    </form>
</div>