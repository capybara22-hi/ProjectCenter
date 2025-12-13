<?php
include "../database/config.php";
session_start();
ob_start();

if (isset($_POST['add_task'])) {
    $project_id = isset($_POST['project_id']) ? $_POST['project_id'] : 0;
    $task_name = isset($_POST['task_name']) ? $_POST['task_name'] : "";
    $task_description = isset($_POST['task_description']) ? $_POST['task_description'] : "";

    $insert_task = $conn->prepare("INSERT INTO `project_notes`(`project_id`, `name_task`, `description`, `updated_by`) VALUES (?, ?, ?, ?)");
    $insert_task->bind_param("issi", $project_id, $task_name, $task_description, $_SESSION['user']['id']);
    $insert_task->execute();

    header("Location: chitietduan.php?id=" . $project_id);
    exit();
}
