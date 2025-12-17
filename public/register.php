<?php
require_once __DIR__ . '/../includes/functions.php';

if (is_logged_in()) {
    redirect('/public/index.php');
}

$name = '';
$email = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $error = '无效的请求。';
    } else {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $password2 = $_POST['password2'] ?? '';
        if ($name === '' || $email === '' || $password === '' || $password2 === '') {
            $error = '请完整填写表单。';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = '邮箱格式不正确。';
        } elseif ($password !== $password2) {
            $error = '两次密码输入不一致。';
        } else {
            // 邮箱唯一性校验
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $error = '该邮箱已注册。';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $ins = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'user')");
                $ins->execute([$name, $email, $hash]);
                $_SESSION['flash'] = '注册成功，请登录。';
                redirect('/public/login.php');
            }
        }
    }
}
include __DIR__ . '/../includes/header.php';
?>
  <section class="section auth">
    <h1>注册</h1>
    <?php if ($error): ?><div class="error"><?php echo e($error); ?></div><?php endif; ?>
    <form method="post" class="auth-form">
      <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
      <label>姓名</label>
      <input type="text" name="name" value="<?php echo e($name); ?>" required>
      <label>邮箱</label>
      <input type="email" name="email" value="<?php echo e($email); ?>" required>
      <label>密码</label>
      <input type="password" name="password" required>
      <label>确认密码</label>
      <input type="password" name="password2" required>
      <button class="btn" type="submit">注册</button>
      <p>已有账号？<a href="<?php echo e(BASE_URL); ?>/public/login.php">登录</a></p>
    </form>
  </section>
<?php include __DIR__ . '/../includes/footer.php'; ?>


