<?php
require_once __DIR__ . '/../includes/functions.php';
require_login();

$totals = cart_totals($pdo);
$items = $totals['items'];
$total = $totals['total'];
if (empty($items)) {
    $_SESSION['flash'] = '购物车为空，无法结账。';
    redirect('/public/cart.php');
}

$user = current_user();
$name = $user['name'] ?? '';
$address = $user['address'] ?? '';
$phone = $user['phone'] ?? '';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $error = '无效的请求，请重试。';
    } else {
        $name = trim($_POST['name'] ?? '');
        $address = trim($_POST['address'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        if ($name === '' || $address === '' || $phone === '') {
            $error = '请完整填写收货信息。';
        } else {
            // 再次验证库存
            foreach ($items as $it) {
                if ($it['quantity'] > $it['stock']) {
                    $error = '库存不足：' . $it['name'];
                    break;
                }
            }
            if ($error === '') {
                try {
                    // 更新用户资料并创建订单
                    update_user_profile($pdo, (int)$user['id'], $name, $address, $phone);
                    $orderId = create_order($pdo, (int)$user['id'], $items, $total);
                    clear_cart();
                    $_SESSION['flash'] = '下单成功，订单号：#' . $orderId;
                    redirect('/public/profile.php');
                } catch (Throwable $e) {
                    $error = '下单失败：' . $e->getMessage();
                }
            }
        }
    }
}

include __DIR__ . '/../includes/header.php';
?>
  <section class="section">
    <h1>结账</h1>
    <div class="checkout-layout">
      <div class="checkout-form">
        <h2>收货信息</h2>
        <?php if ($error): ?>
          <div class="error"><?php echo e($error); ?></div>
        <?php endif; ?>
        <form method="post">
          <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
          <label>姓名</label>
          <input type="text" name="name" value="<?php echo e($name); ?>" required>
          <label>地址</label>
          <textarea name="address" rows="3" required><?php echo e($address); ?></textarea>
          <label>电话</label>
          <input type="text" name="phone" value="<?php echo e($phone); ?>" required>
          <button class="btn" type="submit">确认下单</button>
        </form>
      </div>
      <div class="checkout-summary">
        <h2>订单摘要</h2>
        <ul class="summary-items">
          <?php foreach ($items as $row): ?>
            <li>
              <span><?php echo e($row['name']); ?> x <?php echo (int)$row['quantity']; ?></span>
              <span>¥<?php echo number_format($row['subtotal'], 2); ?></span>
            </li>
          <?php endforeach; ?>
        </ul>
        <div class="summary-total">
          <span>总计</span>
          <strong>¥<?php echo number_format($total, 2); ?></strong>
        </div>
      </div>
    </div>
  </section>
<?php include __DIR__ . '/../includes/footer.php'; ?>


