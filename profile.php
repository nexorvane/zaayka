<?php
require_once __DIR__ . '/includes/functions.php';
require_login();
$pageTitle = 'My Account | Zaayka Desi Kitchen';

$stmt = $pdo->prepare('SELECT full_name, email, phone, address, created_at FROM users WHERE id = ?');
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

if (!$user) {
    unset($_SESSION['user_id'], $_SESSION['user_name']);
    set_flash('error', 'Your account could not be found. Please log in again.');
    redirect('login.php');
}

$orders = $pdo->prepare('SELECT order_number, total, status, created_at FROM orders WHERE user_id = ? ORDER BY created_at DESC');
$orders->execute([$_SESSION['user_id']]);
$orders = $orders->fetchAll();

include __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
    <div class="container">
        <span class="eyebrow">My Account</span>
        <h1>Hello, <?= e($user['full_name']) ?></h1>
    </div>
</section>

<section>
    <div class="container">
        <div class="card" style="max-width:680px;margin:0 auto 40px">
            <h3 style="margin-bottom:12px">Profile</h3>
            <p><strong>Email:</strong> <?= e($user['email']) ?></p>
            <p><strong>Phone:</strong> <?= e($user['phone']) ?></p>
            <p><strong>Member since:</strong> <?= e(date('d M Y', strtotime($user['created_at']))) ?></p>
        </div>

        <h2 style="margin-bottom:20px">My Orders</h2>
        <?php if (!$orders): ?>
            <p class="empty">You have not placed any orders yet.</p>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Order No.</th><th>Date</th><th>Total</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                    <?php foreach ($orders as $o): ?>
                        <tr>
                            <td><?= e($o['order_number']) ?></td>
                            <td><?= e(date('d M Y', strtotime($o['created_at']))) ?></td>
                            <td><?= price($o['total']) ?></td>
                            <td><?= e($o['status']) ?></td>
                            <td><a class="card-link" href="<?= url('track-order.php?order=' . urlencode($o['order_number'])) ?>">Track</a></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
