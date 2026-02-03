<?php
/**
 * Database configuration - Real Estate Listing Platform
 * All table creation and default users are set up here.
 */
require_once __DIR__ . '/init.php';

define('DB_HOST', 'localhost');
define('DB_NAME', 'np03cs4s250045');
define('DB_USER', 'np03cs4s250045');
define('DB_PASS', 'xTvAXuFepQ');

// Demo agent (for testing)
define('DEMO_AGENT_EMAIL', 'agent@example.com');
define('DEMO_AGENT_PASSWORD', 'agent123');
define('DEMO_AGENT_NAME', 'Demo Agent');

// Admin username and password (stored here; used to create admin user in DB)
define('ADMIN_EMAIL', 'admin@example.com');
define('ADMIN_PASSWORD', 'admin123');
define('ADMIN_NAME', 'Admin');

function getDb(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $opts = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ];
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $opts);
        } catch (PDOException $e) {
            if ($e->getCode() == 1049) {
                ensureDatabaseExists();
                $pdo = new PDO($dsn, DB_USER, DB_PASS, $opts);
            } else {
                throw $e;
            }
        }
        ensureTablesAndUsers($pdo);
    }
    return $pdo;
}

function ensureDatabaseExists(): void {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    $pdo->exec('CREATE DATABASE IF NOT EXISTS `' . str_replace('`', '``', DB_NAME) . '`');
}

function ensureTablesAndUsers(PDO $pdo): void {
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            email VARCHAR(255) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            name VARCHAR(100) NOT NULL,
            role ENUM('agent', 'admin') NOT NULL DEFAULT 'agent',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS properties (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            title VARCHAR(200) NOT NULL,
            description TEXT,
            location VARCHAR(200) NOT NULL,
            price DECIMAL(12, 2) NOT NULL,
            house_type ENUM('house', 'apartment', 'condo', 'land', 'other') NOT NULL DEFAULT 'house',
            bedrooms INT DEFAULT 0,
            bathrooms INT DEFAULT 0,
            image_path VARCHAR(255) DEFAULT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        )
    ");

    $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
    $stmt->execute([DEMO_AGENT_EMAIL]);
    if (!$stmt->fetch()) {
        $hash = password_hash(DEMO_AGENT_PASSWORD, PASSWORD_DEFAULT);
        $ins = $pdo->prepare('INSERT INTO users (email, password, name, role) VALUES (?, ?, ?, ?)');
        $ins->execute([DEMO_AGENT_EMAIL, $hash, DEMO_AGENT_NAME, 'agent']);
    }

    $stmt->execute([ADMIN_EMAIL]);
    if (!$stmt->fetch()) {
        $hash = password_hash(ADMIN_PASSWORD, PASSWORD_DEFAULT);
        $ins = $pdo->prepare('INSERT INTO users (email, password, name, role) VALUES (?, ?, ?, ?)');
        $ins->execute([ADMIN_EMAIL, $hash, ADMIN_NAME, 'admin']);
    }
}
