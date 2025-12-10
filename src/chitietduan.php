<?php
include "../database/config.php";
session_start();
ob_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
} else {
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <title>Document</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f7fa;
            min-height: 100vh;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .page-header {
            background: white;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .page-title {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .page-title i {
            font-size: 36px;
            color: #667eea;
        }

        .page-title h1 {
            font-size: 32px;
            color: #333;
        }

        .btn-create {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 14px 30px;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            transition: all 0.3s;
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .btn-create:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.6);
        }

        .projects-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }

        .project-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            transition: all 0.3s;
            cursor: pointer;
        }

        .project-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
        }

        .project-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 15px;
        }

        .project-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
        }

        .project-menu {
            position: relative;
        }

        .menu-btn {
            background: none;
            border: none;
            color: #999;
            font-size: 20px;
            cursor: pointer;
            padding: 5px;
            transition: color 0.3s;
        }

        .menu-btn:hover {
            color: #667eea;
        }

        .project-title {
            font-size: 20px;
            font-weight: 700;
            color: #333;
            margin-bottom: 10px;
        }

        .project-description {
            color: #666;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 15px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .project-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 15px;
            border-top: 2px solid #f0f0f0;
        }

        .project-date {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #999;
            font-size: 13px;
        }

        .project-status {
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-active {
            background: #d4edda;
            color: #155724;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
        }

        .status-completed {
            background: #cce5ff;
            color: #004085;
        }

        .empty-state {
            background: white;
            border-radius: 15px;
            padding: 60px 30px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .empty-state i {
            font-size: 80px;
            color: #e0e0e0;
            margin-bottom: 20px;
        }

        .empty-state h2 {
            color: #333;
            margin-bottom: 10px;
        }

        .empty-state p {
            color: #666;
            margin-bottom: 30px;
        }

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .modal.active {
            display: flex;
        }

        .modal-content {
            background: white;
            border-radius: 15px;
            padding: 40px;
            max-width: 600px;
            width: 100%;
            max-height: 90vh;
            overflow-y: auto;
            animation: slideUp 0.3s ease;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .modal-header h2 {
            color: #333;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .close-btn {
            background: none;
            border: none;
            font-size: 28px;
            color: #999;
            cursor: pointer;
            transition: color 0.3s;
        }

        .close-btn:hover {
            color: #667eea;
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

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 15px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            transition: all 0.3s;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 120px;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .form-actions {
            display: flex;
            gap: 15px;
            justify-content: flex-end;
            margin-top: 30px;
        }

        .btn {
            padding: 14px 30px;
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

        .btn-secondary {
            background: #f0f0f0;
            color: #666;
        }

        .btn-secondary:hover {
            background: #e0e0e0;
        }

        @media (max-width: 768px) {
            .page-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .projects-grid {
                grid-template-columns: 1fr;
            }

            .modal-content {
                padding: 25px;
            }
        }
    </style>
</head>

<body>
    <?php include "../component/header.php"; ?>

    <div class="container">
        <!-- Breadcrumb -->
        <div style="margin-bottom: 20px;">
            <a href="duancuatoi.php" style="color: #667eea; text-decoration: none; font-weight: 600;">
                <i class="fas fa-arrow-left"></i> Quay lại danh sách dự án
            </a>
        </div>

        <!-- Project Header -->
        <div class="page-header">
            <div class="page-title">
                <div class="project-icon">
                    <i class="fas fa-code"></i>
                </div>
                <div>
                    <h1>Website Quản lý Thư viện</h1>
                    <p style="color: #666; font-size: 14px; margin-top: 5px;">
                        <i class="fas fa-user"></i> Chủ sở hữu: Nguyễn Văn A
                        &nbsp;&nbsp;|&nbsp;&nbsp;
                        <i class="far fa-calendar"></i> Tạo ngày: 10/12/2025
                    </p>
                </div>
            </div>
            <div>
                <button class="btn-create" onclick="alert('Chức năng đang phát triển')">
                    <i class="fas fa-cog"></i> Cài đặt
                </button>
            </div>
        </div>

        <!-- Project Content -->
        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px; margin-bottom: 30px;">
            <!-- Main Content -->
            <div>
                <!-- Description Card -->
                <div class="project-card" style="margin-bottom: 25px;">
                    <h2 style="display: flex; align-items: center; gap: 10px; margin-bottom: 20px; color: #333;">
                        <i class="fas fa-align-left"></i> Mô tả dự án
                    </h2>
                    <p style="color: #666; line-height: 1.8;">
                        Xây dựng hệ thống quản lý thư viện trực tuyến với đầy đủ tính năng mượn trả sách, quản lý độc giả và thống kê.<br>
                        Dự án sử dụng công nghệ PHP và MySQL, giao diện thân thiện với người dùng.
                    </p>
                </div>

                <!-- Tasks Section -->
                <div class="project-card">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                        <h2 style="display: flex; align-items: center; gap: 10px; color: #333;">
                            <i class="fas fa-tasks"></i> Danh sách công việc
                        </h2>
                        <button class="btn" style="background: #667eea; color: white; padding: 10px 20px;" onclick="alert('Chức năng đang phát triển')">
                            <i class="fas fa-plus"></i> Thêm công việc
                        </button>
                    </div>

                    <div class="empty-state" style="padding: 40px 20px;">
                        <i class="fas fa-clipboard-list"></i>
                        <h3 style="font-size: 18px;">Chưa có công việc nào</h3>
                        <p style="font-size: 14px;">Bắt đầu thêm công việc cho dự án của bạn</p>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div>
                <!-- Project Info Card -->
                <div class="project-card" style="margin-bottom: 25px;">
                    <h3 style="display: flex; align-items: center; gap: 10px; margin-bottom: 20px; color: #333;">
                        <i class="fas fa-info-circle"></i> Thông tin dự án
                    </h3>
                    <div style="display: flex; flex-direction: column; gap: 15px;">
                        <div style="display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #f0f0f0;">
                            <span style="color: #999; font-size: 14px;">ID:</span>
                            <span style="color: #333; font-weight: 600;">#1</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #f0f0f0;">
                            <span style="color: #999; font-size: 14px;">Ngày tạo:</span>
                            <span style="color: #333; font-weight: 600;">10/12/2025</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #f0f0f0;">
                            <span style="color: #999; font-size: 14px;">Cập nhật:</span>
                            <span style="color: #333; font-weight: 600;">10/12/2025</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; padding: 10px 0;">
                            <span style="color: #999; font-size: 14px;">Chủ sở hữu:</span>
                            <span style="color: #333; font-weight: 600;">Nguyễn Văn A</span>
                        </div>
                    </div>
                </div>

                <!-- Team Members Card -->
                <div class="project-card" style="margin-bottom: 25px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                        <h3 style="display: flex; align-items: center; gap: 10px; color: #333;">
                            <i class="fas fa-users"></i> Thành viên
                        </h3>
                        <button style="background: none; border: none; color: #667eea; cursor: pointer; font-size: 20px;" onclick="alert('Chức năng đang phát triển')">
                            <i class="fas fa-user-plus"></i>
                        </button>
                    </div>
                    <div style="display: flex; flex-direction: column; gap: 10px;">
                        <div style="display: flex; align-items: center; gap: 10px; padding: 10px; background: #f8f9fa; border-radius: 8px;">
                            <div style="width: 40px; height: 40px; border-radius: 50%; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">
                                N
                            </div>
                            <div style="flex: 1;">
                                <div style="font-weight: 600; color: #333;">Nguyễn Văn A</div>
                                <div style="font-size: 12px; color: #999;">Chủ dự án</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Actions Card -->
                <div class="project-card">
                    <h3 style="display: flex; align-items: center; gap: 10px; margin-bottom: 20px; color: #333;">
                        <i class="fas fa-bolt"></i> Hành động nhanh
                    </h3>
                    <div style="display: flex; flex-direction: column; gap: 10px;">
                        <button class="btn-secondary" style="width: 100%; justify-content: flex-start;" onclick="alert('Chức năng đang phát triển')">
                            <i class="fas fa-edit"></i> Chỉnh sửa dự án
                        </button>
                        <button class="btn-secondary" style="width: 100%; justify-content: flex-start;" onclick="alert('Chức năng đang phát triển')">
                            <i class="fas fa-share-alt"></i> Chia sẻ dự án
                        </button>
                        <button class="btn-secondary" style="width: 100%; justify-content: flex-start; color: #dc3545;" onclick="if(confirm('Bạn có chắc muốn xóa dự án này?')) alert('Chức năng đang phát triển')">
                            <i class="fas fa-trash"></i> Xóa dự án
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        @media (max-width: 768px) {
            div[style*="grid-template-columns: 2fr 1fr"] {
                grid-template-columns: 1fr !important;
            }
        }
    </style>
</body>

</html>