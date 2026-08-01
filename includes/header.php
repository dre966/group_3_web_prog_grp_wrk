<?php
require_once(__DIR__ . "/../config/constants.php");
$role = isset($_SESSION["role"]) ? $_SESSION["role"] : "guest";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle?></title>
    <link rel="stylesheet" href="<?php echo BASE_URL ?>assets/css/style.css">
</head>
<body>
    <header>
        <div class="logo">
            <a href="<?= BASE_URL ?>">Hostel<span>App</span></a>
        </div>
        
        <nav class="top-nav">
            <?php if($role == "student"):?>
                <?php foreach ($student_paths as $dest => $path):?>
                    <a href="<?php echo BASE_URL;?>views/student/<?php echo $path?>"><?php echo $dest?></a>
                <?php endforeach;?>
                <a href="<?php echo BASE_URL?>controllers/AuthController.php?action=logout">Logout</a>

            <?php elseif($role == "admin"):?>
                <?php foreach ($admin_paths as $dest => $path):?>
                    <a href="<?php echo BASE_URL;?>views/admin/<?php echo $path?>"><?php echo $dest?></a>
                <?php endforeach;?>
                <a href="<?php echo BASE_URL?>controllers/AuthController.php?action=logout">Logout</a>

            <?php elseif($role == "guest"):?>
                <?php foreach ($guest_paths as $dest => $path):?>
                    <a href="<?php echo BASE_URL;?>views/auth/<?php echo $path?>"><?php echo $dest?></a>
            <?php endforeach;?>

            <?php else: ?>
                    <?php echo "<h2 style='color:red'>Invalid User Role</h2>"?>
            <?php endif ?>
        </nav>
    </header>
    <div class="app-container">