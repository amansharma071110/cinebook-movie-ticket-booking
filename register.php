<?php
require_once 'config/database.php';
require_once 'includes/functions.php';
if (is_logged_in()) { header('Location: index.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
        $error = 'Enter your name, a valid email and a password with at least 8 characters.';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)");
            $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
            flash('Account created. Please log in.');
            header('Location: login.php'); exit;
        } catch (PDOException $e) {
            $error = 'This email is already registered.';
        }
    }
}
$pageTitle = 'Create Account';
require 'includes/header.php';
?>
<section class="auth-wrap"><div class="auth-card">
    <p class="eyebrow">JOIN CINEBOOK</p><h1>Create account</h1><p class="muted">Sign up to reserve your favourite seats.</p>
    <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
    <form method="post" class="form-stack">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <label>Full name<input name="name" required maxlength="100" value="<?= e($_POST['name'] ?? '') ?>"></label>
        <label>Email address<input type="email" name="email" required maxlength="120" value="<?= e($_POST['email'] ?? '') ?>"></label>
        <label>Password<input type="password" name="password" required minlength="8"></label>
        <button class="btn btn-primary btn-full">Create account</button>
    </form>
    <p class="auth-foot">Already registered? <a href="login.php">Log in</a></p>
</div></section>
<?php require 'includes/footer.php'; ?>
