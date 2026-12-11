<?php
require_once __DIR__ . '/includes/functions.php';

$slug = clean($_GET['slug'] ?? '', 160);
$stmt = $pdo->prepare('SELECT title, content, published_at FROM blogs WHERE slug = ?');
$stmt->execute([$slug]);
$post = $stmt->fetch();

$pageTitle = $post ? $post['title'] . ' | Zaayka Desi Kitchen' : 'Post Not Found | Zaayka Desi Kitchen';
include __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
    <div class="container">
        <?php if ($post): ?>
            <span class="eyebrow"><?= e(date('d M Y', strtotime($post['published_at']))) ?></span>
            <h1><?= e($post['title']) ?></h1>
        <?php else: ?>
            <h1>Post Not Found</h1>
        <?php endif; ?>
    </div>
</section>

<section>
    <div class="container page-body">
        <?php if ($post): ?>
            <p><?= nl2br(e($post['content'])) ?></p>
        <?php else: ?>
            <p class="empty">Sorry, this post does not exist.</p>
        <?php endif; ?>
        <p style="margin-top:30px"><a class="card-link" href="<?= url('blogs.php') ?>">&larr; Back to all posts</a></p>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
