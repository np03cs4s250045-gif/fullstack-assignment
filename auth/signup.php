<?php
/**
 * Simple Sign Up - Real Estate Listing Platform
 */
session_start();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCsrf()) {
        $error = 'Invalid request.';
    } else {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';

    if (empty($name) || empty($email) || empty($password)) {
        $error = 'Name, email and password are required.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif ($password !== $password2) {
        $error = 'Passwords do not match.';
    } else {
        $db = getDb();
        $stmt = $db->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = 'Email already registered.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $db->prepare('INSERT INTO users (name, email, password) VALUES (?, ?, ?)');
            $stmt->execute([$name, $email, $hash]);
            $_SESSION['user_id'] = $db->lastInsertId();
            $_SESSION['user_name'] = $name;
            header('Location: ../index.php');
            exit;
        }
    }
    }
}

if (isLoggedIn()) {
    header('Location: ../index.php');
    exit;
}

$pageTitle = 'Sign Up';
$baseUrl = '../';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="auth-box">
    <h1>Sign Up</h1>
    <?php if ($error): ?>
        <p class="error"><?= e($error) ?></p>
    <?php endif; ?>
    <form method="post" action="">
        <?= csrfField() ?>
        <label>Name</label>
        <input type="text" name="name" value="<?= e($_POST['name'] ?? '') ?>" required autofocus>
        <label>Email</label>
        <input type="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" required>
        <label>Password (min 6)</label>
        <input type="password" name="password" required>
        <label>Confirm Password</label>
        <input type="password" name="password2" required>
        <button type="submit">Sign Up</button>
    </form>
    <p class="auth-link">Already have an account? <a href="login.php">Login</a></p>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
