<?php
require 'includes/db.php';
$error = '';
$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim($_POST['email'] ?? ''));
    $pass = $_POST['password'] ?? '';
    if (!csrf_ok()) {
        $error = 'Session expired. Please try again.';
    } else {
        $st = $pdo->prepare('SELECT * FROM users WHERE email=?');
        $st->execute([$email]);
        $u = $st->fetch();
        if ($u && password_verify($pass, $u['password'])) {
            session_regenerate_id(true);
            $_SESSION['uid'] = (int)$u['id'];
            header('Location: ' . ($u['role'] === 'admin' ? 'admin.php' : 'index.php')); exit;
        }
        $error = 'Email or password is incorrect.';
    }
}
$pageTitle = 'Log in';
include 'includes/header.php';
?>
<section class="auth">
  <h1>Log in</h1>
  <?php if ($error): ?><div class="notice err"><?= e($error) ?></div><?php endif; ?>
  <form method="post" class="form">
    <?= csrf_field() ?>
    <label>Email <input type="email" name="email" value="<?= e($email) ?>" required></label>
    <label>Password <input type="password" name="password" required></label>
    <button class="btn" type="submit">Log in</button>
  </form>
  <p class="muted">New here? <a href="signup.php">Create an account</a></p>
  <p class="hint">Admin demo login: admin@example.com / admin123</p>
</section>
<?php include 'includes/footer.php'; ?>
