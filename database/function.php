<?php

// Function lấy danh sách người dùng
function layDanhSachNguoiDung($conn)
{
    $sql = "SELECT id, fullname, username, email, role, created_at 
            FROM users 
            ORDER BY created_at DESC";

    return $conn->query($sql);
}

// Function lấy chi tiết người dùng
function layChiTietNguoiDung($conn, $id)
{
    $sql = "SELECT id, fullname, username, email, role, created_at 
            FROM users 
            WHERE id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    return $result->fetch_assoc();
}

// Function cập nhật quyền người dùng
function capNhatQuyen($conn, $id, $role_moi)
{
    $sql = "UPDATE users SET role = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $role_moi, $id);

    if ($stmt->execute()) {
        return ['success' => true, 'message' => 'Cập nhật quyền thành công!'];
    } else {
        return ['success' => false, 'message' => 'Lỗi: ' . $conn->error];
    }
}

// Function xóa người dùng
function xoaNguoiDung($conn, $id)
{
    // Kiểm tra xem có phải tài khoản cuối cùng là superadmin không
    $check_sql = "SELECT COUNT(*) as count FROM users WHERE role = 'superadmin'";
    $check_result = $conn->query($check_sql);
    $check_row = $check_result->fetch_assoc();

    // Lấy thông tin user cần xóa
    $user_info = layChiTietNguoiDung($conn, $id);

    if ($user_info['role'] === 'superadmin' && $check_row['count'] <= 1) {
        return ['success' => false, 'message' => 'Không thể xóa tài khoản Super Admin cuối cùng!'];
    }

    $sql = "DELETE FROM users WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        return ['success' => true, 'message' => 'Xóa người dùng thành công!'];
    } else {
        return ['success' => false, 'message' => 'Lỗi xóa người dùng!'];
    }
}

// Function đếm số lượng người dùng theo role
function demNguoiDungTheoRole($conn)
{
    $sql = "SELECT role, COUNT(*) as so_luong FROM users GROUP BY role";
    $result = $conn->query($sql);

    $stats = [
        'superadmin' => 0,
        'admin' => 0,
        'editor' => 0,
        'user' => 0
    ];

    while ($row = $result->fetch_assoc()) {
        $stats[$row['role']] = $row['so_luong'];
    }

    return $stats;
}

// Function tổng số người dùng
function tongNguoiDung($conn)
{
    $sql = "SELECT COUNT(*) as tong FROM users";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();

    return $row['tong'];
}
function layThongTinNguoiDungTheoId($conn, $id)
{
    $sql = "SELECT id, fullname, username, email, role, created_at 
            FROM users 
            WHERE id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    return $result->fetch_assoc();
}

// Function cập nhật thông tin cá nhân
function capNhatThongTinCaNhan($conn, $user_id, $fullname, $email)
{
    $sql = "UPDATE users SET fullname = ?, email = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssi", $fullname, $email, $user_id);

    if ($stmt->execute()) {
        return ['success' => true, 'message' => 'Cập nhật thông tin thành công!'];
    } else {
        return ['success' => false, 'message' => 'Lỗi: ' . $conn->error];
    }
}

// Function đổi mật khẩu
function doiMatKhau($conn, $user_id, $mat_khau_cu, $mat_khau_moi)
{
    // Kiểm tra mật khẩu cũ
    $sql = "SELECT password FROM users WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if (!password_verify($mat_khau_cu, $user['password'])) {
        return ['success' => false, 'message' => 'Mật khẩu cũ không đúng!'];
    }

    // Cập nhật mật khẩu mới
    $mat_khau_moi_hash = password_hash($mat_khau_moi, PASSWORD_DEFAULT);
    $sql = "UPDATE users SET password = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $mat_khau_moi_hash, $user_id);

    if ($stmt->execute()) {
        return ['success' => true, 'message' => 'Đổi mật khẩu thành công!'];
    } else {
        return ['success' => false, 'message' => 'Lỗi: ' . $conn->error];
    }
}
