<?php
require_once __DIR__ . '/../includes/admin_header.php';

// 统计
$totalUsers = (int)$pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalProducts = (int)$pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$totalOrders = (int)$pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$recentOrders = $pdo->query("SELECT o.id, o.total_amount, o.status, o.created_at, u.name AS user_name
                             FROM orders o JOIN users u ON o.user_id=u.id
                             ORDER BY o.created_at DESC LIMIT 10")->fetchAll();
?>
  <h1>仪表盘</h1>
  <div class="grid cols-3">
    <div class="card"><h3>用户数</h3><p><?php echo $totalUsers; ?></p></div>
    <div class="card"><h3>商品数</h3><p><?php echo $totalProducts; ?></p></div>
    <div class="card"><h3>订单数</h3><p><?php echo $totalOrders; ?></p></div>
  </div>
  <div class="card" style="margin-top:16px;">
    <h3>最新订单</h3>
    <table class="table">
      <thead><tr><th>ID</th><th>用户</th><th>金额</th><th>状态</th><th>时间</th><th>操作</th></tr></thead>
      <tbody>
        <?php foreach ($recentOrders as $o): ?>
          <tr>
            <td>#<?php echo (int)$o['id']; ?></td>
            <td><?php echo e($o['user_name']); ?></td>
            <td>¥<?php echo number_format((float)$o['total_amount'], 2); ?></td>
            <td><span class="badge <?php echo status_badge_class($o['status']); ?>"><?php echo e($o['status']); ?></span></td>
            <td><?php echo e($o['created_at']); ?></td>
            <td><a class="btn btn-outline" href="<?php echo e(BASE_URL); ?>/admin/order_view.php?id=<?php echo (int)$o['id']; ?>">查看</a></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php include __DIR__ . '/../includes/footer.php'; ?>


