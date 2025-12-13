<?php
function getRole($conn, $id_project, $id_user)
{
    $sql = "SELECT name_role FROM roles JOIN project_user on roles.id_role = project_user.role_id where project_id = ? AND user_id = ?";
    $stmt_test = $conn->prepare($sql);
    $stmt_test->bind_param("ii",  $id_project, $id_user);
    $stmt_test->execute();
    
    $result = $stmt_test->get_result()->fetch_assoc();
    return $result['name_role'] ?? null;
}
