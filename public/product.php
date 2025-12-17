<?php
require_once __DIR__ . '/../includes/functions.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = $id ? fetch_product($pdo, $id) : null;
if (!$product) {
    $_SESSION['flash'] = '商品不存在。';
    redirect('/public/shop.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $_SESSION['flash'] = '无效的请求。';
        redirect('/public/product.php?id=' . $id);
    }
    $qty = max(1, (int)($_POST['quantity'] ?? 1));
    add_to_cart($id, $qty);
    $_SESSION['flash'] = '已加入购物车。';
    redirect('/public/cart.php');
}

include __DIR__ . '/../includes/header.php';
?>
  <section class="section">
    <div class="product-detail">
      <div class="image">
        <img src="<?php echo e(BASE_URL); ?>/assets/images/<?php echo e($product['image']); ?>" alt="<?php echo e($product['name']); ?>">
      </div>
      <div class="info">
        <h1><?php echo e($product['name']); ?></h1>
        <p class="category">分类：<?php echo e($product['category_name']); ?></p>
        <p class="price">¥<?php echo number_format((float)$product['price'], 2); ?></p>
        <p class="stock">库存：<?php echo (int)$product['stock']; ?></p>
        <p class="desc"><?php echo nl2br(e($product['description'])); ?></p>
        <form method="post">
          <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
          <label>数量：</label>
          <input type="number" name="quantity" min="1" value="1">
          <button class="btn" type="submit">加入购物车</button>
        </form>
      </div>
    </div>
  </section>
<?php include __DIR__ . '/../includes/footer.php'; ?>


