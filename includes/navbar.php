<?php $user = current_user(); ?>
<header class="site-header">
  <div class="container header-inner">
    <a class="brand" href="<?php echo e(BASE_URL); ?>/public/index.php">E-Commerce</a>
    <nav class="nav">
      <a href="<?php echo e(BASE_URL); ?>/public/index.php">首页</a>
      <a href="<?php echo e(BASE_URL); ?>/public/shop.php">商店</a>
      <a href="<?php echo e(BASE_URL); ?>/public/cart.php">购物车 (<?php echo cart_count(); ?>)</a>
      <?php if ($user): ?>
        <a href="<?php echo e(BASE_URL); ?>/public/profile.php">我的</a>
        <a href="<?php echo e(BASE_URL); ?>/public/logout.php">退出</a>
      <?php else: ?>
        <a href="<?php echo e(BASE_URL); ?>/public/login.php">登录</a>
        <a href="<?php echo e(BASE_URL); ?>/public/register.php">注册</a>
      <?php endif; ?>
      <?php if (is_admin()): ?>
        <a class="admin-link" href="<?php echo e(BASE_URL); ?>/admin/dashboard.php">后台</a>
      <?php endif; ?>
    </nav>
  </div>
</header>


