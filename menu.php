<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Menu | Zaayka Desi Kitchen';

$categories = $pdo->query('SELECT id, name, slug FROM categories ORDER BY sort_order')->fetchAll();
$rows = $pdo->query('SELECT id, category_id, name, description, price, image, is_available, is_signature, (photo IS NOT NULL) AS has_photo FROM menu_items ORDER BY name')->fetchAll();
// Group the items by category id
$grouped = [];
foreach ($rows as $row) {
    $grouped[$row['category_id']][] = $row;
}

include __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
    <div class="container">
        <span class="eyebrow">Our Menu</span>
        <h1>Taste the Tradition</h1>
        <p class="muted" style="margin-top:10px">All prices in PKR.</p>
    </div>
</section>

<section>
    <div class="container">
        <div class="filter-bar" data-filter-group=".menu-section">
            <button class="filter-btn active" data-filter="all">All</button>
            <?php foreach ($categories as $cat): ?>
                <button class="filter-btn" data-filter="<?= e($cat['slug']) ?>"><?= e($cat['name']) ?></button>
            <?php endforeach; ?>
        </div>

        <?php foreach ($categories as $cat): ?>
            <div class="menu-section" data-category="<?= e($cat['slug']) ?>">
                <h2 class="menu-category-title"><?= e($cat['name']) ?></h2>
                <div class="grid">
                    <?php if (empty($grouped[$cat['id']])): ?>
                        <p class="empty">No items in this category yet.</p>
                    <?php else: ?>
                        <?php foreach ($grouped[$cat['id']] as $item): ?>
                            <?= food_card($item, 'menu.php') ?>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
