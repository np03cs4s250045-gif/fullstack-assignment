<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Real Estate Listing') ?></title>
    <link rel="stylesheet" href="<?= e($baseUrl ?? '') ?>assets/css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="container">
            <?php $b = $baseUrl ?? ''; ?>
            <a href="<?= e($b) ?>public/index.php" class="logo">Real Estate</a>
            <nav>
                <?php if (isLoggedIn()): ?>
                    <?php $u = currentUser(); ?>
                    <span class="user-name"><?= e($u['name'] ?? '') ?><?php if (isAdmin()): ?> <span class="badge admin">Admin</span><?php endif; ?></span>
                    <a href="<?= e($b) ?>public/index.php">Listings</a>
                    <a href="<?= e($b) ?>public/add.php">Add Property</a>
                    <a href="<?= e($b) ?>public/search.php">Search</a>
                    <a href="<?= e($b) ?>auth/logout.php">Logout</a>
                <?php else: ?>
                    <a href="<?= e($b) ?>auth/login.php">Login</a>
                    <a href="<?= e($b) ?>auth/signup.php">Sign Up</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>
    <main class="container">
