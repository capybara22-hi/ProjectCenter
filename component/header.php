<?php
// Lấy thông tin user từ session
$fullname = isset($_SESSION['fullname']) ? $_SESSION['fullname'] : 'Guest';
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : '';
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/header.css">
</head>

<body>
    <header class="header">
        <div class="nav-left">
            <a href="index.php" class="logo">
                <img src="../images/logo.png" alt="Logo">
                <span>ProjectCenter</span>
            </a>

            <nav class="nav-menu">
                <a href="index.php" class="nav-link">Trang chủ</a>
                <a href="duancuatoi.php" class="nav-link">Dự án của tôi</a>
            </nav>
        </div>

        <div class="user-info">
            <a href="profile.php?id=<?= $user_id ?>" class="user-name" style="text-decoration: none; cursor: pointer;">
                <div class="user-avatar">
                    <?php echo strtoupper(substr($fullname, 0, 1)); ?>
                </div>
                <span><?php echo htmlspecialchars($fullname); ?></span>
            </a>
            <a href="logout.php" class="logout-btn">
                <span>Đăng xuất</span>
            </a>
        </div>
    </header>
</body>

</html>