<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

function ok($k, $v) { echo "<p><strong>{$k}</strong>: {$v}</p>"; }
echo "<h2>App Health Check</h2>";

// PHP 版本与扩展
ok('PHP', PHP_VERSION);
ok('pdo_mysql', extension_loaded('pdo_mysql') ? 'loaded' : 'missing');

// 数据库快速检查（使用项目配置）
require_once __DIR__ . '/../includes/functions.php';
try {
    $pdo->query('SELECT 1');
    ok('DB connection', 'OK');
    $cnt = (int)$pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
    ok('products count', $cnt);
} catch (Throwable $e) {
    ok('DB error', htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
}

