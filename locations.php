<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Locations | Zaayka Desi Kitchen';
$branches = $pdo->query('SELECT * FROM branches WHERE is_active = 1 ORDER BY city, name')->fetchAll();
include __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
    <div class="container">
        <span class="eyebrow">Find Us</span>
        <h1>Our Branches</h1>
        <p class="muted" style="margin-top:10px">The branches below are SAMPLE locations. Replace them with real details in the database.</p>
    </div>
</section>

<section>
    <div class="container grid">
        <?php foreach ($branches as $b): ?>
            <article class="card reveal">
                <h3><?= e($b['name']) ?></h3>
                <p class="muted"><?= e($b['city']) ?></p>
                <p style="margin:12px 0"><?= e($b['address']) ?></p>
                <p><strong>Phone:</strong> <?= e($b['phone']) ?></p>
                <p><strong>Hours:</strong> <?= e($b['opening_hours']) ?></p>
                <?php if ($b['map_url']): ?>
                    <p style="margin-top:14px"><a class="card-link" href="<?= e($b['map_url']) ?>" target="_blank" rel="noopener">Get Directions &rarr;</a></p>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
