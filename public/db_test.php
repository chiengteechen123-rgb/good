<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

$start = microtime(true);
try {
    $pdo = new PDO(
        'mysql:host=127.0.0.1;dbname=ecommerce_db;charset=utf8mb4',
        'root',
        '',
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::ATTR_TIMEOUT => 5,
        ]
    );
    echo "DB OK, t=" . round((microtime(true) - $start), 3) . "s";
} catch (PDOException $e) {
    echo "DB ERR: " . $e->getMessage() . " t=" . round((microtime(true) - $start), 3) . "s";
}

