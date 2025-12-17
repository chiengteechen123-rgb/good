<?php
require_once __DIR__ . '/../includes/functions.php';
$categories = fetch_categories($pdo);
$categoryId = isset($_GET['category']) ? (int)$_GET['category'] : null;
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 12;
$data = fetch_products_paginated($pdo, $categoryId, $page, $perPage);
$products = $data['items'];
$total = $data['total'];
$totalPages = max(1, (int)ceil($total / $perPage));
include __DIR__ . '/../includes/header.php';
?>
  <section class="section">
    <div class="shop-topbar">
      <form method="get" class="filter-form">
        <label>分类：</label>
        <select name="category" onchange="this.form.submit()">
          <option value="">全部</option>
          <?php foreach ($categories as $c): ?>
            <option value="<?php echo (int)$c['id']; ?>" <?php echo $categoryId === (int)$c['id'] ? 'selected' : ''; ?>>
              <?php echo e($c['name']); ?>
            </option>
          <?php endforeach; ?>
        </select>
      </form>
      <div class="result-info">共 <?php echo (int)$total; ?> 件商品</div>
    </div>
    <div class="product-grid">
      <?php foreach ($products as $p): ?>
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
    <div class="pagination">
      <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <a class="<?php echo $i === $page ? 'active' : ''; ?>" href="?<?php echo http_build_query(['category' => $categoryId, 'page' => $i]); ?>"><?php echo $i; ?></a>
      <?php endfor; ?>
    </div>
  </section>
<?php include __DIR__ . '/../includes/footer.php'; ?>


