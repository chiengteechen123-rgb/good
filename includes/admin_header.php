<?php require_once __DIR__ . '/functions.php'; require_admin(); ?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>后台管理 - 简易电商</title>
    <link rel="stylesheet" href="<?php echo e(BASE_URL); ?>/assets/css/admin.css">
</head>
<body>
<?php include __DIR__ . '/admin_navbar.php'; ?>
<main class="admin-container">
<?php flash_message(); ?>


