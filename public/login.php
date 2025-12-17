<?php
require_once __DIR__ . '/../includes/functions.php';

if (is_logged_in()) {
    redirect('/public/index.php');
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
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();
            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user'] = $user;
                $_SESSION['flash'] = '登录成功。';
                redirect('/public/index.php');
            } else {
                $error = '邮箱或密码错误。';
            }
        }
    }
}
include __DIR__ . '/../includes/header.php';
?>
  <section class="section auth">
    <h1>登录</h1>
    <?php if ($error): ?><div class="error"><?php echo e($error); ?></div><?php endif; ?>
    <form method="post" class="auth-form">
      <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
      <label>邮箱</label>
      <input type="email" name="email" value="<?php echo e($email); ?>" required>
      <label>密码</label>
      <input type="password" name="password" required>
      <button class="btn" type="submit">登录</button>
      <p>没有账号？<a href="<?php echo e(BASE_URL); ?>/public/register.php">注册</a></p>
    </form>
  </section>
<?php include __DIR__ . '/../includes/footer.php'; ?>


