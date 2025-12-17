<?php
require_once __DIR__ . '/../includes/functions.php';
require_login();
$user = current_user();

// 资料更新
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $error = '无效的请求。';
    } else {
        $name = trim($_POST['name'] ?? '');
        $address = trim($_POST['address'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        if ($name === '') {
            $error = '姓名不能为空。';
        } else {
            update_user_profile($pdo, (int)$user['id'], $name, $address, $phone);
            $_SESSION['flash'] = '资料已更新。';
            redirect('/public/profile.php');
        }
    }
}

$orders = fetch_user_orders($pdo, (int)$user['id']);
$selectedOrderId = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;
$selectedOrder = $selectedOrderId ? fetch_order_with_items($pdo, $selectedOrderId) : null;

include __DIR__ . '/../includes/header.php';
?>
  <section class="section profile">
    <div class="profile-grid">
      <div>
        <h2>我的资料</h2>
        <?php if ($error): ?><div class="error"><?php echo e($error); ?></div><?php endif; ?>
        <form method="post">
          <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
          <label>姓名</label>
          <input type="text" name="name" value="<?php echo e($user['name']); ?>" required>
          <label>地址</label>
          <textarea name="address" rows="3"><?php echo e($user['address'] ?? ''); ?></textarea>
          <label>电话</label>
          <input type="text" name="phone" value="<?php echo e($user['phone'] ?? ''); ?>">
          <button class="btn" type="submit">保存</button>
        </form>
      </div>
      <div>
        <h2>我的订单</h2>
        <?php if (empty($orders)): ?>
          <p>暂无订单</p>
        <?php else: ?>
          <table class="table">
            <thead>
              <tr><th>ID</th><th>金额</th><th>状态</th><th>下单时间</th><th>详情</th></tr>
            </thead>
            <tbody>
              <?php foreach ($orders as $o): ?>
                <tr>
                  <td>#<?php echo (int)$o['id']; ?></td>
                  <td>¥<?php echo number_format((float)$o['total_amount'], 2); ?></td>
                  <td><span class="badge <?php echo status_badge_class($o['status']); ?>"><?php echo e($o['status']); ?></span></td>
                  <td><?php echo e($o['created_at']); ?></td>
                  <td><a class="btn btn-outline" href="?order_id=<?php echo (int)$o['id']; ?>">查看</a></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        <?php endif; ?>
        <?php if ($selectedOrder): ?>
          <h3>订单 #<?php echo (int)$selectedOrder['id']; ?> 详情</h3>
          <ul class="summary-items">
            <?php foreach ($selectedOrder['items'] as $it): ?>
              <li>
                <span><?php echo e($it['product_name']); ?> x <?php echo (int)$it['quantity']; ?></span>
                <span>¥<?php echo number_format((float)$it['price'] * (int)$it['quantity'], 2); ?></span>
              </li>
            <?php endforeach; ?>
          </ul>
          <div class="summary-total">
            <span>总计</span>
            <strong>¥<?php echo number_format((float)$selectedOrder['total_amount'], 2); ?></strong>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </section>
<?php include __DIR__ . '/../includes/footer.php'; ?>


