<?php
include "../database/config.php";
session_start();
ob_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

// Lấy id dự án và id công việc từ URL
$project_id = isset($_GET['id']) ? $_GET['id'] : 0;
$task_id = isset($_GET['id_task']) ? $_GET['id_task'] : 0;

if ($project_id > 0 && $task_id > 0) {
    $delete_task = $conn->prepare("DELETE FROM `project_notes` WHERE `id` = ? AND `project_id` = ?");
    $delete_task->bind_param("ii", $task_id, $project_id);

    $delete_task->execute();
}

// Redirect về trang chi tiết dự án
header("Location: chitietduan.php?id=" . $project_id);
exit();
