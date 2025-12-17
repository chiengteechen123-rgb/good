<?php
require_once __DIR__ . '/../includes/functions.php';
$categories = fetch_categories($pdo);
$pageData = fetch_products_paginated($pdo, null, 1, 8);
$featured = $pageData['items'];
include __DIR__ . '/../includes/header.php';
?>
  <section class="hero">
    <div class="hero-inner">
      <h1>欢迎来到简易电商</h1>
      <p>精选商品，简单下单，快速到家。</p>
      <a class="btn" href="<?php echo e(BASE_URL); ?>/public/shop.php">开始购物</a>
    </div>
  </section>
  <section class="section">
    <h2>精选商品</h2>
    <div class="product-grid">
      <?php foreach ($featured as $p): ?>
        <div class="product-card">
          <a href="<?php echo e(BASE_URL); ?>/public/product.php?id=<?php echo (int)$p['id']; ?>">
            <img src="<?php echo e(BASE_URL); ?>/assets/images/<?php echo e($p['image']); ?>" alt="<?php echo e($p['name']); ?>">
            <h3><?php echo e($p['name']); ?></h3>
            <p class="price">¥<?php echo number_format((float)$p['price'], 2); ?></p>
          </a>
          <a class="btn btn-outline" href="<?php echo e(BASE_URL); ?>/public/product.php?id=<?php echo (int)$p['id']; ?>">查看详情</a>
        </div>
      <?php endforeach; ?>
    </div>
  </section>
<?php include __DIR__ . '/../includes/footer.php'; ?>


