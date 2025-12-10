<?php
session_start();
include "../database/config.php";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM users WHERE username='$username'");

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            $_SESSION['user'] = $user;
            $_SESSION['fullname'] = $user['fullname'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['user_id'] = $user['id'];
            header("Location: index.php");
        } else {
            $error = "Sai mật khẩu!";
        }
    } else {
        $error = "Tài khoản không tồn tại!";
    }
}
?>
<link rel="stylesheet" href="../css/style.css">

<div class="form-container">
    <h2>LOGIN</h2>

    <?php if (!empty($error)) echo "<p style='color:yellow;'>$error</p>"; ?>

    <form method="POST">
        <input type="text" name="username" placeholder="Tài khoản" required>

        <input type="password" name="password" placeholder="Mật khẩu" required>

        <button type="submit" name="login">Login</button>
    </form>

    <div class="link">
        <a href="register.php">Chưa có tài khoản? Đăng ký</a>
    </div>
</div>
