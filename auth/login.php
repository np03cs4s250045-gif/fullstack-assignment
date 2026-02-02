<?php
/**
 * Simple Login - Real Estate Listing Platform
 */
session_start();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCsrf()) {
        $error = 'Invalid request.';
    } else {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Email and password are required.';
    } else {
        $db = getDb();
        $stmt = $db->prepare('SELECT id, email, name, password FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            header('Location: ../index.php');
            exit;
        }
        $error = 'Invalid email or password.';
    }
    }
}

// If already logged in, redirect
if (isLoggedIn()) {
    header('Location: ../index.php');
    exit;
}

$pageTitle = 'Login';
$baseUrl = '../';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="auth-box">
    <h1>Login</h1>
    <?php if ($error): ?>
        <p class="error"><?= e($error) ?></p>
    <?php endif; ?>
    <form method="post" action="">
        <?= csrfField() ?>
        <label>Email</label>
        <input type="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" required autofocus>
        <label>Password</label>
        <input type="password" name="password" required>
        <button type="submit">Login</button>
    </form>
    <p class="auth-link">Don't have an account? <a href="signup.php">Sign up</a></p>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
