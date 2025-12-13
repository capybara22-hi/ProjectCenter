<?php
session_start();
include "../database/config.php";
include "../database/function.php";


if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
} else {
    $user_id = $_SESSION['user']['id'];

    $du_an_tham_gia = $conn->query("SELECT projects.id_project, projects.name, projects.description, projects.owner_id, projects.created_at FROM `projects` JOIN project_user ON projects.id_project = project_user.project_id WHERE project_user.user_id = $user_id");
}

?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang chủ</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../css/index.css">
</head>

<body>
    <?php include "../component/header.php"; ?>

    <div style="max-width: 1200px; margin: 0 auto; padding: 20px; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">

        <!-- Section Header -->
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
            <h2 style="font-size: 24px; color: #333; font-weight: 600; display: flex; align-items: center; gap: 10px; margin: 0;">
                <i class="fas fa-briefcase" style="color: #667eea;"></i>
                Dự án đang tham gia
            </h2>
        </div>

        <!-- Projects Grid -->
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 25px;">

            <!-- Project Card 1 - Mẫu -->
            <?php
            if ($du_an_tham_gia->num_rows > 0) {
                while ($row = $du_an_tham_gia->fetch_assoc()) {
            ?>
                    <div style="background: white; border-radius: 15px; padding: 25px; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1); transition: all 0.3s; cursor: pointer;" onclick="window.location.href='chitietduan.php?id=<?= $row['id_project'] ?>'">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 15px;">
                            <div style="width: 60px; height: 60px; border-radius: 12px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; color: white; font-size: 24px;">
                                <i class="fas fa-code"></i>
                            </div>
                            <!-- <span style="padding: 5px 12px; border-radius: 20px; font-size: 11px; font-weight: 600; background: #667eea; color: white;">
                                
                            </span> -->
                        </div>
                        <h3 style="font-size: 20px; font-weight: 700; color: #333; margin: 0 0 10px 0;">
                            <?= $row['name'] ?>
                        </h3>
                        <p style="color: #666; font-size: 14px; line-height: 1.6; margin: 0 0 15px 0; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                            <?= $row['description'] ?>
                        </p>
                        <div style="display: flex; justify-content: space-between; align-items: center; padding-top: 15px; border-top: 2px solid #f0f0f0;">
                            <div style="display: flex; align-items: center; gap: 8px; color: #999; font-size: 13px;">
                                <i class="far fa-calendar"></i>
                                <span><?= $row['created_at'] ?></span>
                            </div>
                        </div>
                    </div>
            <?php
                }
            }
            ?>

        </div>

    </div>

    <style>
        body {
            background: #f5f7fa;
            margin: 0;
        }

        /* Hover effect cho project cards */
        div[style*="cursor: pointer"]:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2) !important;
        }

        /* Hover effect cho nút */
        a[href="duancuatoi.php"]:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.5) !important;
        }

        /* Responsive */
        @media (max-width: 768px) {
            div[style*="grid-template-columns"] {
                grid-template-columns: 1fr !important;
            }
        }
    </style>

    <script>
        // Smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
    </script>
</body>

</html>