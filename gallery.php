<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Gallery | Zaayka Desi Kitchen';
$photos = $pdo->query('SELECT category, title, image FROM gallery ORDER BY id')->fetchAll();
$categories = ['interior' => 'Restaurant Interior', 'food' => 'Food', 'bbq' => 'BBQ', 'events' => 'Events', 'catering' => 'Catering'];
include __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
    <div class="container">
        <span class="eyebrow">Gallery</span>
        <h1>Moments at Zaayka</h1>
    </div>
</section>

<section>
    <div class="container">
        <div class="filter-bar" data-filter-group=".gallery-item">
            <button class="filter-btn active" data-filter="all">All</button>
            <?php foreach ($categories as $key => $label): ?>
                <button class="filter-btn" data-filter="<?= e($key) ?>"><?= e($label) ?></button>
            <?php endforeach; ?>
        </div>
        <div class="gallery-grid">
            <?php foreach ($photos as $p): ?>
                <div class="gallery-item reveal" data-category="<?= e($p['category']) ?>">
                    <?php if (!empty($p['image'])): ?>
                        <img src="<?= e(url($p['image'])) ?>" alt="<?= e($p['title']) ?>" loading="lazy" onerror="this.remove()">
                    <?php endif; ?>
                    <span><?= e($p['title']) ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
