<?php
include "../database/config.php";


if (isset($_POST['add_idea'])) {
    $idea = isset($_POST['idea']) ? $_POST['idea'] : "";

    $insert_idea = $conn->prepare("INSERT INTO `task_ideas`(`id_task`, `user_id`, `idea`) VALUES (?, ?, ?)");
}
