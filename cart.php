<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Your Cart | Zaayka Desi Kitchen';
$summary = cart_summary($pdo);

include __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
    <div class="container">
        <span class="eyebrow">Shopping Cart</span>
        <h1>Your Order</h1>
    </div>
</section>

<section>
    <div class="container">
        <?php if (!$summary['items']): ?>
            <div class="card" style="text-align:center">
                <p style="margin-bottom:18px">Your cart is empty.</p>
                <a href="<?= url('menu.php') ?>" class="btn">Browse the Menu</a>
            </div>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr><th>Item</th><th>Price</th><th>Quantity</th><th>Total</th><th></th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($summary['items'] as $item): ?>
                        <tr class="cart-row">
                            <td><?= e($item['name']) ?><?php if (!$item['is_available']): ?><br><span class="badge-out">Unavailable</span><?php endif; ?></td>
                            <td><?= price($item['price']) ?></td>
                            <td>
                                <form method="post" action="<?= url('cart_handler.php') ?>" class="inline-form">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="update">
                                    <input type="hidden" name="item_id" value="<?= (int)$item['id'] ?>">
                                    <input type="hidden" name="redirect" value="cart.php">
                                    <input type="number" name="qty" min="0" max="20" value="<?= (int)$item['qty'] ?>" class="qty-input">
                                    <button type="submit" class="btn btn-small btn-outline">Update</button>
                                </form>
                            </td>
                            <td><?= price($item['line_total']) ?></td>
                            <td>
                                <form method="post" action="<?= url('cart_handler.php') ?>">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="remove">
                                    <input type="hidden" name="item_id" value="<?= (int)$item['id'] ?>">
                                    <input type="hidden" name="redirect" value="cart.php">
                                    <button type="submit" class="btn btn-small btn-danger">Remove</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="cart-summary">
                <div><span>Subtotal</span><span><?= price($summary['subtotal']) ?></span></div>
                <div><span>Delivery</span><span><?= $summary['delivery'] > 0 ? price($summary['delivery']) : 'Free' ?></span></div>
                <?php if ($summary['delivery'] > 0): ?>
                    <p class="muted">Free delivery on orders above <?= price(FREE_DELIVERY_MIN) ?>.</p>
                <?php endif; ?>
                <div class="total"><span>Total</span><span><?= price($summary['total']) ?></span></div>
                <div class="form-actions" style="margin-top:18px">
                    <a href="<?= url('order.php') ?>" class="btn">Proceed to Checkout</a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
