<?php
// 通用函数（会话、XSS 防护、认证、购物车、分页、数据访问）
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/db.php';

function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): void {
    header('Location: ' . BASE_URL . $path);
    exit;
}

// CSRF 简易实现
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf(): bool {
    $token = $_POST['csrf_token'] ?? '';
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// 认证辅助
function current_user(): ?array {
    return $_SESSION['user'] ?? null;
}

function is_logged_in(): bool {
    return !empty($_SESSION['user']);
}

function is_admin(): bool {
    return is_logged_in() && ($_SESSION['user']['role'] ?? 'user') === 'admin';
}

function require_login(): void {
    if (!is_logged_in()) {
        $_SESSION['flash'] = '请先登录。';
        redirect('/public/login.php');
    }
}

function require_admin(): void {
    if (!is_admin()) {
        $_SESSION['flash'] = '无权访问。';
        redirect('/admin/index.php');
    }
}

// 简易闪存提示
function flash_message(): void {
    if (!empty($_SESSION['flash'])) {
        echo '<div class="flash">' . e($_SESSION['flash']) . '</div>';
        unset($_SESSION['flash']);
    }
}

// 购物车（存 Session）
function get_cart(): array {
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = []; // product_id => quantity
    }
    return $_SESSION['cart'];
}

function cart_count(): int {
    $cart = get_cart();
    $total = 0;
    foreach ($cart as $qty) {
        $total += (int)$qty;
    }
    return $total;
}

function add_to_cart(int $productId, int $quantity = 1): void {
    $cart = get_cart();
    if (isset($cart[$productId])) {
        $cart[$productId] += $quantity;
    } else {
        $cart[$productId] = $quantity;
    }
    $_SESSION['cart'] = $cart;
}

function update_cart_item(int $productId, int $quantity): void {
    $cart = get_cart();
    if ($quantity <= 0) {
        unset($cart[$productId]);
    } else {
        $cart[$productId] = $quantity;
    }
    $_SESSION['cart'] = $cart;
}

function remove_cart_item(int $productId): void {
    $cart = get_cart();
    unset($cart[$productId]);
    $_SESSION['cart'] = $cart;
}

function clear_cart(): void {
    $_SESSION['cart'] = [];
}

// 数据访问
function fetch_categories(PDO $pdo): array {
    $stmt = $pdo->query("SELECT id, name FROM categories ORDER BY name ASC");
    return $stmt->fetchAll();
}

function fetch_product(PDO $pdo, int $id): ?array {
    $stmt = $pdo->prepare("SELECT p.*, c.name AS category_name
                           FROM products p
                           JOIN categories c ON p.category_id = c.id
                           WHERE p.id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch();
    return $product ?: null;
}

function fetch_products_paginated(PDO $pdo, ?int $categoryId, int $page, int $perPage): array {
    $offset = ($page - 1) * $perPage;
    $params = [];
    $where = '';
    if ($categoryId) {
        $where = 'WHERE p.category_id = ?';
        $params[] = $categoryId;
    }
    $sql = "SELECT SQL_CALC_FOUND_ROWS p.*, c.name AS category_name
            FROM products p
            JOIN categories c ON p.category_id = c.id
            $where
            ORDER BY p.created_at DESC
            LIMIT $perPage OFFSET $offset";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $items = $stmt->fetchAll();
    $total = (int)$pdo->query("SELECT FOUND_ROWS()")->fetchColumn();
    return ['items' => $items, 'total' => $total];
}

function cart_detailed(PDO $pdo): array {
    $cart = get_cart();
    $details = [];
    if (empty($cart)) return $details;
    $ids = array_map('intval', array_keys($cart));
    $in  = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $pdo->prepare("SELECT id, name, price, stock, image FROM products WHERE id IN ($in)");
    $stmt->execute($ids);
    $products = $stmt->fetchAll();
    foreach ($products as $p) {
        $pid = (int)$p['id'];
        $qty = (int)($cart[$pid] ?? 0);
        if ($qty <= 0) continue;
        $details[] = [
            'id' => $pid,
            'name' => $p['name'],
            'price' => (float)$p['price'],
            'stock' => (int)$p['stock'],
            'image' => $p['image'],
            'quantity' => $qty,
            'subtotal' => $qty * (float)$p['price'],
        ];
    }
    return $details;
}

function cart_totals(PDO $pdo): array {
    $items = cart_detailed($pdo);
    $total = 0.0;
    foreach ($items as $row) {
        $total += $row['subtotal'];
    }
    return ['items' => $items, 'total' => $total];
}

// 下单
function create_order(PDO $pdo, int $userId, array $cartDetails, float $totalAmount): int {
    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_amount, status) VALUES (?, ?, 'pending')");
        $stmt->execute([$userId, $totalAmount]);
        $orderId = (int)$pdo->lastInsertId();

        $itemStmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
        $stockStmt = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?");

        foreach ($cartDetails as $item) {
            // 再次检查库存并扣减
            $stockStmt->execute([$item['quantity'], $item['id'], $item['quantity']]);
            if ($stockStmt->rowCount() === 0) {
                throw new RuntimeException('库存不足：' . $item['name']);
            }
            $itemStmt->execute([$orderId, $item['id'], $item['quantity'], $item['price']]);
        }

        $pdo->commit();
        return $orderId;
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
}

// 用户更新
function update_user_profile(PDO $pdo, int $userId, string $name, ?string $address, ?string $phone): void {
    $stmt = $pdo->prepare("UPDATE users SET name = ?, address = ?, phone = ? WHERE id = ?");
    $stmt->execute([$name, $address, $phone, $userId]);
    // 同步会话
    if (isset($_SESSION['user'])) {
        $_SESSION['user']['name'] = $name;
        $_SESSION['user']['address'] = $address;
        $_SESSION['user']['phone'] = $phone;
    }
}

// 用户订单
function fetch_user_orders(PDO $pdo, int $userId): array {
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}

function fetch_order_with_items(PDO $pdo, int $orderId): ?array {
    $stmt = $pdo->prepare("SELECT o.*, u.name AS user_name, u.email AS user_email, u.address AS user_address, u.phone AS user_phone
                           FROM orders o
                           JOIN users u ON o.user_id = u.id
                           WHERE o.id = ?");
    $stmt->execute([$orderId]);
    $order = $stmt->fetch();
    if (!$order) return null;
    $itemsStmt = $pdo->prepare("SELECT oi.*, p.name AS product_name
                                FROM order_items oi
                                JOIN products p ON oi.product_id = p.id
                                WHERE oi.order_id = ?");
    $itemsStmt->execute([$orderId]);
    $order['items'] = $itemsStmt->fetchAll();
    return $order;
}

// 状态徽章 class
function status_badge_class(string $status): string {
    switch ($status) {
        case 'paid': return 'status-paid';
        case 'shipped': return 'status-shipped';
        case 'completed': return 'status-completed';
        case 'cancelled': return 'status-cancelled';
        default: return 'status-pending';
    }
}


