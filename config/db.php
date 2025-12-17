<?php
// 数据库连接（PDO）与基础常量
// 根据当前项目目录名推导 BASE_URL（例如 http://localhost/e-commerce）
if (!defined('BASE_DIR')) {
    define('BASE_DIR', dirname(__DIR__));
}
$projectName = basename(BASE_DIR);
if (!defined('BASE_URL')) {
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $base = '/' . $projectName;
    define('BASE_URL', $base);
}

// 配置你的数据库连接参数
$dbHost = '127.0.0.1';
$dbName = 'ecommerce_db';
$dbUser = 'root';
$dbPass = '';
$dbCharset = 'utf8mb4';

$dsn = "mysql:host={$dbHost};dbname={$dbName};charset={$dbCharset}";
$pdoOptions = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
    PDO::ATTR_TIMEOUT => 5, // 连接与查询超时，避免页面长时间挂起
];

try {
    $pdo = new PDO($dsn, $dbUser, $dbPass, $pdoOptions);
} catch (PDOException $e) {
    die('数据库连接失败: ' . $e->getMessage());
}

