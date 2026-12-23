<?php
require __DIR__.'/config.php';
if (signed_in()) redirect('dashboard.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_token();
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    $stmt = db()->prepare('SELECT id,password_hash FROM users WHERE email=?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify((string)($_POST['password'] ?? ''), $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$user['id'];
        redirect('dashboard.php');
    }
    $error = 'Invalid email or password.';
}
page_header('Login'); ?>
<section class="card narrow"><h1>Login</h1><p class="error"><?= h($error) ?></p>
<form method="post"><input type="hidden" name="csrf" value="<?= h(token()) ?>">
<label>Email<input required type="email" name="email"></label>
<label>Password<input required type="password" name="password"></label>
<button>Log in</button></form><p>New user? <a href="register.php">Register</a>.</p></section>
<?php page_footer(); ?>
