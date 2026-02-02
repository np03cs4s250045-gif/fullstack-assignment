<?php
session_start();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
if (!isLoggedIn()) { header('Location: ../auth/login.php'); exit; }
$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: index.php'); exit; }
$db = getDb();
$stmt = $db->prepare('SELECT user_id FROM properties WHERE id = ?');
$stmt->execute([$id]);
$prop = $stmt->fetch();
if (!$prop) { header('Location: index.php'); exit; }
if (!canDeleteProperty((int)$prop['user_id'])) { header('Location: index.php'); exit; }
$stmt = $db->prepare('DELETE FROM properties WHERE id = ?');
$stmt->execute([$id]);
header('Location: index.php');
exit;
