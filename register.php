<?php
require __DIR__.'/config.php';
if (signed_in()) redirect('dashboard.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_token();
    $name = trim((string)($_POST['name'] ?? ''));
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    $password = (string)($_POST['password'] ?? '');
    if (mb_strlen($name) < 2 || mb_strlen($name) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
        $error = 'Enter a valid name, email and password (at least 8 characters).';
    } else {
        try {
            $stmt = db()->prepare('INSERT INTO users(name,email,password_hash) VALUES(?,?,?)');
            $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int)db()->lastInsertId();
            redirect('dashboard.php');
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') $error = 'That email is already registered.';
            else throw $e;
        }
    }
}
page_header('Register'); ?>
<section class="card narrow"><h1>Register</h1><p class="error"><?= h($error) ?></p>
<form method="post"><input type="hidden" name="csrf" value="<?= h(token()) ?>">
<label>Full name<input required maxlength="100" name="name" value="<?= h($_POST['name'] ?? '') ?>"></label>
<label>Email<input required type="email" name="email" value="<?= h($_POST['email'] ?? '') ?>"></label>
<label>Password (8+ characters)<input required minlength="8" type="password" name="password"></label>
<button>Create account</button></form><p>Already registered? <a href="login.php">Log in</a>.</p></section>
<?php page_footer(); ?>
