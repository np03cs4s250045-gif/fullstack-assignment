<?php
$pageTitle = 'Add Property';
$baseUrl = '../';
require_once __DIR__ . '/../includes/header.php';
requireLogin();

$error = '';
$allowed = ['image/jpeg', 'image/png', 'image/gif'];
$uploadDir = __DIR__ . '/../uploads/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && validateCsrf()) {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $house_type = $_POST['house_type'] ?? 'house';
    $bedrooms = (int)($_POST['bedrooms'] ?? 0);
    $bathrooms = (int)($_POST['bathrooms'] ?? 0);
    $imagePath = null;

    if (empty($title) || empty($location) || $price <= 0) {
        $error = 'Title, location and price are required.';
    } else {
        if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $_FILES['image']['tmp_name']);
            finfo_close($finfo);
            if (in_array($mime, $allowed, true)) {
                $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION) ?: 'jpg';
                $filename = 'prop_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
                if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $filename)) {
                    $imagePath = 'uploads/' . $filename;
                }
            }
        }
        $db = getDb();
        $stmt = $db->prepare('INSERT INTO properties (user_id, title, description, location, price, house_type, bedrooms, bathrooms, image_path) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([$_SESSION['user_id'], $title, $description, $location, $price, $house_type, $bedrooms, $bathrooms, $imagePath]);
        header('Location: index.php');
        exit;
    }
}
?>
<h1>Add Property</h1>
<?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
<form method="post" enctype="multipart/form-data" class="property-form">
    <?= csrfField() ?>
    <label>Title *</label>
    <input type="text" name="title" value="<?= e($_POST['title'] ?? '') ?>" required>
    <label>Description</label>
    <textarea name="description" rows="4"><?= e($_POST['description'] ?? '') ?></textarea>
    <label>Location *</label>
    <input type="text" name="location" value="<?= e($_POST['location'] ?? '') ?>" required>
    <label>Price *</label>
    <input type="number" name="price" step="0.01" min="0" value="<?= e($_POST['price'] ?? '') ?>" required>
    <label>House Type</label>
    <select name="house_type">
        <option value="house" <?= ($_POST['house_type'] ?? '') === 'house' ? 'selected' : '' ?>>House</option>
        <option value="apartment" <?= ($_POST['house_type'] ?? '') === 'apartment' ? 'selected' : '' ?>>Apartment</option>
        <option value="condo" <?= ($_POST['house_type'] ?? '') === 'condo' ? 'selected' : '' ?>>Condo</option>
        <option value="land" <?= ($_POST['house_type'] ?? '') === 'land' ? 'selected' : '' ?>>Land</option>
        <option value="other" <?= ($_POST['house_type'] ?? '') === 'other' ? 'selected' : '' ?>>Other</option>
    </select>
    <label>Bedrooms</label>
    <input type="number" name="bedrooms" min="0" value="<?= e($_POST['bedrooms'] ?? '0') ?>">
    <label>Bathrooms</label>
    <input type="number" name="bathrooms" min="0" step="0.5" value="<?= e($_POST['bathrooms'] ?? '0') ?>">
    <label>Property Image</label>
    <input type="file" name="image" accept="image/jpeg,image/png,image/gif">
    <button type="submit">Add Property</button>
</form>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
