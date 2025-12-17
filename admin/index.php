<?php
require_once __DIR__ . '/../includes/functions.php';
if (is_admin()) {
    redirect('/admin/dashboard.php');
}

$email = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $error = '无效的请求。';
    } else {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        if ($email === '' || $password === '') {
            $error = '请填写邮箱与密码。';
        } else {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND role = 'admin' LIMIT 1");
            $stmt->execute([$email]);
            $admin = $stmt->fetch();
            if ($admin && password_verify($password, $admin['password'])) {
                $_SESSION['user'] = $admin;
                $_SESSION['flash'] = '管理员登录成功。';
                redirect('/admin/dashboard.php');
            } else {
                $error = '管理员账号或密码错误。';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>后台登录</title>
    <link rel="stylesheet" href="<?php echo e(BASE_URL); ?>/assets/css/admin.css">
    <style>.login-wrap{max-width:420px;margin:50px auto}.login-card{border:1px solid #e5e7eb;border-radius:10px;padding:16px}.login-card h1{margin:0 0 12px}</style>
</head>
<body>
  <div class="login-wrap">
    <div class="login-card">
      <h1>后台登录</h1>
      <?php if (!empty($_SESSION['flash'])): ?><div class="flash"><?php echo e($_SESSION['flash']); unset($_SESSION['flash']); ?></div><?php endif; ?>
      <?php if ($error): ?><div class="error"><?php echo e($error); ?></div><?php endif; ?>
      <form method="post">
        <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
        <label>邮箱</label>
        <input type="email" name="email" value="<?php echo e($email); ?>" required>
        <label>密码</label>
        <input type="password" name="password" required>
        <button class="btn" type="submit">登录</button>
      </form>
    </div>
  </div>
</body>
</html>


