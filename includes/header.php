<?php
require_once __DIR__ . '/functions.php';
$pageTitle   = $pageTitle ?? 'Zaayka Desi Kitchen';
$currentPage = basename($_SERVER['PHP_SELF']);
$flash       = get_flash();
$navLinks = [
    'index.php'     => 'Home',
    'about.php'     => 'About Us',
    'menu.php'      => 'Menu',
    'catering.php'  => 'Catering',
    'locations.php' => 'Locations',
    'gallery.php'   => 'Gallery',
    'blogs.php'     => 'Blogs',
    'contact.php'   => 'Contact',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= url('assets/css/style.css') ?>">
</head>
<body>

<header class="site-header">
    <div class="container nav-wrap">
        <a href="<?= url('index.php') ?>" class="logo">
            <span class="logo-main">ZAAYKA</span>
            <span class="logo-sub">DESI KITCHEN</span>
        </a>

        <button class="nav-toggle" type="button" aria-label="Open menu" aria-expanded="false" aria-controls="mainNav">
            <span></span><span></span><span></span>
        </button>

        <nav class="main-nav" id="mainNav">
            <?php foreach ($navLinks as $file => $label): ?>
                <a href="<?= url($file) ?>" class="<?= $currentPage === $file ? 'active' : '' ?>"><?= e($label) ?></a>
            <?php endforeach; ?>
            <a href="<?= url('cart.php') ?>" class="cart-link">Cart (<?= cart_count() ?>)</a>
            <?php if (is_logged_in()): ?>
                <a href="<?= url('profile.php') ?>">My Account</a>
                <a href="<?= url('logout.php') ?>">Logout</a>
            <?php else: ?>
                <a href="<?= url('login.php') ?>">Login</a>
            <?php endif; ?>
            <a href="<?= url('order.php') ?>" class="btn btn-order">Order Now</a>
        </nav>
    </div>
</header>

<?php if ($flash): ?>
<div class="container flash-wrap">
    <div class="flash flash-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
</div>
<?php endif; ?>

<main>
