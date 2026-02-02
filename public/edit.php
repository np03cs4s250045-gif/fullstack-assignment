<?php
$pageTitle = 'Edit Property';
$baseUrl = '../';
require_once __DIR__ . '/../includes/header.php';
requireLogin();

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: index.php'); exit; }
$db = getDb();
$stmt = $db->prepare('SELECT * FROM properties WHERE id = ? AND user_id = ?');
$stmt->execute([$id, $_SESSION['user_id']]);
$prop = $stmt->fetch();
if (!$prop) { header('Location: index.php'); exit; }

$error = '';
$allowed = ['image/jpeg', 'image/png', 'image/gif'];
$uploadDir = __DIR__ . '/../uploads/';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && validateCsrf()) {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $house_type = $_POST['house_type'] ?? 'house';
    $bedrooms = (int)($_POST['bedrooms'] ?? 0);
    $bathrooms = (int)($_POST['bathrooms'] ?? 0);
    $imagePath = $prop['image_path'];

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
        $stmt = $db->prepare('UPDATE properties SET title=?, description=?, location=?, price=?, house_type=?, bedrooms=?, bathrooms=?, image_path=? WHERE id=? AND user_id=?');
        $stmt->execute([$title, $description, $location, $price, $house_type, $bedrooms, $bathrooms, $imagePath, $id, $_SESSION['user_id']]);
        header('Location: index.php');
        exit;
    }
} else {
    $_POST = $prop;
}
?>
<h1>Edit Property</h1>
<?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
<form method="post" enctype="multipart/form-data" class="property-form">
    <?= csrfField() ?>
    <label>Title *</label>
    <input type="text" name="title" value="<?= e($prop['title']) ?>" required>
    <label>Description</label>
    <textarea name="description" rows="4"><?= e($prop['description']) ?></textarea>
    <label>Location *</label>
    <input type="text" name="location" value="<?= e($prop['location']) ?>" required>
    <label>Price *</label>
    <input type="number" name="price" step="0.01" min="0" value="<?= e($prop['price']) ?>" required>
    <label>House Type</label>
    <select name="house_type">
        <?php foreach (['house','apartment','condo','land','other'] as $t): ?>
        <option value="<?= $t ?>" <?= $prop['house_type'] === $t ? 'selected' : '' ?>><?= ucfirst($t) ?></option>
        <?php endforeach; ?>
    </select>
    <label>Bedrooms</label>
    <input type="number" name="bedrooms" min="0" value="<?= e($prop['bedrooms']) ?>">
    <label>Bathrooms</label>
    <input type="number" name="bathrooms" min="0" step="0.5" value="<?= e($prop['bathrooms']) ?>">
    <label>Property Image</label>
    <?php if ($prop['image_path']): ?><p>Current: <img src="../<?= e($prop['image_path']) ?>" alt="" style="max-height:80px;"></p><?php endif; ?>
    <input type="file" name="image" accept="image/jpeg,image/png,image/gif">
    <button type="submit">Update Property</button>
</form>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
