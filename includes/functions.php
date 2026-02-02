<?php
/**
 * Helper functions - Real Estate Listing Platform
 */

function e(?string $s): string {
    return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8');
}

function isLoggedIn(): bool {
    return isset($_SESSION['user_id']);
}

function requireLogin(): void {
    if (!isLoggedIn()) {
        header('Location: ../auth/login.php');
        exit;
    }
}

function currentUser(): ?array {
    if (!isLoggedIn()) return null;
    $db = getDb();
    $stmt = $db->prepare('SELECT id, email, name, role FROM users WHERE id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();
    return $user ?: null;
}

function isAdmin(): bool {
    $u = currentUser();
    return $u && ($u['role'] ?? '') === 'admin';
}

/** Only the listing owner can edit. */
function canEditProperty(int $propertyUserId): bool {
    if (!isLoggedIn()) return false;
    return (int) $_SESSION['user_id'] === $propertyUserId;
}

/** Owner or admin can delete. */
function canDeleteProperty(int $propertyUserId): bool {
    if (!isLoggedIn()) return false;
    return (int) $_SESSION['user_id'] === $propertyUserId || isAdmin();
}

function redirect(string $url, int $code = 302): void {
    header('Location: ' . $url, true, $code);
    exit;
}

function csrfField(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return '<input type="hidden" name="csrf_token" value="' . e($_SESSION['csrf_token']) . '">';
}

function validateCsrf(): bool {
    return isset($_POST['csrf_token'], $_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $_POST['csrf_token']);
}
