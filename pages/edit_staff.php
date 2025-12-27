<?php
include_once "../includes/db.php";


if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    $query = "SELECT * FROM staff WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $staff = $result->fetch_assoc();
    } else {
        die("Không tìm thấy nhân viên.");
    }
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    $salary = $_POST['salary'];

    
    $query = "UPDATE staff SET name = ?, phone = ?, email = ?, role = ?, salary = ? WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ssssdi", $name, $phone, $email, $role, $salary, $id);

    if ($stmt->execute()) {
        header("Location: manage_staff.php?message=success_update");
    } else {
        echo "Cập nhật thất bại: " . $conn->error;
    }
}
?>

<?php include_once "../includes/header.php"; ?>
<div class="container mt-5">
    <h1 class="mb-4">Sửa nhân viên</h1>
    <form method="POST">
        <div class="mb-3">
            <label for="name" class="form-label">Họ và Tên</label>
            <input type="text" class="form-control" id="name" name="name" value="<?= $staff['name'] ?>" required>
        </div>
        <div class="mb-3">
            <label for="phone" class="form-label">SĐT</label>
            <input type="text" class="form-control" id="phone" name="phone" value="<?= $staff['phone'] ?>" required>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" value="<?= $staff['email'] ?>" required>
        </div>
        <div class="mb-3">
            <label for="role" class="form-label">Vai trò</label>
            <select class="form-select" id="role" name="role">
                <option value="Thu ngân" <?= $staff['role'] == 'Thu ngân' ? 'selected' : '' ?>>Thu ngân</option>
                <option value="Phục vụ" <?= $staff['role'] == 'Phục vụ' ? 'selected' : '' ?>>Phục vụ</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="salary" class="form-label">Lương</label>
            <input type="number" class="form-control" id="salary" name="salary" value="<?= $staff['salary'] ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">Cập nhật</button>
        <a href="manage_staff.php" class="btn btn-secondary">Hủy</a>
    </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>