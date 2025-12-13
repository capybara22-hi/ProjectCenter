<?php
include "../database/config.php";
include "../component/function.php";
include "../src/themcongviec.php";
include "../src/checkrole.php";


if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
} else {
    $sql = "SELECT `id`, `fullname`, `email` FROM `users`";
    $stmt = $conn->query($sql);

    $sql_roles = "SELECT `id_role`, `name_role` FROM `roles` WHERE id_role != 1";
    $result = $conn->query($sql_roles);

    if (isset($_POST['add_member'])) {
        $user_id = isset($_POST['user_id']) ? $_POST['user_id'] : '';
        $role_id = isset($_POST['role_id']) ? $_POST['role_id'] : '';

        $sql1 = "INSERT INTO `project_user`(`project_id`, `user_id`, `role_id`, `added_by`) VALUES (?, ?, ?, ?)";
        $insert_member = $conn->prepare($sql1);
        $insert_member->bind_param("iiii", $_GET['id'], $user_id, $role_id, $_SESSION['user']['id']);
        $insert_member->execute();
    }

    // Truy vấn danh sách thành viên trong dự án
    $sql_list_member = $conn->query("SELECT `user_id`, `fullname`, `email`, name_role FROM project_user JOIN users on project_user.user_id = users.id JOIN roles on project_user.role_id = roles.id_role  WHERE project_id = $_GET[id]");

    // Lấy ra thông tin dự án
    $sql_infor_project = $conn->query("SELECT `id_project`, `name`, `description`, `owner_id`, `created_at` FROM `projects` WHERE id_project = $_GET[id]");
    if ($sql_infor_project->num_rows > 0) {
        $row = $sql_infor_project->fetch_assoc();
    }

    $sql_for_task = $conn->query("SELECT * FROM `project_notes` JOIN `status` on project_notes.trang_thai = status.id_status WHERE project_id = $_GET[id]");

    // Lấy ra name_role cảu người dùng hiện tại trong dự án
    $name_role = getRole($conn, $_GET['id'], $_SESSION['user']['id']);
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
                    <h1><?php echo $row['name'] ?></h1>
                    <p style="color: #666; font-size: 14px; margin-top: 5px;">
                        <i class="fas fa-user"></i>
                        Chủ sở hữu: <?= $row['owner_id'] ?>
                        &nbsp;&nbsp;|&nbsp;&nbsp;
                        <i class="far fa-calendar"></i>
                        Tạo ngày: <?= $row['created_at'] ?>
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
                        <?= $row['description'] ?>
                    </p>
                </div>

                <!-- Tasks Section -->
                <div class="project-card">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                        <h2 style="display: flex; align-items: center; gap: 10px; color: #333;">
                            <i class="fas fa-tasks"></i> Danh sách công việc
                        </h2>
                        <?php
                        if ($name_role == "owner") {
                        ?>
                            <button class="btn" style="background: #667eea; color: white; padding: 10px 20px;" onclick="openAddTaskModal()">
                                <i class="fas fa-plus"></i> Thêm công việc
                            </button>
                        <?php
                        }
                        ?>

                    </div>

                    <!-- Task List -->
                    <div style="display: flex; flex-direction: column; gap: 15px;">
                        <!-- Task 1 -->
                        <?php
                        if ($sql_for_task->num_rows > 0) {
                            while ($row_task = $sql_for_task->fetch_assoc()) {
                        ?>
                                <div class="task-item" style="background: #f8f9fa; border-radius: 12px; padding: 20px; border-left: 4px solid #ffc107;">
                                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px;">
                                        <div style="flex: 1;">
                                            <h3 style="font-size: 16px; font-weight: 600; color: #333; margin-bottom: 8px;">
                                                <i class="fas fa-circle" style="font-size: 8px; color: #ffc107; margin-right: 8px;"></i>
                                                <?= $row_task['name_task'] ?>
                                            </h3>
                                            <p style="color: #666; font-size: 14px; margin-bottom: 10px;"><?= $row_task['description'] ?></p>
                                            <div style="display: flex; gap: 15px; flex-wrap: wrap; align-items: center;">
                                                <span style="font-size: 12px; color: #999;">
                                                    <i class="far fa-calendar"></i> <?= $row_task['updated_at'] ?>
                                                </span>
                                                <div class="status-select" style="padding: 4px 10px; border: 2px solid #ffc107; border-radius: 15px; font-size: 11px; font-weight: 600; background: #fff; color: #856404; cursor: pointer;">
                                                    <?= $row_task['name_status'] ?>
                                                </div>
                                            </div>
                                        </div>


                                        <div style="display: flex; gap: 8px; margin-left: 15px;">
                                            <button class="action-btn" onclick="openEditTaskModal(1, 'Thiết kế giao diện trang chủ', 'Tạo mockup và thiết kế UI/UX cho trang chủ của hệ thống', 'Cần tham khảo các website tương tự để có ý tưởng tốt nhất', 'pending', '2', '2025-12-10')" title="Chỉnh sửa" style="background: none; border: none; color: #667eea; cursor: pointer; font-size: 16px; padding: 5px;">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <?php
                                            if ($name_role == "owner") {
                                            ?>
                                                <button class="action-btn" onclick="if(confirm('Xác nhận xóa công việc này?')) { window.location.href='xoacongviec.php?id=<?= $_GET['id'] ?>&id_task=<?= $row_task['id'] ?>'; }" title="Xóa" style="background: none; border: none; color: #dc3545; cursor: pointer; font-size: 16px; padding: 5px;">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            <?php
                                            }
                                            ?>
                                        </div>

                                    </div>
                                </div>
                        <?php
                            }
                        }
                        ?>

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
                <div class="project-card" style="margin-bottom: 25px;" onclick="openAddMemberModal()">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                        <h3 style="display: flex; align-items: center; gap: 10px; color: #333;">
                            <i class="fas fa-users"></i> Thành viên
                        </h3>
                        <button style="background: none; border: none; color: #667eea; cursor: pointer; font-size: 20px;">
                            <i class="fas fa-user-plus"></i>
                        </button>
                    </div>
                    <div style="display: flex; flex-direction: column; gap: 10px;">

                        <!-- <div style="font-weight: 600; color: #333;">Nguyễn Văn A</div>
                                <div style="font-size: 12px; color: #999;">Chủ dự án</div> -->
                        <?php
                        if ($sql_list_member->num_rows > 0) {
                            while ($row = $sql_list_member->fetch_assoc()) {
                                echo "
                                <div style='display: flex; align-items: center; gap: 10px; padding: 10px; background: #f8f9fa; border-radius: 8px;'>
                                    <div style='width: 40px; height: 40px; border-radius: 50%; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;'>
                                        N
                                    </div>
                                    <div style='flex: 1;'>
                                            <div style = 'font-weight: 600; color: #333'>$row[fullname]</div>
                                            <div style = 'font-size: 12px; color: #999; font-style: italic'>$row[name_role]</div>
                                    </div>
                                </div>
                                ";
                            }
                        }
                        ?>

                    </div>
                </div>


            </div>
        </div>
    </div>

    <!-- Modal Thêm Thành Viên -->
    <div id="addMemberModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2><i class="fas fa-user-plus"></i> Thêm thành viên vào dự án</h2>
                <button class="close-btn" onclick="closeAddMemberModal()">&times;</button>
            </div>

            <form id="addMemberForm" method="POST">
                <div class="form-group">
                    <label><i class="fas fa-user"></i> Chọn thành viên *</label>
                    <select name="user_id" required>
                        <option value="">-- Chọn thành viên --</option>
                        <?php
                        if ($stmt->num_rows > 0) {
                            while ($row = $stmt->fetch_assoc()) {
                                if ($row['id'] == 1 || $row['id'] == $_SESSION['user']['id']) {
                                    continue;
                                }
                                echo "<option value='$row[id]'>$row[fullname] ($row[email])</option>";
                            }
                        }
                        ?>
                    </select>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-user-tag"></i> Vai trò *</label>
                    <select name="role_id" required>
                        <option value="">-- Chọn vai trò --</option>
                        <?php
                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                echo "<option value='$row[id_role]'>$row[name_role]</option>";
                            }
                        }
                        ?>
                    </select>
                </div>

                <div class="form-actions">
                    <button type="button" class="btn btn-secondary" onclick="closeAddMemberModal()">
                        <i class="fas fa-times"></i> Hủy
                    </button>
                    <button type="submit" name="add_member" class="btn btn-primary">
                        <i class="fas fa-user-plus"></i> Thêm thành viên
                    </button>
                </div>
            </form>

            <!-- Danh sách thành viên hiện tại -->
            <div style="margin-top: 30px; padding-top: 30px; border-top: 2px solid #e0e0e0;">
                <h3 style="display: flex; align-items: center; gap: 10px; margin-bottom: 20px; color: #333;">
                    <i class="fas fa-users"></i> Thành viên trong dự án (5)
                </h3>

                <div style="display: flex; flex-direction: column; gap: 10px; max-height: 300px;">
                    <?php
                    // Reset con trỏ kết quả về đầu để lặp lại
                    $sql_list_member->data_seek(0);

                    if ($sql_list_member->num_rows > 0) {
                        while ($row = $sql_list_member->fetch_assoc()) {
                            echo "
                                <div style='display: flex; align-items: center; gap: 12px; padding: 12px; background: #f8f9fa; border-radius: 10px; border-left: 3px solid #667eea;'>
                                    <div style='width: 45px; height: 45px; border-radius: 50%; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 16px;'>
                                        N
                                    </div>
                                    <div style='flex: 1;'>
                                        <div style='font-weight: 600; color: #333; font-size: 15px;'>$row[fullname]</div>
                                        <div style='font-size: 12px; color: #999;'>$row[email]</div>
                                    </div>
                                    <div style='display: flex; align-items: center; gap: 10px;'>
                                        <span style='padding: 5px 12px; background: #17a2b8; color: white; border-radius: 15px; font-size: 11px; font-weight: 600;'>
                                        <i class='fas fa-crown'></i> $row[name_role]
                                        </span>
                                    </div>
                                </div>
                            ";
                        }
                    }
                    ?>
                    <!-- Member 1 - Owner -->


                    <!-- Member 2 -->
                    <!-- <div style="display: flex; align-items: center; gap: 12px; padding: 12px; background: #f8f9fa; border-radius: 10px;">
                        <div style="width: 45px; height: 45px; border-radius: 50%; background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 16px;">
                            T
                        </div>
                        <div style="flex: 1;">
                            <div style="font-weight: 600; color: #333; font-size: 15px;">Trần Thị B</div>
                            <div style="font-size: 12px; color: #999;">tranthib@gmail.com</div>
                        </div>
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <span style="padding: 5px 12px; background: #28a745; color: white; border-radius: 15px; font-size: 11px; font-weight: 600;">
                                Quản trị viên
                            </span>
                            <button class="btn-delete-member" onclick="if(confirm('Bạn có chắc muốn xóa thành viên này?')) alert('Xóa thành công!')" style="background: none; border: none; color: #dc3545; cursor: pointer; font-size: 18px; padding: 5px;">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </div>
                    </div> -->

                    <!-- Member 3 -->
                    <!-- <div style="display: flex; align-items: center; gap: 12px; padding: 12px; background: #f8f9fa; border-radius: 10px;">
                        <div style="width: 45px; height: 45px; border-radius: 50%; background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 16px;">
                            L
                        </div>
                        <div style="flex: 1;">
                            <div style="font-weight: 600; color: #333; font-size: 15px;">Lê Văn C</div>
                            <div style="font-size: 12px; color: #999;">levanc@gmail.com</div>
                        </div>
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <span style="padding: 5px 12px; background: #17a2b8; color: white; border-radius: 15px; font-size: 11px; font-weight: 600;">
                                Thành viên
                            </span>
                            <button class="btn-delete-member" onclick="if(confirm('Bạn có chắc muốn xóa thành viên này?')) alert('Xóa thành công!')" style="background: none; border: none; color: #dc3545; cursor: pointer; font-size: 18px; padding: 5px;">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </div>
                    </div> -->

                    <!-- Member 4 -->
                    <!-- <div style="display: flex; align-items: center; gap: 12px; padding: 12px; background: #f8f9fa; border-radius: 10px;">
                        <div style="width: 45px; height: 45px; border-radius: 50%; background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 16px;">
                            P
                        </div>
                        <div style="flex: 1;">
                            <div style="font-weight: 600; color: #333; font-size: 15px;">Phạm Thị D</div>
                            <div style="font-size: 12px; color: #999;">phamthid@gmail.com</div>
                        </div>
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <span style="padding: 5px 12px; background: #17a2b8; color: white; border-radius: 15px; font-size: 11px; font-weight: 600;">
                                Thành viên
                            </span>
                            <button class="btn-delete-member" onclick="if(confirm('Bạn có chắc muốn xóa thành viên này?')) alert('Xóa thành công!')" style="background: none; border: none; color: #dc3545; cursor: pointer; font-size: 18px; padding: 5px;">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </div>
                    </div> -->

                    <!-- Member 5 -->
                    <!-- <div style="display: flex; align-items: center; gap: 12px; padding: 12px; background: #f8f9fa; border-radius: 10px;">
                        <div style="width: 45px; height: 45px; border-radius: 50%; background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 16px;">
                            H
                        </div>
                        <div style="flex: 1;">
                            <div style="font-weight: 600; color: #333; font-size: 15px;">Hoàng Văn E</div>
                            <div style="font-size: 12px; color: #999;">hoangvane@gmail.com</div>
                        </div>
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <span style="padding: 5px 12px; background: #6c757d; color: white; border-radius: 15px; font-size: 11px; font-weight: 600;">
                                Người xem
                            </span>
                            <button class="btn-delete-member" onclick="if(confirm('Bạn có chắc muốn xóa thành viên này?')) alert('Xóa thành công!')" style="background: none; border: none; color: #dc3545; cursor: pointer; font-size: 18px; padding: 5px;">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </div>
                    </div> -->
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Thêm Công Việc -->
    <div id="addTaskModal" class="modal">
        <div class="modal-content" style="max-width: 700px;">
            <div class="modal-header">
                <h2><i class="fas fa-tasks"></i> Thêm công việc mới</h2>
                <button class="close-btn" onclick="closeAddTaskModal()">&times;</button>
            </div>

            <form id="addTaskForm" method="POST" action="themcongviec.php">
                <input type="hidden" name="project_id" value="<?php echo $_GET['id']; ?>">

                <div class="form-group">
                    <label><i class="fas fa-heading"></i> Tên công việc *</label>
                    <input type="text" name="task_name" placeholder="Nhập tên công việc" required>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-align-left"></i> Mô tả công việc *</label>
                    <textarea name="task_description" placeholder="Mô tả chi tiết về công việc" required style="min-height: 200px;"></textarea>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-info-circle"></i> Trạng thái ban đầu</label>
                    <select name="task_status">
                        <option value="1" selected>Đang chờ xử lý</option>
                    </select>
                </div>

                <div class="form-actions">
                    <button type="button" class="btn btn-secondary" onclick="closeAddTaskModal()">
                        <i class="fas fa-times"></i> Hủy
                    </button>
                    <button type="submit" name="add_task" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Thêm công việc
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Chỉnh Sửa Công Việc -->
    <div id="editTaskModal" class="modal">
        <div class="modal-content" style="max-width: 700px;">
            <div class="modal-header">
                <h2><i class="fas fa-edit"></i> Chỉnh sửa công việc</h2>
                <button class="close-btn" onclick="closeEditTaskModal()">&times;</button>
            </div>

            <form id="editTaskForm" method="POST">
                <input type="hidden" id="edit_task_id" name="task_id">

                <?php
                if ($name_role == "owner") {
                ?>
                    <div class="form-group">
                        <label><i class="fas fa-heading"></i> Tên công việc *</label>
                        <input type="text" id="edit_task_name" name="task_name" placeholder="Nhập tên công việc" required>
                    </div>

                    <div class="form-group">
                        <label><i class="fas fa-align-left"></i> Mô tả công việc *</label>
                        <textarea id="edit_task_description" name="task_description" placeholder="Mô tả chi tiết về công việc" required style="min-height: 80px;"></textarea>
                    </div>
                <?php
                }
                ?>

                <div class="form-group">
                    <label><i class="fas fa-lightbulb"></i> Ý tưởng & Ghi chú</label>

                    <!-- Danh sách ý tưởng -->
                    <div id="editNotesList" style="background: #f8f9fa; border: 1px solid #e0e0e0; border-radius: 8px; padding: 15px; min-height: 300px; max-height: 400px; overflow-y: auto; margin-bottom: 10px;">
                        <!-- Sample notes -->
                        <div class="note-item" style="display: flex; gap: 10px; margin-bottom: 12px; padding-bottom: 12px; border-bottom: 1px solid #e0e0e0;">
                            <div style="width: 32px; height: 32px; border-radius: 50%; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 12px; flex-shrink: 0;">
                                N
                            </div>
                            <div style="flex: 1;">
                                <div style="font-weight: 600; font-size: 13px; color: #333; margin-bottom: 2px;">Nguyễn Văn A <span style="font-weight: 400; color: #999; font-size: 11px;">• 10/12/2025 14:30</span></div>
                                <div style="font-size: 13px; color: #666;">Cần tham khảo các website tương tự để có ý tưởng tốt nhất</div>
                            </div>
                        </div>
                        <div class="note-item" style="display: flex; gap: 10px; margin-bottom: 12px;">
                            <div style="width: 32px; height: 32px; border-radius: 50%; background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 12px; flex-shrink: 0;">
                                T
                            </div>
                            <div style="flex: 1;">
                                <div style="font-weight: 600; font-size: 13px; color: #333; margin-bottom: 2px;">Trần Thị B <span style="font-weight: 400; color: #999; font-size: 11px;">• 10/12/2025 15:20</span></div>
                                <div style="font-size: 13px; color: #666;">Đồng ý, có thể tham khảo Material Design</div>
                            </div>
                        </div>
                    </div>

                    <!-- Input thêm ý tưởng -->
                    <?php
                    if ($name_role != "viewer") {
                    ?>
                        <div style="display: flex; gap: 10px; align-items: flex-start;">
                            <textarea id="editNoteInput" placeholder="Nhập ý tưởng hoặc ghi chú..." style="flex: 1; padding: 10px; border: 1px solid #e0e0e0; border-radius: 6px; font-size: 14px; min-height: 80px; resize: vertical;"></textarea>
                            <button type="button" onclick="addEditNote()" style="background: #667eea; color: white; border: none; padding: 10px 20px; border-radius: 6px; cursor: pointer; font-weight: 600; height: fit-content;">
                                <i class="fas fa-plus"></i> Thêm
                            </button>
                        </div>
                    <?php
                    }
                    ?>

                </div>

                <?php
                if ($name_role != "viewer") {
                ?>
                    <?php
                    if ($name_role == "owner") {
                    ?>
                        <div class="form-group">
                            <label><i class="fas fa-info-circle"></i> Trạng thái</label>
                            <select id="edit_task_status" name="task_status">
                                <option value="pending">Đang chờ xử lý</option>
                                <option value="confirmed">Đã xác nhận</option>
                                <option value="processing">Đang xử lý</option>
                                <option value="completed">Đã giải quyết</option>
                            </select>
                        </div>
                    <?php
                    }
                    ?>


                    <div class="form-actions">
                        <button type="button" class="btn btn-secondary" onclick="closeEditTaskModal()">
                            <i class="fas fa-times"></i> Hủy
                        </button>
                        <button type="submit" name="edit_task" class="btn btn-primary">
                            <i class="fas fa-save"></i> Lưu thay đổi
                        </button>
                    </div>
                <?php
                }
                ?>

            </form>
        </div>
    </div>

    <style>
        @media (max-width: 768px) {
            div[style*="grid-template-columns: 2fr 1fr"] {
                grid-template-columns: 1fr !important;
            }
        }

        /* Custom styles for select */
        select {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23667eea' d='M6 9L1 4h10z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 15px center;
        }

        small {
            font-size: 12px;
        }

        .btn-delete-member:hover {
            transform: scale(1.1);
            transition: all 0.2s;
        }

        /* Task Item Styles */
        .task-item {
            transition: all 0.3s;
            position: relative;
        }

        .task-item:hover {
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.1);
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-5px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .action-btn {
            transition: all 0.2s;
        }

        .action-btn:hover {
            transform: scale(1.2);
        }

        .status-select {
            transition: all 0.3s;
        }

        .status-select:hover {
            box-shadow: 0 2px 8px rgba(102, 126, 234, 0.3);
        }

        .status-select:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.2);
        }

        /* Custom scrollbar for member list */
        div[style*="max-height: 300px"]::-webkit-scrollbar {
            width: 6px;
        }

        div[style*="max-height: 300px"]::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        div[style*="max-height: 300px"]::-webkit-scrollbar-thumb {
            background: #667eea;
            border-radius: 10px;
        }

        div[style*="max-height: 300px"]::-webkit-scrollbar-thumb:hover {
            background: #5568d3;
        }
    </style>

    <script>
        function openAddMemberModal() {
            document.getElementById('addMemberModal').classList.add('active');
        }

        function closeAddMemberModal() {
            document.getElementById('addMemberModal').classList.remove('active');
            document.getElementById('addMemberForm').reset();
        }

        function openAddTaskModal() {
            document.getElementById('addTaskModal').classList.add('active');
        }

        function closeAddTaskModal() {
            document.getElementById('addTaskModal').classList.remove('active');
            document.getElementById('addTaskForm').reset();
        }

        function openEditTaskModal(taskId, taskName, taskDesc, taskNote, taskStatus, assignedTo, dueDate) {
            document.getElementById('editTaskModal').classList.add('active');

            // Điền dữ liệu vào form
            document.getElementById('edit_task_id').value = taskId;
            document.getElementById('edit_task_name').value = taskName;
            document.getElementById('edit_task_description').value = taskDesc;
            document.getElementById('edit_task_status').value = taskStatus;
            document.getElementById('edit_assigned_to').value = assignedTo;
            document.getElementById('edit_due_date').value = dueDate;

            // Focus vào ô input ghi chú sau 300ms
            setTimeout(() => {
                document.getElementById('editNoteInput').focus();
            }, 300);
        }

        function addNote() {
            const input = document.getElementById('noteInput');
            const noteText = input.value.trim();

            if (noteText === '') return;

            const notesList = document.getElementById('notesList');

            // Remove empty state if exists
            const emptyState = notesList.querySelector('.empty-state');
            if (emptyState) {
                emptyState.remove();
            }

            // Create note element
            const noteItem = document.createElement('div');
            noteItem.className = 'note-item';
            noteItem.style.cssText = 'display: flex; gap: 10px; margin-bottom: 12px; padding-bottom: 12px; border-bottom: 1px solid #e0e0e0;';

            const now = new Date();
            const timeStr = now.toLocaleDateString('vi-VN') + ' ' + now.toLocaleTimeString('vi-VN', {
                hour: '2-digit',
                minute: '2-digit'
            });

            noteItem.innerHTML = `
                <div style="width: 32px; height: 32px; border-radius: 50%; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 12px; flex-shrink: 0;">
                    <?php echo strtoupper(substr($_SESSION['user']['fullname'], 0, 1)); ?>
                </div>
                <div style="flex: 1;">
                    <div style="font-weight: 600; font-size: 13px; color: #333; margin-bottom: 2px;">
                        <?php echo htmlspecialchars($_SESSION['user']['fullname']); ?> 
                        <span style="font-weight: 400; color: #999; font-size: 11px;">• ${timeStr}</span>
                    </div>
                    <div style="font-size: 13px; color: #666;">${noteText}</div>
                </div>
            `;

            notesList.appendChild(noteItem);
            input.value = '';
            input.focus();

            // Scroll to bottom
            notesList.scrollTop = notesList.scrollHeight;
        }

        function addEditNote() {
            const input = document.getElementById('editNoteInput');
            const noteText = input.value.trim();

            if (noteText === '') return;

            const notesList = document.getElementById('editNotesList');

            // Create note element
            const noteItem = document.createElement('div');
            noteItem.className = 'note-item';
            noteItem.style.cssText = 'display: flex; gap: 10px; margin-bottom: 12px; padding-bottom: 12px; border-bottom: 1px solid #e0e0e0;';

            const now = new Date();
            const timeStr = now.toLocaleDateString('vi-VN') + ' ' + now.toLocaleTimeString('vi-VN', {
                hour: '2-digit',
                minute: '2-digit'
            });

            noteItem.innerHTML = `
                <div style="width: 32px; height: 32px; border-radius: 50%; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 12px; flex-shrink: 0;">
                    <?php echo strtoupper(substr($_SESSION['user']['fullname'], 0, 1)); ?>
                </div>
                <div style="flex: 1;">
                    <div style="font-weight: 600; font-size: 13px; color: #333; margin-bottom: 2px;">
                        <?php echo htmlspecialchars($_SESSION['user']['fullname']); ?> 
                        <span style="font-weight: 400; color: #999; font-size: 11px;">• ${timeStr}</span>
                    </div>
                    <div style="font-size: 13px; color: #666;">${noteText}</div>
                </div>
            `;

            notesList.appendChild(noteItem);
            input.value = '';
            input.focus();

            // Scroll to bottom
            notesList.scrollTop = notesList.scrollHeight;
        }

        // Allow pressing Ctrl+Enter to add note in textarea
        document.addEventListener('DOMContentLoaded', function() {
            const noteInput = document.getElementById('noteInput');
            if (noteInput) {
                noteInput.addEventListener('keydown', function(e) {
                    if (e.key === 'Enter' && e.ctrlKey) {
                        e.preventDefault();
                        addNote();
                    }
                });
            }

            const editNoteInput = document.getElementById('editNoteInput');
            if (editNoteInput) {
                editNoteInput.addEventListener('keydown', function(e) {
                    if (e.key === 'Enter' && e.ctrlKey) {
                        e.preventDefault();
                        addEditNote();
                    }
                });
            }
        });

        function closeEditTaskModal() {
            document.getElementById('editTaskModal').classList.remove('active');
            document.getElementById('editTaskForm').reset();
        }

        // Close modal when clicking outside
        window.addEventListener('click', function(event) {
            const memberModal = document.getElementById('addMemberModal');
            const taskModal = document.getElementById('addTaskModal');
            const editTaskModal = document.getElementById('editTaskModal');

            if (event.target === memberModal) {
                closeAddMemberModal();
            }
            if (event.target === taskModal) {
                closeAddTaskModal();
            }
            if (event.target === editTaskModal) {
                closeEditTaskModal();
            }
        });

        // document.getElementById('addMemberForm').addEventListener('submit', function(e) {
        //     e.preventDefault();
        //     alert('Chức năng thêm thành viên sẽ được xử lý bằng PHP!');
        //     closeAddMemberModal();
        // });
    </script>
</body>

</html>