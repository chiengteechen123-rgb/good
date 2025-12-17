<?php
require_once __DIR__ . '/../includes/admin_header.php';

// 删除商品
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    if (!verify_csrf()) {
        $_SESSION['flash'] = '无效请求。';
        redirect('/admin/products.php');
    }
    $id = (int)($_POST['id'] ?? 0);
    if ($id > 0) {
        // 检查订单项引用（如有可限制删除）
        $ref = $pdo->prepare("SELECT COUNT(*) FROM order_items WHERE product_id=?");
        $ref->execute([$id]);
        if ($ref->fetchColumn() > 0) {
            $_SESSION['flash'] = '该商品已有订单记录，不允许删除。';
        } else {
            $stmt = $pdo->prepare("DELETE FROM products WHERE id=?");
            $stmt->execute([$id]);
            $_SESSION['flash'] = '商品已删除。';
        }
    }
    redirect('/admin/products.php');
}

$products = $pdo->query("SELECT p.id, p.name, p.price, p.stock, c.name AS category_name, p.image
                         FROM products p JOIN categories c ON p.category_id=c.id
                         ORDER BY p.created_at DESC")->fetchAll();
?>
  <h1>商品管理</h1>
  <p><a class="btn" href="<?php echo e(BASE_URL); ?>/admin/product_add.php">新增商品</a></p>
  <?php flash_message(); ?>
  <table class="table">
    <thead><tr><th>ID</th><th>名称</th><th>分类</th><th>价格</th><th>库存</th><th>图片</th><th>操作</th></tr></thead>
    <tbody>
      <?php foreach ($products as $p): ?>
        <tr>
          <td><?php echo (int)$p['id']; ?></td>
          <td><?php echo e($p['name']); ?></td>
          <td><?php echo e($p['category_name']); ?></td>
          <td>¥<?php echo number_format((float)$p['price'], 2); ?></td>
          <td><?php echo (int)$p['stock']; ?></td>
          <td><img src="<?php echo e(BASE_URL); ?>/assets/images/<?php echo e($p['image']); ?>" alt="" style="width:60px;height:60px;object-fit:cover;border:1px solid #eee;border-radius:6px"></td>
          <td>
            <a class="btn btn-outline" href="<?php echo e(BASE_URL); ?>/admin/product_edit.php?id=<?php echo (int)$p['id']; ?>">编辑</a>
            <form method="post" style="display:inline" onsubmit="return confirm('确认删除该商品？');">
              <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
              <input type="hidden" name="id" value="<?php echo (int)$p['id']; ?>">
              <button class="btn btn-danger" name="action" value="delete">删除</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
<?php include __DIR__ . '/../includes/footer.php'; ?>


