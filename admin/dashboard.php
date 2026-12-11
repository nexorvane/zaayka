<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$pageTitle = 'Dashboard | Zaayka Admin';

$totalOrders  = (int)$pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn();
$totalCustomers = (int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
$pendingRes   = (int)$pdo->query("SELECT COUNT(*) FROM reservations WHERE status = 'Pending'")->fetchColumn();
$totalRes     = (int)$pdo->query('SELECT COUNT(*) FROM reservations')->fetchColumn();
$revenue      = (float)$pdo->query("SELECT COALESCE(SUM(total),0) FROM orders WHERE status <> 'Cancelled'")->fetchColumn();
$cateringCount = (int)$pdo->query('SELECT COUNT(*) FROM catering_inquiries')->fetchColumn();
$messageCount  = (int)$pdo->query('SELECT COUNT(*) FROM contact_messages')->fetchColumn();

$recent = $pdo->query('SELECT order_number, customer_name, total, status, created_at FROM orders ORDER BY created_at DESC LIMIT 8')->fetchAll();

include __DIR__ . '/../includes/admin_header.php';
?>
<h1>Dashboard</h1>
<p class="muted" style="margin-bottom:24px">Welcome, <?= e($_SESSION['admin_name']) ?>.</p>

<div class="stat-cards">
    <div class="stat-card"><span>Total Orders</span><strong><?= $totalOrders ?></strong></div>
    <div class="stat-card"><span>Customers</span><strong><?= $totalCustomers ?></strong></div>
    <div class="stat-card"><span>Pending Reservations</span><strong><?= $pendingRes ?> / <?= $totalRes ?></strong></div>
    <div class="stat-card"><span>Revenue (excl. cancelled)</span><strong><?= price($revenue) ?></strong></div>
    <div class="stat-card"><span>Catering Enquiries</span><strong><?= $cateringCount ?></strong></div>
    <div class="stat-card"><span>Contact Messages</span><strong><?= $messageCount ?></strong></div>
</div>

<div class="admin-section">
    <h2>Recent Orders</h2>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Order No.</th><th>Customer</th><th>Total</th><th>Status</th><th>Date</th></tr></thead>
            <tbody>
            <?php if (!$recent): ?>
                <tr><td colspan="5" class="empty">No orders yet.</td></tr>
            <?php endif; ?>
            <?php foreach ($recent as $r): ?>
                <tr>
                    <td><?= e($r['order_number']) ?></td>
                    <td><?= e($r['customer_name']) ?></td>
                    <td><?= price($r['total']) ?></td>
                    <td><?= e($r['status']) ?></td>
                    <td><?= e(date('d M Y, h:i A', strtotime($r['created_at']))) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
