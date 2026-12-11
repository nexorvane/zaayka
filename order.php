<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Checkout | Zaayka Desi Kitchen';
require_login(); // Customers must log in so the order appears in their history

// Returns a valid coordinate or null
function coord_or_null($value, $limit) {
    if ($value === '' || !is_numeric($value)) return null;
    $f = (float)$value;
    return abs($f) <= $limit ? round($f, 7) : null;
}

$summary = cart_summary($pdo);
if (!$summary['items']) {
    set_flash('error', 'Your cart is empty. Add some dishes first.');
    redirect('menu.php');
}

// Pre-fill the form (and saved location) for logged-in customers
$form = [
    'name' => '', 'phone' => '', 'email' => '', 'address' => '',
    'location_note' => '', 'latitude' => '', 'longitude' => '',
    'payment' => 'cod', 'wallet' => '',
];
$hasSavedLocation = false;
if (is_logged_in()) {
    $stmt = $pdo->prepare('SELECT full_name, phone, email, address, location_note, latitude, longitude FROM users WHERE id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    if ($u = $stmt->fetch()) {
        $form['name'] = $u['full_name'];
        $form['phone'] = $u['phone'];
        $form['email'] = $u['email'];
        $form['address'] = (string)$u['address'];
        $form['location_note'] = (string)$u['location_note'];
        $form['latitude'] = (string)$u['latitude'];
        $form['longitude'] = (string)$u['longitude'];
        $hasSavedLocation = $form['location_note'] !== '';
    }
}

$errors = [];
$allowedPayments = ['cod', 'jazzcash', 'easypaisa'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        $errors[] = 'Your form expired. Please try again.';
    }

    $form['name']          = clean($_POST['name'] ?? '', 100);
    $form['phone']         = clean($_POST['phone'] ?? '', 20);
    $form['email']         = clean($_POST['email'] ?? '', 150);
    $form['address']       = clean($_POST['address'] ?? '', 255);
    $form['location_note'] = clean($_POST['location_note'] ?? '', 255);
    $form['latitude']      = clean($_POST['latitude'] ?? '', 20);
    $form['longitude']     = clean($_POST['longitude'] ?? '', 20);
    $form['payment']       = $_POST['payment'] ?? '';
    $form['wallet']        = clean($_POST['wallet'] ?? '', 20);

    if ($form['name'] === '') $errors[] = 'Please enter your full name.';
    if (!valid_phone($form['phone'])) $errors[] = 'Please enter a valid phone number.';
    if (!valid_email($form['email'])) $errors[] = 'Please enter a valid email address.';
    if (strlen($form['address']) < 10) $errors[] = 'Please enter your full delivery address.';
    if (strlen($form['location_note']) < 3) $errors[] = 'Please enter your delivery location (area or nearest landmark).';
    if (!in_array($form['payment'], $allowedPayments, true)) $errors[] = 'Please choose a payment method.';
    if (in_array($form['payment'], ['jazzcash', 'easypaisa'], true) && !valid_phone($form['wallet'])) {
        $errors[] = 'Please enter the mobile number for your wallet payment.';
    }

    $lat = coord_or_null($form['latitude'], 90);
    $lng = coord_or_null($form['longitude'], 180);

    foreach ($summary['items'] as $item) {
        if (!$item['is_available']) {
            $errors[] = $item['name'] . ' is no longer available. Please remove it from your cart.';
        }
    }

    if (!$errors) {
        try {
            $pdo->beginTransaction();

            $orderNumber = 'ZK-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
            $paymentStatus = $form['payment'] === 'cod'
                ? 'Pay on delivery'
                : 'Paid (simulated) via ' . ($form['payment'] === 'jazzcash' ? 'JazzCash' : 'EasyPaisa');

            $stmt = $pdo->prepare('INSERT INTO orders (order_number, user_id, customer_name, phone, email, address, location_note, latitude, longitude, payment_method, payment_status, subtotal, delivery_charge, total, status) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)');
            $stmt->execute([
                $orderNumber,
                $_SESSION['user_id'] ?? null,
                $form['name'],
                $form['phone'],
                $form['email'],
                $form['address'],
                $form['location_note'],
                $lat,
                $lng,
                $form['payment'],
                $paymentStatus,
                $summary['subtotal'],
                $summary['delivery'],
                $summary['total'],
                'Pending',
            ]);
            $orderId = (int)$pdo->lastInsertId();

            $itemStmt = $pdo->prepare('INSERT INTO order_items (order_id, menu_item_id, item_name, unit_price, quantity, line_total) VALUES (?,?,?,?,?,?)');
            foreach ($summary['items'] as $item) {
                $itemStmt->execute([$orderId, $item['id'], $item['name'], $item['price'], $item['qty'], $item['line_total']]);
            }

            // Save the location to the customer's account for next time
            if (is_logged_in()) {
                $pdo->prepare('UPDATE users SET address = ?, location_note = ?, latitude = ?, longitude = ? WHERE id = ?')
                    ->execute([$form['address'], $form['location_note'], $lat, $lng, $_SESSION['user_id']]);
            }

            $pdo->commit();
            unset($_SESSION['cart']);
            set_flash('success', 'Thank you! Your order and delivery location have been saved. Order number: ' . $orderNumber);
            redirect('track-order.php?order=' . urlencode($orderNumber));
        } catch (Exception $ex) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $errors[] = 'We could not place your order. Please try again.';
        }
    }
}

include __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
    <div class="container">
        <span class="eyebrow">Checkout</span>
        <h1>Confirm Your Order</h1>
    </div>
</section>

<section>
    <div class="container">
        <?= show_errors($errors) ?>

        <div class="form-card" style="max-width:820px;margin-bottom:30px">
            <h3 style="margin-bottom:12px">Order Summary</h3>
            <?php foreach ($summary['items'] as $item): ?>
                <div style="display:flex;justify-content:space-between;margin-bottom:6px">
                    <span><?= (int)$item['qty'] ?> &times; <?= e($item['name']) ?></span>
                    <span><?= price($item['line_total']) ?></span>
                </div>
            <?php endforeach; ?>
            <div style="display:flex;justify-content:space-between;margin-top:12px;border-top:1px solid rgba(201,154,69,.3);padding-top:10px">
                <span>Delivery</span><span><?= $summary['delivery'] > 0 ? price($summary['delivery']) : 'Free' ?></span>
            </div>
            <div style="display:flex;justify-content:space-between;margin-top:8px;color:var(--golden);font-weight:600;font-size:1.1rem">
                <span>Total</span><span><?= price($summary['total']) ?></span>
            </div>
        </div>

        <form method="post" class="form-card" novalidate>
            <?= csrf_field() ?>

            <?php if ($hasSavedLocation): ?>
                <div class="notice">Your saved delivery location has been filled in. Change it if this order goes somewhere else.</div>
            <?php endif; ?>

            <div class="form-grid">
                <div>
                    <label for="name">Full Name</label>
                    <input id="name" name="name" value="<?= e($form['name']) ?>" required>
                </div>
                <div>
                    <label for="phone">Phone</label>
                    <input id="phone" name="phone" value="<?= e($form['phone']) ?>" required>
                </div>
                <div class="full">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" value="<?= e($form['email']) ?>" required>
                </div>

                <div class="full location-box">
                    <h3 style="font-size:1.2rem;margin-bottom:12px">Delivery Location</h3>

                    <label for="location_note">Area or Nearest Landmark <span class="muted">(required)</span></label>
                    <input id="location_note" name="location_note" value="<?= e($form['location_note']) ?>" placeholder="e.g. Near Liberty Market, Gulberg III" required>

                    <div style="margin-top:14px">
                        <label for="address">Full Delivery Address <span class="muted">(required)</span></label>
                        <textarea id="address" name="address" required><?= e($form['address']) ?></textarea>
                    </div>

                    <div style="margin-top:14px">
                        <button type="button" id="detectLocation" class="btn btn-small btn-outline">Use my current location</button>
                        <p id="locationStatus" class="field-hint"></p>
                        <input type="hidden" id="latitude" name="latitude" value="<?= e($form['latitude']) ?>">
                        <input type="hidden" id="longitude" name="longitude" value="<?= e($form['longitude']) ?>">
                    </div>
                </div>

                <div class="full">
                    <label>Payment Method</label>
                    <div class="radio-row">
                        <label><input type="radio" name="payment" value="cod" <?= $form['payment'] === 'cod' ? 'checked' : '' ?>> Cash on Delivery</label>
                        <label><input type="radio" name="payment" value="jazzcash" <?= $form['payment'] === 'jazzcash' ? 'checked' : '' ?>> JazzCash (simulated)</label>
                        <label><input type="radio" name="payment" value="easypaisa" <?= $form['payment'] === 'easypaisa' ? 'checked' : '' ?>> EasyPaisa (simulated)</label>
                    </div>
                    <p class="field-hint">Wallet payments are simulated for this project. No real money is charged.</p>
                </div>
                <div class="full">
                    <label for="wallet">Wallet Mobile Number (JazzCash / EasyPaisa only)</label>
                    <input id="wallet" name="wallet" value="<?= e($form['wallet']) ?>" placeholder="03XX-XXXXXXX">
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn">Confirm Order</button>
            </div>
        </form>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
