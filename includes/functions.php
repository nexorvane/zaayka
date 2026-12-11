<?php
require_once __DIR__ . '/../config/db.php';

define('DELIVERY_CHARGE', 150);
define('FREE_DELIVERY_MIN', 3000);

// Escape output to prevent XSS
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function url($path = '') {
    return SITE_URL . '/' . ltrim($path, '/');
}

function price($amount) {
    return 'PKR ' . number_format((float)$amount, 0);
}

function redirect($path) {
    header('Location: ' . url($path));
    exit;
}

// Flash messages (shown once after a redirect)
function set_flash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash() {
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}

// CSRF protection
function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field() {
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function csrf_valid() {
    return isset($_POST['csrf_token'], $_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $_POST['csrf_token']);
}

// Customer login
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function require_login() {
    if (!is_logged_in()) {
        set_flash('error', 'Please log in to continue.');
        redirect('login.php');
    }
}

// Admin login and role check
function is_admin() {
    return isset($_SESSION['admin_id']);
}

function require_admin($role = null) {
    if (!is_admin() || ($role !== null && ($_SESSION['admin_role'] ?? '') !== $role)) {
        redirect('admin/login.php');
    }
}

// Input helpers
function clean($value, $max = 255) {
    return mb_substr(trim((string)$value), 0, $max);
}

function valid_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function valid_phone($phone) {
    return (bool)preg_match('/^[0-9+\-\s]{7,20}$/', $phone);
}

function show_errors($errors) {
    if (!$errors) return '';
    $html = '<div class="error-box"><ul>';
    foreach ($errors as $err) {
        $html .= '<li>' . e($err) . '</li>';
    }
    return $html . '</ul></div>';
}

// Cart (stored in the PHP session as product_id => quantity)
function cart_items() {
    return $_SESSION['cart'] ?? [];
}

function cart_count() {
    return array_sum(cart_items());
}

// Builds the item list and totals from the database (never trust prices from the browser)
function cart_summary($pdo) {
    $cart = cart_items();
    $items = [];
    $subtotal = 0;

    if ($cart) {
        $ids = array_map('intval', array_keys($cart));
        $marks = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $pdo->prepare("SELECT id, name, price, image, is_available FROM menu_items WHERE id IN ($marks)");
        $stmt->execute($ids);
        foreach ($stmt->fetchAll() as $row) {
            $row['qty'] = (int)$cart[$row['id']];
            $row['line_total'] = $row['qty'] * $row['price'];
            $subtotal += $row['line_total'];
            $items[] = $row;
        }
    }

    $delivery = ($subtotal > 0 && $subtotal < FREE_DELIVERY_MIN) ? DELIVERY_CHARGE : 0;

    return [
        'items'    => $items,
        'subtotal' => $subtotal,
        'delivery' => $delivery,
        'total'    => $subtotal + $delivery,
    ];
}

// Reusable food card used on the homepage and menu page
function food_card($item, $redirect = 'menu.php') {
    // Uploaded photo (stored in the database) is used first, then any file path
    if (!empty($item['has_photo'])) {
        $imgSrc = url('image.php?item=' . (int)$item['id']);
    } elseif (!empty($item['image'])) {
        $imgSrc = url($item['image']);
    } else {
        $imgSrc = '';
    }

    ob_start(); ?>
    <article class="food-card reveal">
        <div class="food-img">
            <span class="food-fallback"><?= e(mb_substr($item['name'], 0, 1)) ?></span>
            <?php if ($imgSrc !== ''): ?>
                <img src="<?= e($imgSrc) ?>" alt="<?= e($item['name']) ?>" loading="lazy" onerror="this.remove()">
            <?php endif; ?>
        </div>
        <div class="food-body">
            <?php if (!empty($item['is_signature'])): ?><span class="badge-sig">SIGNATURE</span><?php endif; ?>
            <h3><?= e($item['name']) ?></h3>
            <p><?= e($item['description']) ?></p>
            <div class="food-foot">
                <span class="price"><?= price($item['price']) ?></span>
                <?php if ($item['is_available']): ?>
                    <form method="post" action="<?= url('cart_handler.php') ?>">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="add">
                        <input type="hidden" name="item_id" value="<?= (int)$item['id'] ?>">
                        <input type="hidden" name="qty" value="1">
                        <input type="hidden" name="redirect" value="<?= e($redirect) ?>">
                        <button type="submit" class="btn btn-small">Add to Cart</button>
                    </form>
                <?php else: ?>
                    <span class="badge-out">Currently unavailable</span>
                <?php endif; ?>
            </div>
        </div>
    </article>
    <?php return ob_get_clean();
}