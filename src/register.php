<?php
session_start();
include "../database/config.php";

if (isset($_POST['register'])) {
    $fullname = $_POST['fullname'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Kiểm tra mật khẩu xác nhận
    if ($password !== $confirm_password) {
        $error = "Mật khẩu xác nhận không khớp!";
    } else {
        // Kiểm tra email đã tồn tại
        $check_email = $conn->query("SELECT * FROM users WHERE email='$email'");

        // Kiểm tra username đã tồn tại
        $check_username = $conn->query("SELECT * FROM users WHERE username='$username'");

        if ($check_username->num_rows > 0) {
            $error = "Tài khoản đã tồn tại!";
        } elseif ($check_email->num_rows > 0) {
            $error = "Email đã được sử dụng!";
        } else {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO users(fullname, username, email, password) 
                    VALUES('$fullname', '$username', '$email', '$password_hash')";

            if ($conn->query($sql)) {
                $success = "Đăng ký thành công! Mời đăng nhập.";
                header('Location: login.php');
            } else {
                $error = "Lỗi: " . $conn->error;
            }
        }
    }
}
?>
<link rel="stylesheet" href="../css/style.css">

<div class="form-container">
    <h2>REGISTER</h2>

    <?php
    if (!empty($error)) echo "<p style='color:yellow;'>$error</p>";
    if (!empty($success)) echo "<p style='color:yellow;'>$success</p>";
    ?>

    <form method="POST">
        <input type="text" name="fullname" placeholder="Họ và tên" required>

        <input type="text" name="username" placeholder="Tên đăng nhập" required>

        <input type="email" name="email" placeholder="Email" required>

        <input type="password" name="password" placeholder="Mật khẩu" required>

        <input type="password" name="confirm_password" placeholder="Xác nhận mật khẩu" required>

        <button type="submit" name="register">Register</button>
    </form>

    <div class="link">
        <a href="login.php">Đã có tài khoản? Đăng nhập</a>
    </div>
</div>