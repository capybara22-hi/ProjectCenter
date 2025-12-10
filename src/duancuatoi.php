<?php
include "../database/config.php";
session_start();
ob_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
} else {
    if (isset($_POST['create_project'])) {
        $name_project = isset($_POST['project_name']) ? $_POST['project_name'] : "";
        $description = isset($_POST['project_description']) ? $_POST['project_description'] : "";
        $owner_id = $_SESSION['user']['id'];

        $insert_project = "INSERT INTO `projects`(`name`, `description`, `owner_id`) VALUES (?, ?, ?)";

        $stmt = $conn->prepare($insert_project);
        $stmt->bind_param("ssi", $name_project, $description, $owner_id);
        $stmt->execute();

        $project_id = $stmt->insert_id;

        $stmt1 = $conn->prepare("INSERT INTO `project_user`(`project_id`, `user_id`, `role_id`, `added_by`) VALUES (?, ?, (Select id_role from roles where id_role = 2), (Select id from users where  id = $owner_id))");
        $stmt1->bind_param("ii", $project_id, $owner_id);
        $stmt1->execute();

        $_SESSION['thong_bao'] = "Tạo dự án thành công!";
        header("Location: duancuatoi.php");
        exit();
    }


    $thong_bao = null;
    if (isset($_SESSION['thong_bao'])) {
        $thong_bao = $_SESSION['thong_bao'];
        unset($_SESSION['thong_bao']);
    }
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dự án của tôi</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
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

        <?php
        $owner_id = $_SESSION['user']['id'];
        $select_project = "SELECT id_project, name, description, created_at FROM `projects` WHERE owner_id = $owner_id ORDER BY created_at DESC";
        $list_project = $conn->query($select_project);

        if ($list_project->num_rows > 0) {
        ?>
            <div class="page-header">
                <div class="page-title">
                    <i class="fas fa-folder-open"></i>
                    <h1>Dự án của tôi</h1>
                </div>
                <button class="btn-create" onclick="openModal()">
                    <i class="fas fa-plus"></i>
                    Tạo dự án mới
                </button>
            </div>
            <div class="projects-grid">
                <?php
                while ($row = $list_project->fetch_assoc()) {
                ?>
                    <!-- Project Card -->
                    <div class="project-card" onclick="window.location.href='chitietduan.php?id=<?= $row['id_project'] ?>'">
                        <div class="project-header">
                            <div class="project-icon">
                                <i class="fas fa-code"></i>
                            </div>
                            <div class="project-menu">
                                <button class="menu-btn">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                            </div>
                        </div>
                        <h3 class="project-title"><?= $row['name'] ?></h3>
                        <p class="project-description">
                            <?= $row['description'] ?>
                        </p>
                        <div class="project-meta">
                            <div class="project-date">
                                <i class="far fa-calendar"></i>
                                <span><?= date('d/m/Y', strtotime($row['created_at'])) ?></span>
                            </div>
                            <!-- <span class="project-status status-active">Đang thực hiện</span> -->
                        </div>
                    </div>
                <?php
                }
                ?>
            </div>
        <?php
        } else {
        ?>
            <!-- Empty State -->
            <div class="empty-state">
                <i class="fas fa-folder-open"></i>
                <h2>Chưa có dự án nào</h2>
                <p>Bắt đầu tạo dự án đầu tiên của bạn ngay hôm nay!</p>
                <button class="btn-create" onclick="openModal()">
                    <i class="fas fa-plus"></i>
                    Tạo dự án mới
                </button>
            </div>
        <?php
        }
        ?>



    </div>

    <!-- Modal Tạo Dự Án -->
    <div id="projectModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2><i class="fas fa-plus-circle"></i> Tạo dự án mới</h2>
                <button class="close-btn" onclick="closeModal()">&times;</button>
            </div>

            <form id="projectForm" action="" method="POST">
                <div class="form-group">
                    <label><i class="fas fa-heading"></i> Tên dự án *</label>
                    <input type="text" name="project_name" placeholder="Nhập tên dự án" required>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-align-left"></i> Mô tả</label>
                    <textarea name="project_description" placeholder="Mô tả chi tiết về dự án của bạn" required></textarea>
                </div>

                <!-- <div class="form-group">
                    <label><i class="fas fa-icons"></i> Icon dự án</label>
                    <select name="project_icon">
                        <option value="fa-code">Code</option>
                        <option value="fa-mobile-alt">Mobile</option>
                        <option value="fa-shopping-cart">Shopping</option>
                        <option value="fa-graduation-cap">Education</option>
                        <option value="fa-heart">Health</option>
                        <option value="fa-music">Music</option>
                        <option value="fa-gamepad">Game</option>
                        <option value="fa-chart-line">Analytics</option>
                    </select>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-flag"></i> Trạng thái</label>
                    <select name="project_status">
                        <option value="pending">Đang lên kế hoạch</option>
                        <option value="active">Đang thực hiện</option>
                        <option value="completed">Hoàn thành</option>
                    </select>
                </div> -->

                <div class="form-actions">
                    <button type="button" class="btn btn-secondary" onclick="closeModal()">
                        <i class="fas fa-times"></i> Hủy
                    </button>
                    <button type="submit" name="create_project" class="btn btn-primary">
                        <i class="fas fa-save"></i> Tạo dự án
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openModal() {
            document.getElementById('projectModal').classList.add('active');
        }

        function closeModal() {
            document.getElementById('projectModal').classList.remove('active');
            document.getElementById('projectForm').reset();
        }

        // Hiển thị thông báo sau khi trang load
        <?php if (isset($thong_bao)): ?>
            window.onload = function() {
                alert("<?php echo $thong_bao; ?>");
            };
        <?php endif; ?>

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('projectModal');
            if (event.target === modal) {
                closeModal();
            }
        }
    </script>
</body>

</html>