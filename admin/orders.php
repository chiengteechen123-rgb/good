<?php
require_once __DIR__ . '/../includes/admin_header.php';
$status = $_GET['status'] ?? '';
$params = [];
$where = '';
if (in_array($status, ['pending','paid','shipped','completed','cancelled'], true)) {
    $where = "WHERE o.status = ?";
    $params[] = $status;
}
$sql = "SELECT o.*, u.name AS user_name
        FROM orders o JOIN users u ON o.user_id=u.id
        $where
        ORDER BY o.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$orders = $stmt->fetchAll();
?>
  <h1>订单管理</h1>
  <div class="filters">
    <form method="get">
      <label>状态筛选：</label>
      <select name="status" onchange="this.form.submit()">
        <option value="">全部</option>
        <?php foreach (['pending','paid','shipped','completed','cancelled'] as $s): ?>
          <option value="<?php echo $s; ?>" <?php echo $status===$s?'selected':''; ?>><?php echo $s; ?></option>
        <?php endforeach; ?>
      </select>
    </form>
  </div>
  <table class="table">
    <thead><tr><th>ID</th><th>用户</th><th>金额</th><th>状态</th><th>时间</th><th>操作</th></tr></thead>
    <tbody>
    <?php foreach ($orders as $o): ?>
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
<?php include __DIR__ . '/../includes/footer.php'; ?>


