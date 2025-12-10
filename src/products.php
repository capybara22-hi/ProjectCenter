<?php
session_start();
include "../database/config.php";
include "../database/function.php";

// Kiểm tra đăng nhập
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user'];

// Kiểm tra quyền truy cập - Chỉ admin và superadmin
if ($user['role'] !== 'admin' && $user['role'] !== 'superadmin') {
    echo "<script>alert('Bạn không có quyền truy cập trang này!'); window.location.href='index.php';</script>";
    exit();
}

// Xử lý thêm diễn đàn
if (isset($_POST['them_diendan'])) {
    $result = themDienDan(
        $conn,
        $_POST['ten_diendan'],
        $_POST['mo_ta'],
        $_FILES['hinh_anh'],
        $user['id']
    );
    
    if ($result['success']) {
        $success = $result['message'];
    } else {
        $error = $result['message'];
    }
}

// Xử lý xóa diễn đàn
if (isset($_GET['xoa'])) {
    $result = xoaDienDan($conn, $_GET['xoa']);
    
    if ($result['success']) {
        $success = $result['message'];
    } else {
        $error = $result['message'];
    }
}

// Lấy danh sách diễn đàn
$diendan = layDanhSachDienDan($conn);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý diễn đàn - CLOTHIX</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../css/products.css">
</head>
<body>
    <?php include "../component/header.php"; ?>

    <div class="container">
        <div class="page-header">
            <h1><i class="fas fa-comments"></i> Quản lý diễn đàn</h1>
            <p>Thêm, sửa, xóa diễn đàn trong hệ thống</p>
        </div>

        <?php if (isset($success)): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?= $success ?>
            </div>
        <?php endif; ?>

        <?php if (isset($error)): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> <?= $error ?>
            </div>
        <?php endif; ?>

        <!-- Form thêm diễn đàn -->
        <div class="form-container">
            <h2><i class="fas fa-plus-circle"></i> Thêm diễn đàn mới</h2>
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label><i class="fas fa-heading"></i> Tên diễn đàn</label>
                    <input type="text" name="ten_diendan" placeholder="Nhập tên diễn đàn" required>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-image"></i> Hình ảnh đại diện</label>
                    <div class="file-input-wrapper">
                        <input type="file" name="hinh_anh" id="hinh_anh" accept="image/*" required>
                        <label for="hinh_anh" class="file-input-label">
                            <i class="fas fa-cloud-upload-alt"></i>
                            <span>Chọn ảnh đại diện diễn đàn</span>
                        </label>
                    </div>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-align-left"></i> Mô tả</label>
                    <textarea name="mo_ta" placeholder="Nhập mô tả diễn đàn" required></textarea>
                </div>

                <button type="submit" name="them_diendan" class="btn btn-primary">
                    <i class="fas fa-save"></i> Thêm diễn đàn
                </button>
            </form>
        </div>

        <!-- Danh sách diễn đàn -->
        <div class="form-container">
            <h2><i class="fas fa-list"></i> Danh sách diễn đàn</h2>
        </div>

        <div class="stories-grid">
            <?php while ($dd = $diendan->fetch_assoc()): ?>
                <div class="story-card">
                    <img src="../uploads/diendan/<?= $dd['hinh_anh'] ?>" alt="<?= $dd['ten_diendan'] ?>" class="story-image">
                    <div class="story-info">
                        <h3 class="story-name"><i class="fas fa-comments"></i> <?= $dd['ten_diendan'] ?></h3>
                        <p class="story-description"><?= $dd['mo_ta'] ?></p>
                        <div class="story-meta">
                            <i class="fas fa-user"></i> Tạo bởi: <?= $dd['fullname'] ?? $dd['username'] ?> <br>
                            <i class="fas fa-clock"></i> <?= date('d/m/Y H:i', strtotime($dd['ngay_tao'])) ?>
                        </div>
                        <div class="story-actions">
                            <a href="?xoa=<?= $dd['id'] ?>" class="btn btn-danger" 
                               onclick="return confirm('Bạn có chắc muốn xóa diễn đàn này?')">
                                <i class="fas fa-trash"></i> Xóa
                            </a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>

    <script>
        // Hiển thị tên file khi chọn
        document.getElementById('hinh_anh').addEventListener('change', function(e) {
            const fileName = e.target.files[0]?.name || 'Chọn ảnh đại diện diễn đàn';
            document.querySelector('.file-input-label span').textContent = fileName;
        });
    </script>
</body>
</html>