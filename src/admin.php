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

// Kiểm tra quyền truy cập - Chỉ superadmin và admin
if ($user['role'] !== 'superadmin') {
    echo "<script>alert('Bạn không có quyền truy cập trang này!'); window.location.href='index.php';</script>";
    exit();
}

// Xử lý cập nhật quyền
if (isset($_POST['cap_nhat_quyen'])) {
    $id_nguoi_dung = $_POST['id_nguoi_dung'];
    $role_moi = $_POST['role_moi'];

    // Kiểm tra không tự thay đổi quyền của chính mình
    if ($id_nguoi_dung == $user['id']) {
        $error = "Bạn không thể thay đổi quyền của chính mình!";
    } else {
        $result = capNhatQuyen($conn, $id_nguoi_dung, $role_moi);

        if ($result['success']) {
            $success = $result['message'];
        } else {
            $error = $result['message'];
        }
    }
}

// Xử lý xóa người dùng
if (isset($_GET['xoa'])) {
    $id_nguoi_dung = $_GET['xoa'];

    // Kiểm tra không tự xóa chính mình
    if ($id_nguoi_dung == $user['id']) {
        $error = "Bạn không thể xóa tài khoản của chính mình!";
    } else {
        $result = xoaNguoiDung($conn, $id_nguoi_dung);

        if ($result['success']) {
            $success = $result['message'];
        } else {
            $error = $result['message'];
        }
    }
}

// Lấy danh sách người dùng
$nguoi_dung = layDanhSachNguoiDung($conn);

// Lấy thống kê
$stats = demNguoiDungTheoRole($conn);
$tong_nguoi_dung = tongNguoiDung($conn);
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý người dùng - CLOTHIX</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../css/admin.css">

</head>

<body>
    <?php include "../component/header.php"; ?>

    <div class="container">
        <div class="page-header">
            <h1><i class="fas fa-users-cog"></i> Quản lý người dùng</h1>
            <p>Phân quyền và quản lý tài khoản người dùng trong hệ thống</p>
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

        <!-- Statistics -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon total">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-info">
                    <h3>Tổng người dùng</h3>
                    <p><?= $tong_nguoi_dung ?></p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon superadmin">
                    <i class="fas fa-crown"></i>
                </div>
                <div class="stat-info">
                    <h3>Super Admin</h3>
                    <p><?= $stats['superadmin'] ?></p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon admin">
                    <i class="fas fa-user-shield"></i>
                </div>
                <div class="stat-info">
                    <h3>Admin</h3>
                    <p><?= $stats['admin'] ?></p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon editor">
                    <i class="fas fa-user-edit"></i>
                </div>
                <div class="stat-info">
                    <h3>Editor</h3>
                    <p><?= $stats['editor'] ?></p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon user">
                    <i class="fas fa-user"></i>
                </div>
                <div class="stat-info">
                    <h3>User</h3>
                    <p><?= $stats['user'] ?></p>
                </div>
            </div>
        </div>

        <!-- Users Table -->
        <div class="users-table-container">
            <h2><i class="fas fa-list"></i> Danh sách người dùng</h2>

            <div class="search-box">
                <input type="text" id="searchInput" placeholder="Tìm kiếm theo tên, email..." onkeyup="searchUsers()">
                <i class="fas fa-search"></i>
            </div>

            <table id="usersTable">
                <thead>
                    <tr>
                        <th>Người dùng</th>
                        <th>Email</th>
                        <th>Quyền</th>
                        <th>Ngày tạo</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($nd = $nguoi_dung->fetch_assoc()): ?>
                        <tr>
                            <td>
                                <div class="user-info">
                                    <div class="user-avatar">
                                        <?= strtoupper(substr($nd['fullname'] ?? $nd['username'], 0, 1)) ?>
                                    </div>
                                    <div class="user-details">
                                        <h4><?= $nd['fullname'] ?></h4>
                                        <p>@<?= $nd['username'] ?></p>
                                    </div>
                                </div>
                            </td>
                            <td><?= $nd['email'] ?></td>
                            <td>
                                <span class="role-badge <?= $nd['role'] ?>">
                                    <?php
                                    switch ($nd['role']) {
                                        case "superadmin":
                                            echo "Super Admin";
                                            break;
                                        case "admin":
                                            echo "Admin";
                                            break;
                                        case "editor":
                                            echo "Editor";
                                            break;
                                        case "user":
                                            echo "User";
                                            break;
                                    }
                                    ?>
                                </span>
                            </td>
                            <td><?= date('d/m/Y', strtotime($nd['created_at'])) ?></td>
                            <td>
                                <div class="action-buttons">
                                    <?php if ($nd['id'] != $user['id']): ?>
                                        <button class="btn btn-edit" onclick="openEditModal(<?= $nd['id'] ?>, '<?= $nd['fullname'] ?>', '<?= $nd['role'] ?>')">
                                            <i class="fas fa-edit"></i> Sửa
                                        </button>
                                        <a href="?xoa=<?= $nd['id'] ?>" class="btn btn-delete"
                                            onclick="return confirm('Bạn có chắc muốn xóa tài khoản này?')">
                                            <i class="fas fa-trash"></i> Xóa
                                        </a>
                                    <?php else: ?>
                                        <span style="color: #999; font-size: 13px;">
                                            <i class="fas fa-user-check"></i> Tài khoản của bạn
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal phân quyền -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2><i class="fas fa-user-cog"></i> Phân quyền người dùng</h2>
                <span class="close" onclick="closeModal()">&times;</span>
            </div>
            <form method="POST">
                <input type="hidden" name="id_nguoi_dung" id="edit_id">

                <div class="form-group">
                    <label><i class="fas fa-user"></i> Tên người dùng</label>
                    <input type="text" id="edit_name" readonly style="background: #f8f9fa; padding: 12px 15px; border: 2px solid #e0e0e0; border-radius: 8px; width: 100%;">
                </div>

                <div class="form-group">
                    <label><i class="fas fa-shield-alt"></i> Quyền</label>
                    <select name="role_moi" id="edit_role" required>
                        <option value="user">User - Người dùng</option>
                        <option value="editor">Editor - Biên tập viên</option>
                        <option value="admin">Admin - Quản trị viên</option>
                        <?php if ($user['role'] === 'superadmin'): ?>
                            <option value="superadmin">Super Admin - Quản trị tối cao</option>
                        <?php endif; ?>
                    </select>
                </div>

                <button type="submit" name="cap_nhat_quyen" class="btn-submit">
                    <i class="fas fa-save"></i> Cập nhật quyền
                </button>
            </form>
        </div>
    </div>

    <script>
        // Mở modal phân quyền
        function openEditModal(id, name, role) {
            document.getElementById('edit_id').value = id;
            document.getElementById('edit_name').value = name;
            document.getElementById('edit_role').value = role;
            document.getElementById('editModal').style.display = 'block';
        }

        // Đóng modal
        function closeModal() {
            document.getElementById('editModal').style.display = 'none';
        }

        // Đóng modal khi click bên ngoài
        window.onclick = function(event) {
            const modal = document.getElementById('editModal');
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        }

        // Tìm kiếm người dùng
        function searchUsers() {
            const input = document.getElementById('searchInput');
            const filter = input.value.toLowerCase();
            const table = document.getElementById('usersTable');
            const tr = table.getElementsByTagName('tr');

            for (let i = 1; i < tr.length; i++) {
                const td = tr[i].getElementsByTagName('td');
                let found = false;

                for (let j = 0; j < td.length; j++) {
                    if (td[j]) {
                        const txtValue = td[j].textContent || td[j].innerText;
                        if (txtValue.toLowerCase().indexOf(filter) > -1) {
                            found = true;
                            break;
                        }
                    }
                }

                if (found) {
                    tr[i].style.display = '';
                } else {
                    tr[i].style.display = 'none';
                }
            }
        }
    </script>
</body>

</html>