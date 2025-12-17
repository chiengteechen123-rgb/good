<?php
require_once __DIR__ . '/../includes/admin_header.php';
$categories = fetch_categories($pdo);
$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) { $_SESSION['flash']='无效的商品ID'; redirect('/admin/products.php'); }
$product = fetch_product($pdo, $id);
if (!$product) { $_SESSION['flash']='商品不存在'; redirect('/admin/products.php'); }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $error = '无效请求。';
    } else {
        $name = trim($_POST['name'] ?? '');
        $category_id = (int)($_POST['category_id'] ?? 0);
        $price = (float)($_POST['price'] ?? 0);
        $stock = (int)($_POST['stock'] ?? 0);
        $description = trim($_POST['description'] ?? '');
        $imageName = $product['image'];
        if (!empty($_FILES['image']['name'])) {
            $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif'];
            $type = mime_content_type($_FILES['image']['tmp_name']);
            if (!isset($allowed[$type])) {
                $error = '仅支持 JPG/PNG/GIF 图片。';
            } else {
                $ext = $allowed[$type];
                $imageName = uniqid('p_', true) . '.' . $ext;
                $dest = BASE_DIR . '/assets/images/' . $imageName;
                if (!move_uploaded_file($_FILES['image']['tmp_name'], $dest)) {
                    $error = '图片上传失败。';
                }
            }
        }
        if ($error === '') {
            $stmt = $pdo->prepare("UPDATE products SET category_id=?, name=?, description=?, price=?, stock=?, image=? WHERE id=?");
            $stmt->execute([$category_id, $name, $description, $price, $stock, $imageName, $id]);
            $_SESSION['flash'] = '商品已更新。';
            redirect('/admin/products.php');
        }
    }
}
?>
  <h1>编辑商品</h1>
  <?php if ($error): ?><div class="error"><?php echo e($error); ?></div><?php endif; ?>
  <form method="post" enctype="multipart/form-data" class="card">
    <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
    <div class="row">
      <div>
        <label>名称</label>
        <input type="text" name="name" value="<?php echo e($product['name']); ?>" required>
      </div>
      <div>
        <label>分类</label>
        <select name="category_id" required>
          <?php foreach ($categories as $c): ?>
            <option value="<?php echo (int)$c['id']; ?>" <?php echo (int)$c['id']===(int)$product['category_id']?'selected':''; ?>><?php echo e($c['name']); ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>
    <div class="row">
      <div>
        <label>价格</label>
        <input type="number" step="0.01" name="price" value="<?php echo e($product['price']); ?>" required>
      </div>
      <div>
        <label>库存</label>
        <input type="number" name="stock" value="<?php echo e($product['stock']); ?>" required>
      </div>
    </div>
    <div>
      <label>描述</label>
      <textarea name="description" rows="5" required><?php echo e($product['description']); ?></textarea>
    </div>
    <div>
      <label>当前图片</label><br>
      <img src="<?php echo e(BASE_URL); ?>/assets/images/<?php echo e($product['image']); ?>" style="width:120px;height:120px;object-fit:cover;border:1px solid #eee;border-radius:6px">
    </div>
    <div>
      <label>替换图片（可选）</label>
      <input type="file" name="image" accept="image/*">
    </div>
    <button class="btn" type="submit">保存</button>
    <a class="btn btn-outline" href="<?php echo e(BASE_URL); ?>/admin/products.php">返回</a>
  </form>
<?php include __DIR__ . '/../includes/footer.php'; ?>


