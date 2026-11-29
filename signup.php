<?php
require 'includes/db.php';
$errors = [];
$name = $email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_ok()) { $errors[] = 'Session expired. Please try again.'; }
    $name = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $pass = $_POST['password'] ?? '';
    if ($name === '') $errors[] = 'Enter your full name.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
    if (strlen($pass) < 6) $errors[] = 'Password must be at least 6 characters.';
    if (!$errors) {
        $st = $pdo->prepare('SELECT id FROM users WHERE email=?');
        $st->execute([$email]);
        if ($st->fetch()) {
            $errors[] = 'That email is already registered. Try logging in.';
        } else {
            $st = $pdo->prepare('INSERT INTO users (name,email,password,role) VALUES (?,?,?,"user")');
            $st->execute([$name, $email, password_hash($pass, PASSWORD_DEFAULT)]);
            session_regenerate_id(true);
            $_SESSION['uid'] = (int)$pdo->lastInsertId();
            flash('Account created. You can now register for events.');
            header('Location: index.php'); exit;
        }
    }
}
$pageTitle = 'Sign up';
include 'includes/header.php';
?>
<section class="auth">
  <h1>Create your account</h1>
  <?php foreach ($errors as $er): ?><div class="notice err"><?= e($er) ?></div><?php endforeach; ?>
  <form method="post" class="form" novalidate>
    <?= csrf_field() ?>
    <label>Full name <input type="text" name="name" value="<?= e($name) ?>" required></label>
    <label>Email <input type="email" name="email" value="<?= e($email) ?>" required></label>
    <label>Password <input type="password" name="password" minlength="6" required></label>
    <button class="btn" type="submit">Create account</button>
  </form>
  <p class="muted">Already have an account? <a href="login.php">Log in</a></p>
</section>
<?php include 'includes/footer.php'; ?>
