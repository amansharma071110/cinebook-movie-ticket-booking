<?php
require_once 'config/database.php';
require_once 'includes/functions.php';
if (is_logged_in()) { header('Location: index.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare("SELECT user_id, name, email, password_hash, role FROM users WHERE email=?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        unset($user['password_hash']);
        $_SESSION['user'] = $user;
        header('Location: index.php'); exit;
    }
    $error = 'Email or password is incorrect.';
}
$pageTitle = 'Login';
require 'includes/header.php';
?>
<section class="auth-wrap"><div class="auth-card">
    <p class="eyebrow">WELCOME BACK</p><h1>Log in</h1><p class="muted">Continue your movie night.</p>
    <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
    <form method="post" class="form-stack">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <label>Email address<input type="email" name="email" required></label>
        <label>Password<input type="password" name="password" required></label>
        <button class="btn btn-primary btn-full">Log in</button>
    </form>
    <p class="auth-foot">New here? <a href="register.php">Create an account</a></p>
</div></section>
<?php require 'includes/footer.php'; ?>
