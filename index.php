<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Zaayka Desi Kitchen | Authentic Desi Taste • Made With Love';

$signature = $pdo->query('SELECT id, name, description, price, image, is_available, is_signature, (photo IS NOT NULL) AS has_photo FROM menu_items WHERE is_signature = 1 ORDER BY id LIMIT 6')->fetchAll();
$reviews   = $pdo->query('SELECT customer_name, rating, review_text FROM reviews WHERE is_approved = 1 ORDER BY id DESC LIMIT 3')->fetchAll();
$blogs     = $pdo->query('SELECT title, slug, excerpt, published_at FROM blogs ORDER BY published_at DESC LIMIT 3')->fetchAll();
$branchCount = (int)$pdo->query('SELECT COUNT(*) FROM branches WHERE is_active = 1')->fetchColumn();

include __DIR__ . '/includes/header.php';
?>

<section class="hero">
    <div class="container hero-content">
        <h1>ZAAYKA <span>DESI KITCHEN</span></h1>
        <p class="hero-tag">AUTHENTIC DESI TASTE • MADE WITH LOVE</p>
        <p class="muted" style="max-width:560px;margin:0 auto 30px;font-size:1rem;opacity:.85">
            Slow-cooked karahis, smoky kababs and fragrant biryanis, prepared the way our grandmothers taught us.
        </p>
        <div class="hero-buttons">
            <a href="<?= url('order.php') ?>" class="btn">Order Online</a>
            <a href="<?= url('menu.php') ?>" class="btn btn-outline">Explore Menu</a>
        </div>
    </div>
</section>

<section class="alt-bg">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">Our Story</span>
            <h2>A Family Kitchen With Old-School Recipes</h2>
            <p>Zaayka began with one family's recipes and one charcoal grill. Today we cook the same dishes with the same care, for every table we serve.</p>
        </div>
        <div class="stats">
            <div class="stat reveal"><strong>12+</strong>Years of tradition</div>
            <div class="stat reveal"><strong>5,000+</strong>Happy customers</div>
            <div class="stat reveal"><strong><?= $branchCount ?></strong>Branches</div>
            <div class="stat reveal"><strong>20+</strong>Traditional dishes</div>
        </div>
        <p class="muted" style="text-align:center;margin-top:20px">Figures above are sample values. Replace them with your real numbers in index.php.</p>
    </div>
</section>

<section>
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">Why Choose Us</span>
            <h2>Made Properly, Every Time</h2>
        </div>
        <div class="grid">
            <div class="card reveal"><h3>Authentic Recipes</h3><p>Traditional Pakistani recipes, cooked the way they were meant to be.</p></div>
            <div class="card reveal"><h3>Fresh Ingredients</h3><p>Ginger, tomatoes, herbs and meats are chosen fresh every day.</p></div>
            <div class="card reveal"><h3>Experienced Chefs</h3><p>Our kitchen team has spent years mastering the grill, the karahi and the tandoor.</p></div>
            <div class="card reveal"><h3>Quality Service</h3><p>Friendly staff, careful packing and on-time delivery.</p></div>
            <div class="card reveal"><h3>Order Online</h3><p>Order in a few clicks, pay on delivery or by simulated mobile wallet, and track your order.</p></div>
        </div>
    </div>
</section>

<section class="alt-bg">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">Signature Dishes</span>
            <h2>Our Most-Loved Plates</h2>
            <p>Prices in PKR. Add any dish to your cart and check out in minutes.</p>
        </div>
        <div class="grid">
            <?php foreach ($signature as $item): ?>
                <?= food_card($item, 'index.php') ?>
            <?php endforeach; ?>
        </div>
        <div class="form-actions"><a href="<?= url('menu.php') ?>" class="btn btn-outline">View Full Menu</a></div>
    </div>
</section>

<section>
    <div class="container">
        <div class="about-split">
            <div class="reveal">
                <span class="eyebrow">Catering</span>
                <h2>Weddings, Corporate Events and Private Parties</h2>
                <p style="margin:16px 0 24px;opacity:.9">Let us bring the Zaayka kitchen to your event. Custom menus, full service and professional staff for any guest count.</p>
                <a href="<?= url('catering.php') ?>" class="btn">Book Catering</a>
            </div>
            <div class="card reveal">
                <h3>Popular Catering Choices</h3>
                <p>Wedding buffets &bull; Corporate lunch boxes &bull; Birthday platters &bull; Family gatherings</p>
            </div>
        </div>
    </div>
</section>

<section class="alt-bg">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">Reviews</span>
            <h2>What Our Guests Say</h2>
        </div>
        <div class="grid">
            <?php foreach ($reviews as $r): ?>
                <div class="card reveal">
                    <p style="color:var(--golden);letter-spacing:2px"><?= str_repeat('★', (int)$r['rating']) ?></p>
                    <p style="margin:12px 0;font-style:italic">"<?= e($r['review_text']) ?>"</p>
                    <strong><?= e($r['customer_name']) ?></strong>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section>
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">From the Blog</span>
            <h2>Kitchen Stories</h2>
        </div>
        <div class="grid">
            <?php foreach ($blogs as $b): ?>
                <article class="card reveal">
                    <p class="muted"><?= e(date('d M Y', strtotime($b['published_at']))) ?></p>
                    <h3 style="margin:8px 0"><?= e($b['title']) ?></h3>
                    <p><?= e($b['excerpt']) ?></p>
                    <a class="card-link" href="<?= url('blog.php?slug=' . urlencode($b['slug'])) ?>">Read More &rarr;</a>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="alt-bg">
    <div class="container reveal" style="text-align:center">
        <span class="eyebrow">Visit Us</span>
        <h2>Dine With Us or Reserve a Table</h2>
        <p style="margin:14px auto 28px;max-width:560px;opacity:.85">Find our branches, opening hours and directions, or book a table for your family or team.</p>
        <div class="hero-buttons">
            <a href="<?= url('locations.php') ?>" class="btn btn-outline">Find a Branch</a>
            <a href="<?= url('reservation.php') ?>" class="btn">Reserve a Table</a>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
