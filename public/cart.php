<?php
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $_SESSION['flash'] = '无效的请求。';
        redirect('/public/cart.php');
    }
    $action = $_POST['action'] ?? '';
    $pid = (int)($_POST['product_id'] ?? 0);
    if ($action === 'update') {
        $qty = max(0, (int)($_POST['quantity'] ?? 0));
        update_cart_item($pid, $qty);
        $_SESSION['flash'] = '购物车已更新。';
    } elseif ($action === 'remove') {
        remove_cart_item($pid);
        $_SESSION['flash'] = '已移除商品。';
    } elseif ($action === 'clear') {
        clear_cart();
        $_SESSION['flash'] = '购物车已清空。';
    }
    redirect('/public/cart.php');
}

$totals = cart_totals($pdo);
$items = $totals['items'];
$total = $totals['total'];
include __DIR__ . '/../includes/header.php';
?>
  <section class="section">
    <h1>购物车</h1>
    <?php if (empty($items)): ?>
      <p>你的购物车是空的。</p>
      <p><a class="btn btn-outline" href="<?php echo e(BASE_URL); ?>/public/shop.php">继续购物</a></p>
    <?php else: ?>
      <form method="post" class="cart-form">
        <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
        <table class="cart-table">
          <thead>
            <tr>
              <th>商品</th>
              <th>单价</th>
              <th>数量</th>
              <th>小计</th>
              <th>操作</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($items as $row): ?>
              <tr>
                <td class="cart-product">
                  <img src="<?php echo e(BASE_URL); ?>/assets/images/<?php echo e($row['image']); ?>" alt="<?php echo e($row['name']); ?>">
                  <a href="<?php echo e(BASE_URL); ?>/public/product.php?id=<?php echo (int)$row['id']; ?>"><?php echo e($row['name']); ?></a>
                </td>
                <td>¥<?php echo number_format($row['price'], 2); ?></td>
                <td>
                  <input type="number" name="quantity" min="0" value="<?php echo (int)$row['quantity']; ?>">
                </td>
                <td>¥<?php echo number_format($row['subtotal'], 2); ?></td>
                <td class="actions">
                  <button class="btn" name="action" value="update" formaction="<?php echo e(BASE_URL); ?>/public/cart.php" formmethod="post" onclick="this.form.product_id.value='<?php echo (int)$row['id']; ?>'">更新</button>
                  <button class="btn btn-danger" name="action" value="remove" formaction="<?php echo e(BASE_URL); ?>/public/cart.php" formmethod="post" onclick="this.form.product_id.value='<?php echo (int)$row['id']; ?>'">移除</button>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
        <input type="hidden" name="product_id" value="">
      </form>
      <div class="cart-summary">
        <p>总计：<strong>¥<?php echo number_format($total, 2); ?></strong></p>
        <form method="post" style="display:inline;">
          <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
          <button class="btn btn-outline" name="action" value="clear">清空购物车</button>
        </form>
        <a class="btn" href="<?php echo e(BASE_URL); ?>/public/checkout.php">去结账</a>
      </div>
    <?php endif; ?>
  </section>
<?php include __DIR__ . '/../includes/footer.php'; ?>


