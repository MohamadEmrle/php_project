<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <?php yieldSection('title'); ?>
    <?php include 'style.php'; ?>
    <?php yieldSection('style'); ?>
</head>

<body>
    <div class="sidebar">
        <?php include 'sidebar.php'; ?>
    </div>
    <div class="main-content">
        <?php include 'topbar.php'; ?>
        <div class="content">
            <?php yieldSection('content'); ?>
        </div>
    </div>
    <?php include 'script.php'; ?>
    <?php yieldSection('script'); ?>
</body>

</html>