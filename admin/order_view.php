<?php
require_once __DIR__ . '/../includes/admin_header.php';
$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) { $_SESSION['flash']='无效订单ID'; redirect('/admin/orders.php'); }
$order = fetch_order_with_items($pdo, $id);
if (!$order) { $_SESSION['flash']='订单不存在'; redirect('/admin/orders.php'); }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $error = '无效请求。';
    } else {
        $status = $_POST['status'] ?? 'pending';
        if (!in_array($status, ['pending','paid','shipped','completed','cancelled'], true)) {
            $error = '无效状态。';
        } else {
            $stmt = $pdo->prepare("UPDATE orders SET status=? WHERE id=?");
            $stmt->execute([$status, $id]);
            $_SESSION['flash'] = '订单状态已更新。';
            redirect('/admin/order_view.php?id=' . $id);
        }
    }
}
?>
  <h1>订单 #<?php echo (int)$order['id']; ?></h1>
  <?php if ($error): ?><div class="error"><?php echo e($error); ?></div><?php endif; ?>
  <div class="grid">
    <div class="card">
      <h3>用户信息</h3>
      <p>姓名：<?php echo e($order['user_name']); ?></p>
      <p>邮箱：<?php echo e($order['user_email']); ?></p>
      <p>电话：<?php echo e($order['user_phone'] ?? ''); ?></p>
      <p>地址：<?php echo nl2br(e($order['user_address'] ?? '')); ?></p>
    </div>
    <div class="card">
      <h3>订单信息</h3>
      <p>金额：¥<?php echo number_format((float)$order['total_amount'], 2); ?></p>
      <p>状态：<span class="badge <?php echo status_badge_class($order['status']); ?>"><?php echo e($order['status']); ?></span></p>
      <p>时间：<?php echo e($order['created_at']); ?></p>
      <form method="post" style="margin-top:8px;">
        <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
        <label>更新状态</label>
        <select name="status">
          <?php foreach (['pending','paid','shipped','completed','cancelled'] as $s): ?>
            <option value="<?php echo $s; ?>" <?php echo $order['status']===$s?'selected':''; ?>><?php echo $s; ?></option>
          <?php endforeach; ?>
        </select>
        <button class="btn" type="submit">保存</button>
      </form>
    </div>
  </div>
  <div class="card" style="margin-top:16px;">
    <h3>订单商品</h3>
    <table class="table">
      <thead><tr><th>商品</th><th>单价</th><th>数量</th><th>小计</th></tr></thead>
      <tbody>
        <?php foreach ($order['items'] as $it): ?>
          <tr>
            <td><?php echo e($it['product_name']); ?></td>
            <td>¥<?php echo number_format((float)$it['price'], 2); ?></td>
            <td><?php echo (int)$it['quantity']; ?></td>
            <td>¥<?php echo number_format((float)$it['price']*(int)$it['quantity'], 2); ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php include __DIR__ . '/../includes/footer.php'; ?>


