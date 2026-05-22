<?php

?>
<!DOCTYPE html>
<html lang="ar">

<head>
    <meta charset="UTF-8">
    <title><?php yieldSection('title'); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <?php include 'style.php'; ?>
    <?php yieldSection('styles'); ?>

</head>

<body>
    <div class="sidebar">
        <?php include 'sidebar.php'; ?>
    </div>
    <div class="main-content">
        <div class="header">
            <?php include 'header.php'; ?>
        </div>
        <div class="content">
            <?php yieldSection('content'); ?>
        </div>
    </div>
    <?php include 'script.php'; ?>
    <?php yieldSection('script'); ?>
</body>

</html>