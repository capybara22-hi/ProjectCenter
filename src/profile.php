<?php
session_start();
include "../database/config.php";
include "../database/function.php";

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$current_user = $_SESSION['user'];

// Lấy ID người dùng cần xem
$user_id = isset($_GET['id']) ? $_GET['id'] : $current_user['id'];

// Lấy thông tin người dùng
$user_info = layThongTinNguoiDungTheoId($conn, $user_id);

if (!$user_info) {
    echo "<script>alert('Không tìm thấy người dùng!'); window.location.href='index.php';</script>";
    exit();
}

// Kiểm tra xem có phải trang cá nhân của mình không
$is_own_profile = ($user_id == $current_user['id']);

// Xử lý cập nhật thông tin
if (isset($_POST['cap_nhat_thong_tin']) && $is_own_profile) {
    $result = capNhatThongTinCaNhan(
        $conn,
        $user_id,
        $_POST['fullname'],
        $_POST['email']
    );

    if ($result['success']) {
        // Cập nhật session
        $_SESSION['fullname'] = $_POST['fullname'];
        $success = $result['message'];
        // Reload thông tin
        $user_info = layThongTinNguoiDungTheoId($conn, $user_id);
    } else {
        $error = $result['message'];
    }
}

// Xử lý đổi mật khẩu
if (isset($_POST['doi_mat_khau']) && $is_own_profile) {
    if ($_POST['mat_khau_moi'] !== $_POST['xac_nhan_mat_khau']) {
        $error = "Xác nhận mật khẩu không khớp!";
    } else {
        $result = doiMatKhau(
            $conn,
            $user_id,
            $_POST['mat_khau_cu'],
            $_POST['mat_khau_moi']
        );

        if ($result['success']) {
            $success = $result['message'];
        } else {
            $error = $result['message'];
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thông tin cá nhân - <?= $user_info['fullname'] ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: white;
            min-height: 100vh;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
            padding: 30px;
        }

        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: white;
            color: #667eea;
            padding: 12px 25px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            margin-bottom: 20px;
            transition: all 0.3s;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .back-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }

        .alert {
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-weight: 500;
            animation: slideDown 0.3s ease;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border-left: 4px solid #28a745;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border-left: 4px solid #dc3545;
        }

        .profile-card {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            text-align: center;
            margin-bottom: 30px;
        }

        .profile-avatar-large {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 48px;
            margin: 0 auto 20px;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
        }

        .profile-name {
            font-size: 28px;
            font-weight: 700;
            color: #333;
            margin-bottom: 10px;
        }

        .profile-username {
            color: #666;
            font-size: 16px;
            margin-bottom: 15px;
        }

        .profile-role {
            display: inline-block;
            padding: 8px 20px;
            border-radius: 25px;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .profile-role.superadmin {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
        }

        .profile-role.admin {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            color: white;
        }

        .profile-role.editor {
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
            color: white;
        }

        .profile-role.user {
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
            color: white;
        }

        .profile-info {
            display: flex;
            justify-content: center;
            gap: 40px;
            padding-top: 20px;
            border-top: 2px solid #e0e0e0;
            flex-wrap: wrap;
        }

        .info-item {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #666;
            font-size: 14px;
        }

        .info-item i {
            color: #667eea;
            font-size: 18px;
        }

        .content-card {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            margin-bottom: 25px;
        }

        .content-card h2 {
            color: #333;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
            font-size: 14px;
        }

        .form-group input {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 15px;
            transition: all 0.3s;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .form-group input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .form-group input:disabled {
            background: #f8f9fa;
            cursor: not-allowed;
            color: #999;
        }

        .btn {
            padding: 14px 35px;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        }

        .tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 30px;
            border-bottom: 2px solid #e0e0e0;
        }

        .tab {
            padding: 14px 28px;
            background: none;
            border: none;
            border-bottom: 3px solid transparent;
            color: #666;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .tab.active {
            color: #667eea;
            border-bottom-color: #667eea;
        }

        .tab:hover {
            color: #667eea;
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        .view-only-message {
            background: #e7f0ff;
            border: 2px dashed #667eea;
            padding: 30px;
            border-radius: 15px;
            text-align: center;
            color: #667eea;
        }

        .view-only-message i {
            font-size: 48px;
            margin-bottom: 15px;
        }

        .view-only-message h3 {
            margin-bottom: 10px;
        }

        @media (max-width: 768px) {
            .container {
                padding: 15px;
            }

            .profile-card {
                padding: 25px;
            }

            .content-card {
                padding: 25px;
            }

            .profile-info {
                flex-direction: column;
                gap: 15px;
            }

            .tabs {
                overflow-x: auto;
            }

            .tab {
                white-space: nowrap;
            }
        }
    </style>
</head>

<body>
    <?php include "../component/header.php"; ?>

    <div class="container">
        <a href="index.php" class="back-btn">
            <i class="fas fa-arrow-left"></i> Quay lại
        </a>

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

        <!-- Profile Card -->
        <div class="profile-card">
            <div class="profile-avatar-large">
                <?= strtoupper(substr($user_info['fullname'], 0, 1)) ?>
            </div>

            <h2 class="profile-name"><?= $user_info['fullname'] ?></h2>
            <p class="profile-username">@<?= $user_info['username'] ?></p>

            <span class="profile-role <?= $user_info['role'] ?>">
                <?php
                switch ($user_info['role']) {
                    case "superadmin":
                        echo "<i class='fas fa-crown'></i> Super Admin";
                        break;
                    case "admin":
                        echo "<i class='fas fa-user-shield'></i> Admin";
                        break;
                    case "editor":
                        echo "<i class='fas fa-user-edit'></i> Editor";
                        break;
                    case "user":
                        echo "<i class='fas fa-user'></i> User";
                        break;
                }
                ?>
            </span>

            <div class="profile-info">
                <div class="info-item">
                    <i class="fas fa-envelope"></i>
                    <span><?= $user_info['email'] ?></span>
                </div>
                <div class="info-item">
                    <i class="fas fa-calendar-alt"></i>
                    <span>Tham gia <?= date('d/m/Y', strtotime($user_info['created_at'])) ?></span>
                </div>
            </div>
        </div>

        <!-- Content -->
        <?php if ($is_own_profile): ?>
            <div class="content-card">
                <div class="tabs">
                    <button class="tab active" onclick="showTab('info')">
                        <i class="fas fa-user"></i> Thông tin cá nhân
                    </button>
                    <button class="tab" onclick="showTab('password')">
                        <i class="fas fa-lock"></i> Đổi mật khẩu
                    </button>
                </div>

                <!-- Tab: Thông tin cá nhân -->
                <div id="info" class="tab-content active">
                    <h2><i class="fas fa-user-edit"></i> Cập nhật thông tin</h2>
                    <form method="POST">
                        <div class="form-group">
                            <label><i class="fas fa-user"></i> Họ và tên</label>
                            <input type="text" name="fullname" value="<?= $user_info['fullname'] ?>" required>
                        </div>

                        <div class="form-group">
                            <label><i class="fas fa-envelope"></i> Email</label>
                            <input type="email" name="email" value="<?= $user_info['email'] ?>" required>
                        </div>

                        <div class="form-group">
                            <label><i class="fas fa-user-tag"></i> Username</label>
                            <input type="text" value="<?= $user_info['username'] ?>" disabled>
                        </div>

                        <button type="submit" name="cap_nhat_thong_tin" class="btn btn-primary">
                            <i class="fas fa-save"></i> Lưu thay đổi
                        </button>
                    </form>
                </div>

                <!-- Tab: Đổi mật khẩu -->
                <div id="password" class="tab-content">
                    <h2><i class="fas fa-key"></i> Đổi mật khẩu</h2>
                    <form method="POST">
                        <div class="form-group">
                            <label><i class="fas fa-lock"></i> Mật khẩu cũ</label>
                            <input type="password" name="mat_khau_cu" required>
                        </div>

                        <div class="form-group">
                            <label><i class="fas fa-key"></i> Mật khẩu mới</label>
                            <input type="password" name="mat_khau_moi" required>
                        </div>

                        <div class="form-group">
                            <label><i class="fas fa-check-circle"></i> Xác nhận mật khẩu mới</label>
                            <input type="password" name="xac_nhan_mat_khau" required>
                        </div>

                        <button type="submit" name="doi_mat_khau" class="btn btn-primary">
                            <i class="fas fa-save"></i> Đổi mật khẩu
                        </button>
                    </form>
                </div>
            </div>
        <?php else: ?>
            <!-- Xem profile người khác -->
            <div class="content-card">
                <div class="view-only-message">
                    <i class="fas fa-eye"></i>
                    <h3>Trang cá nhân của <?= $user_info['fullname'] ?></h3>
                    <p>Bạn đang xem thông tin công khai của người dùng này</p>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <script>
        function showTab(tabName) {
            // Hide all tabs
            const tabs = document.querySelectorAll('.tab-content');
            tabs.forEach(tab => tab.classList.remove('active'));

            // Remove active class from all tab buttons
            const tabButtons = document.querySelectorAll('.tab');
            tabButtons.forEach(btn => btn.classList.remove('active'));

            // Show selected tab
            document.getElementById(tabName).classList.add('active');

            // Add active class to clicked button
            event.target.classList.add('active');
        }
    </script>
</body>

</html>