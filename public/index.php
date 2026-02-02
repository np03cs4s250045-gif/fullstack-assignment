<?php
$pageTitle = 'Property Listings';
$baseUrl = '../';
require_once __DIR__ . '/../includes/header.php';
requireLogin();

$db = getDb();
$stmt = $db->query('SELECT p.*, u.name AS owner_name FROM properties p LEFT JOIN users u ON p.user_id = u.id ORDER BY p.created_at DESC');
$properties = $stmt->fetchAll();
?>
<h1>All Property Listings</h1>
<p><a href="search.php" class="btn">Search Listings</a> <a href="add.php" class="btn">Add New Property</a></p>
<?php if (empty($properties)): ?>
    <p>No properties yet. <a href="add.php">Add your first listing</a>.</p>
<?php else: ?>
    <div class="property-grid" id="property-grid">
        <?php foreach ($properties as $p): ?>
        <article class="property-card" data-location="<?= e($p['location']) ?>" data-price="<?= (float)$p['price'] ?>" data-type="<?= e($p['house_type']) ?>">
            <?php if ($p['image_path']): ?>
                <img src="../<?= e($p['image_path']) ?>" alt="<?= e($p['title']) ?>">
            <?php else: ?>
                <div class="no-image">No image</div>
            <?php endif; ?>
            <div class="card-body">
                <h2><?= e($p['title']) ?></h2>
                <p class="location"><?= e($p['location']) ?></p>
                <p class="price">$<?= number_format($p['price']) ?></p>
                <p class="type"><?= e(ucfirst($p['house_type'])) ?></p>
                <?php if (!empty($p['owner_name'])): ?>
                    <p class="owner">by <?= e($p['owner_name']) ?></p>
                <?php endif; ?>
                <div class="actions">
                    <?php if (canEditProperty((int)$p['user_id'])): ?>
                        <a href="edit.php?id=<?= (int)$p['id'] ?>" class="btn small">Edit</a>
                    <?php endif; ?>
                    <?php if (canDeleteProperty((int)$p['user_id'])): ?>
                        <a href="delete.php?id=<?= (int)$p['id'] ?>" class="btn small danger" onclick="return confirm('Delete this property?');">Delete</a>
                    <?php endif; ?>
                </div>
            </div>
        </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
