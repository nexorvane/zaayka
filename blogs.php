<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Blogs | Zaayka Desi Kitchen';
$blogs = $pdo->query('SELECT title, slug, excerpt, published_at FROM blogs ORDER BY published_at DESC')->fetchAll();
include __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
    <div class="container">
        <span class="eyebrow">Our Blog</span>
        <h1>Kitchen Stories</h1>
    </div>
</section>

<section>
    <div class="container grid">
        <?php foreach ($blogs as $b): ?>
            <article class="card reveal">
                <p class="muted"><?= e(date('d M Y', strtotime($b['published_at']))) ?></p>
                <h3 style="margin:8px 0"><?= e($b['title']) ?></h3>
                <p><?= e($b['excerpt']) ?></p>
                <a class="card-link" href="<?= url('blog.php?slug=' . urlencode($b['slug'])) ?>">Read More &rarr;</a>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
