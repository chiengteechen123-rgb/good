<?php
require_once __DIR__ . '/../includes/admin_header.php';

$error = '';
// 创建或更新
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $_SESSION['flash'] = '无效请求。';
        redirect('/admin/categories.php');
    }
    $action = $_POST['action'] ?? '';
    if ($action === 'create') {
        $name = trim($_POST['name'] ?? '');
        $desc = trim($_POST['description'] ?? '');
        if ($name === '') {
            $_SESSION['flash'] = '分类名称不能为空。';
        } else {
            $stmt = $pdo->prepare("INSERT INTO categories (name, description) VALUES (?, ?)");
            $stmt->execute([$name, $desc]);
            $_SESSION['flash'] = '分类已创建。';
        }
        redirect('/admin/categories.php');
    }
    if ($action === 'update') {
        $id = (int)($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $desc = trim($_POST['description'] ?? '');
        if ($id>0 && $name!=='') {
            $stmt = $pdo->prepare("UPDATE categories SET name=?, description=? WHERE id=?");
            $stmt->execute([$name, $desc, $id]);
            $_SESSION['flash'] = '分类已更新。';
        }
        redirect('/admin/categories.php');
    }
    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id>0) {
            // 若绑定商品不可删
            $ref = $pdo->prepare("SELECT COUNT(*) FROM products WHERE category_id=?");
            $ref->execute([$id]);
            if ($ref->fetchColumn() > 0) {
                $_SESSION['flash'] = '该分类下存在商品，不可删除。';
            } else {
                $stmt = $pdo->prepare("DELETE FROM categories WHERE id=?");
                $stmt->execute([$id]);
                $_SESSION['flash'] = '分类已删除。';
            }
        }
        redirect('/admin/categories.php');
    }
}

$categories = $pdo->query("SELECT * FROM categories ORDER BY created_at DESC")->fetchAll();
?>
  <h1>分类管理</h1>
  <?php flash_message(); ?>
  <div class="grid cols-3">
    <div class="card">
      <h3>新增分类</h3>
      <form method="post">
        <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
        <input type="hidden" name="action" value="create">
        <label>名称</label>
        <input type="text" name="name" required>
        <label>描述</label>
        <textarea name="description" rows="3"></textarea>
        <button class="btn" type="submit">创建</button>
      </form>
    </div>
    <div class="card" style="grid-column: span 2;">
      <h3>分类列表</h3>
      <table class="table">
        <thead><tr><th>ID</th><th>名称</th><th>描述</th><th>操作</th></tr></thead>
        <tbody>
        <?php foreach ($categories as $c): ?>
          <tr>
            <td><?php echo (int)$c['id']; ?></td>
            <td><?php echo e($c['name']); ?></td>
            <td><?php echo e($c['description']); ?></td>
            <td>
              <details>
                <summary>编辑</summary>
                <form method="post" class="card" style="margin-top:8px;">
                  <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
                  <input type="hidden" name="action" value="update">
                  <input type="hidden" name="id" value="<?php echo (int)$c['id']; ?>">
                  <label>名称</label>
                  <input type="text" name="name" value="<?php echo e($c['name']); ?>" required>
                  <label>描述</label>
                  <textarea name="description" rows="3"><?php echo e($c['description']); ?></textarea>
                  <button class="btn" type="submit">保存</button>
                </form>
              </details>
              <form method="post" style="display:inline" onsubmit="return confirm('确认删除分类？');">
                <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?php echo (int)$c['id']; ?>">
                <button class="btn btn-danger">删除</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
<?php include __DIR__ . '/../includes/footer.php'; ?>


