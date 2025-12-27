<?php
session_start();
include_once "../includes/db.php";

// Biến để chứa thông báo lỗi hoặc thành công
$error = '';
$success = '';

// Xử lý đăng nhập
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] == 'login') {
        $username = $_POST['username'];
        $password = $_POST['password'];

        // Lấy dữ liệu người dùng từ cơ sở dữ liệu
        $query = "SELECT * FROM users WHERE username = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        // Kiểm tra mật khẩu
        if ($user && $password === $user['password']) {
            $_SESSION['user_id'] = $user['id'];
            header("Location: ../pages/dashboard.php");
            exit();
        } else {
            $error = "Sai tên đăng nhập hoặc mật khẩu.";
        }
    }
    // Xử lý đăng ký
    elseif (isset($_POST['action']) && $_POST['action'] == 'register') {
        $username = $_POST['username'];
        $password = $_POST['password'];

        // Kiểm tra tên người dùng
        $query = "SELECT * FROM users WHERE username = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $error = "Tên người dùng đã tồn tại.";
        } else {
            // Thêm người dùng mới vào cơ sở dữ liệu
            $insertQuery = "INSERT INTO users (username, password) VALUES (?, ?)";
            $stmt = $conn->prepare($insertQuery);
            $stmt->bind_param("ss", $username, $password);  // Lưu mật khẩu dưới dạng plaintext
            if ($stmt->execute()) {
                $success = "Đăng ký thành công! Bạn có thể đăng nhập ngay.";
            } else {
                $error = "Đã xảy ra lỗi. Vui lòng thử lại.";
            }
        }
    }
}
?>

<?php include_once "../includes/header.php"; ?>
<div class="container mt-5">
    <h2 class="text-center">Đăng nhập</h2> <!-- căn giữa tiêu đề -->

    <!-- Form đăng nhập -->
    <form method="POST" action="" class="mx-auto" style="max-width: 400px;"> <!-- mx-auto căn giữa và max-width -->
        <div class="mb-3">
            <label for="username" class="form-label">Tên đăng nhập</label> <!--form-label => nhãn-->
            <input type="text" class="form-control" id="username" name="username" required> <!-- form-control -->
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Mật khẩu</label> <!-- form-label -->
            <input type="password" class="form-control" id="password" name="password" required> <!--form-control -->
        </div>
        <button type="submit" class="btn btn-primary w-100" name="action" value="login">Đăng nhập</button> <!-- button -->

        <?php if (isset($error) && $error != ''): ?>
            <p class="text-danger mt-3"><?= $error ?></p> <!-- lỗi màu đỏ -->
        <?php endif; ?>

        <?php if (isset($success) && $success != ''): ?>
            <p class="text-success mt-3"><?= $success ?></p> <!-- thành công màu xanh -->
        <?php endif; ?>
    </form>

    <!-- Nút đăng ký sẽ hiện form đăng ký khi nhấn -->
    <div class="mt-3 text-center"> <!--  căn giữa  -->
        <button id="openRegisterModal" class="btn btn-secondary">Đăng ký tài khoản</button> <!-- button -->
    </div>

    <!-- Modal Đăng ký tài khoản -->
    <div id="registerModal" class="modal" tabindex="-1" role="dialog" aria-labelledby="registerModalLabel" aria-hidden="true"> <!-- Bootstrap modal -->
        <div class="modal-dialog" role="document"> <!-- Bootstrap modal-dialog -->
            <div class="modal-content"> <!-- Bootstrap modal-content -->
                <div class="modal-header"> <!-- Bootstrap modal-header -->
                    <h5 class="modal-title" id="registerModalLabel">Đăng ký tài khoản mới</h5> <!-- Bootstrap modal-title -->
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"> <!-- Bootstrap close button -->
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body"> <!-- Bootstrap modal-body -->
                    <form method="POST" action="" class="mx-auto" style="max-width: 400px;"> <!-- Bootstrap mx-auto căn giữa -->
                        <div class="mb-3"> <!-- Bootstrap margin-bottom -->
                            <label for="regUsername" class="form-label">Tên đăng nhập</label> <!-- Bootstrap form-label -->
                            <input type="text" class="form-control" id="regUsername" name="username" required> <!-- Bootstrap form-control -->
                        </div>
                        <div class="mb-3"> <!-- Bootstrap margin-bottom -->
                            <label for="regPassword" class="form-label">Mật khẩu</label> <!-- Bootstrap form-label -->
                            <input type="password" class="form-control" id="regPassword" name="password" required> <!-- Bootstrap form-control -->
                        </div>
                        <button type="submit" class="btn btn-secondary w-100" name="action" value="register">Đăng ký</button> <!-- Bootstrap btn, btn-secondary, w-100 -->

                        <?php if (isset($error) && $error != ''): ?>
                            <p class="text-danger mt-3"><?= $error ?></p> <!-- Bootstrap text-danger để hiển thị lỗi màu đỏ -->
                        <?php endif; ?>

                        <?php if (isset($success) && $success != ''): ?>
                            <p class="text-success mt-3"><?= $success ?></p> <!-- Bootstrap text-success để hiển thị thành công màu xanh -->
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script> <!-- Bootstrap JavaScript -->

<script>
    // Mở modal đăng ký khi nhấn nút
    document.getElementById("openRegisterModal").addEventListener("click", function() {
        var registerModal = new bootstrap.Modal(document.getElementById('registerModal'), {
            keyboard: false
        });
        registerModal.show(); // Hiển thị modal
    });

    // Đóng modal khi nhấn vào dấu "x"
    var closeBtn = document.querySelector(".close");
    closeBtn.addEventListener("click", function() {
        var registerModal = new bootstrap.Modal(document.getElementById('registerModal'));
        registerModal.hide(); // Ẩn modal
    });
</script>

</body>

</html>