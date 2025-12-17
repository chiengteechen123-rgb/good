<?php
require_once __DIR__ . '/../includes/admin_header.php';
$categories = fetch_categories($pdo);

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
        // 处理图片上传
        $imageName = '';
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
        } else {
            $error = '请上传商品图片。';
        }
        if ($error === '') {
            $stmt = $pdo->prepare("INSERT INTO products (category_id, name, description, price, stock, image) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$category_id, $name, $description, $price, $stock, $imageName]);
            $_SESSION['flash'] = '商品已新增。';
            redirect('/admin/products.php');
        }
    }
}
?>
  <h1>新增商品</h1>
  <?php if ($error): ?><div class="error"><?php echo e($error); ?></div><?php endif; ?>
  <form method="post" enctype="multipart/form-data" class="card">
    <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
    <div class="row">
      <div>
        <label>名称</label>
        <input type="text" name="name" required>
      </div>
      <div>
        <label>分类</label>
        <select name="category_id" required>
          <?php foreach ($categories as $c): ?>
            <option value="<?php echo (int)$c['id']; ?>"><?php echo e($c['name']); ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>
    <div class="row">
      <div>
        <label>价格</label>
        <input type="number" step="0.01" name="price" required>
      </div>
      <div>
        <label>库存</label>
        <input type="number" name="stock" required>
      </div>
    </div>
    <div>
      <label>描述</label>
      <textarea name="description" rows="5" required></textarea>
    </div>
    <div>
      <label>图片</label>
      <input type="file" name="image" accept="image/*" required>
    </div>
    <button class="btn" type="submit">保存</button>
    <a class="btn btn-outline" href="<?php echo e(BASE_URL); ?>/admin/products.php">返回</a>
  </form>
<?php include __DIR__ . '/../includes/footer.php'; ?>


