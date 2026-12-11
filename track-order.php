<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Track Your Order | Zaayka Desi Kitchen';

$searchNo = clean($_GET['order'] ?? '', 40);
$order = null;
$items = [];
$searched = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $searchNo = clean($_POST['order_number'] ?? '', 40);
    redirect('track-order.php?order=' . urlencode($searchNo));
}

if ($searchNo !== '') {
    $searched = true;
    $stmt = $pdo->prepare('SELECT * FROM orders WHERE order_number = ?');
    $stmt->execute([$searchNo]);
    $order = $stmt->fetch();
    if ($order) {
        $itemStmt = $pdo->prepare('SELECT item_name, unit_price, quantity, line_total FROM order_items WHERE order_id = ?');
        $itemStmt->execute([$order['id']]);
        $items = $itemStmt->fetchAll();
    }
}

$steps = ['Pending', 'Confirmed', 'Preparing', 'Out for Delivery', 'Delivered'];
$currentIndex = $order ? array_search($order['status'], $steps, true) : false;

include __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
    <div class="container">
        <span class="eyebrow">Order Tracking</span>
        <h1>Track Your Order</h1>
    </div>
</section>

<section>
    <div class="container">
        <form method="post" class="form-card" style="margin-bottom:40px">
            <?= csrf_field() ?>
            <label for="order_number">Order Number</label>
            <div style="display:flex;gap:10px;flex-wrap:wrap">
                <input id="order_number" name="order_number" placeholder="e.g. ZK-261205-A1B2C3" value="<?= e($searchNo) ?>" required style="flex:1;min-width:200px">
                <button type="submit" class="btn">Check Status</button>
            </div>
        </form>

        <?php if ($searched && !$order): ?>
            <div class="error-box">No order found with that number. Please check and try again.</div>
        <?php endif; ?>

        <?php if ($order): ?>
            <div class="card">
                <h2 style="font-size:1.8rem"><?= e($order['order_number']) ?></h2>
                <p class="muted">Placed on <?= e(date('d M Y, h:i A', strtotime($order['created_at']))) ?></p>

                <?php if ($order['status'] === 'Cancelled'): ?>
                    <div class="error-box" style="margin-top:20px">This order has been cancelled. Please contact us for help.</div>
                <?php else: ?>
                    <ol class="tracker">
                        <?php foreach ($steps as $i => $step): ?>
                            <li class="<?= $currentIndex !== false && $i < $currentIndex ? 'done' : '' ?> <?= $currentIndex === $i ? 'done current' : '' ?>"><?= e($step) ?></li>
                        <?php endforeach; ?>
                    </ol>
                <?php endif; ?>

                <p><strong>Status:</strong> <?= e($order['status']) ?></p>
                <p><strong>Payment:</strong> <?= e($order['payment_status']) ?></p>
                <p><strong>Delivery to:</strong> <?= e($order['address']) ?></p>

                <div class="table-wrap" style="margin-top:20px">
                    <table>
                        <thead><tr><th>Item</th><th>Price</th><th>Qty</th><th>Total</th></tr></thead>
                        <tbody>
                        <?php foreach ($items as $it): ?>
                            <tr>
                                <td><?= e($it['item_name']) ?></td>
                                <td><?= price($it['unit_price']) ?></td>
                                <td><?= (int)$it['quantity'] ?></td>
                                <td><?= price($it['line_total']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <p style="text-align:right;margin-top:16px;color:var(--golden);font-size:1.1rem">
                    Total: <strong><?= price($order['total']) ?></strong>
                    <span class="muted">(includes delivery <?= price($order['delivery_charge']) ?>)</span>
                </p>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
