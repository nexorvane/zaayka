<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$pageTitle = 'Orders | Zaayka Admin';

$statuses = ['Pending', 'Confirmed', 'Preparing', 'Out for Delivery', 'Delivered', 'Cancelled'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        set_flash('error', 'Invalid request. Please try again.');
        redirect('admin/orders.php');
    }
    $newStatus = $_POST['status'] ?? '';
    $orderId   = (int)($_POST['order_id'] ?? 0);
    if (in_array($newStatus, $statuses, true)) {
        $stmt = $pdo->prepare('UPDATE orders SET status = ? WHERE id = ?');
        $stmt->execute([$newStatus, $orderId]);
        set_flash('success', 'Order status updated to "' . $newStatus . '".');
    }
    redirect('admin/orders.php' . (isset($_GET['status']) ? '?status=' . urlencode($_GET['status']) : ''));
}

$filter = $_GET['status'] ?? '';
$sql = "SELECT o.*, (SELECT GROUP_CONCAT(CONCAT(quantity, 'x ', item_name) SEPARATOR ', ')
                     FROM order_items WHERE order_id = o.id) AS items
        FROM orders o";
$params = [];
if (in_array($filter, $statuses, true)) {
    $sql .= ' WHERE o.status = ?';
    $params[] = $filter;
}
$sql .= ' ORDER BY o.created_at DESC LIMIT 200';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$orders = $stmt->fetchAll();

include __DIR__ . '/../includes/admin_header.php';
?>
<h1>Customer Orders</h1>

<form method="get" class="inline-form" style="margin-bottom:20px">
    <label for="status" style="margin:0">Filter by status:</label>
    <select id="status" name="status" onchange="this.form.submit()">
        <option value="">All</option>
        <?php foreach ($statuses as $s): ?>
            <option value="<?= e($s) ?>" <?= $filter === $s ? 'selected' : '' ?>><?= e($s) ?></option>
        <?php endforeach; ?>
    </select>
</form>

<div class="table-wrap">
    <table>
        <thead>
            <tr><th>Order No.</th><th>Customer</th><th>Items</th><th>Total</th><th>Payment</th><th>Status</th><th>Update</th></tr>
        </thead>
        <tbody>
        <?php if (!$orders): ?>
            <tr><td colspan="7" class="empty">No orders found.</td></tr>
        <?php endif; ?>
        <?php foreach ($orders as $o): ?>
            <tr>
                <td>
                    <?= e($o['order_number']) ?><br>
                    <span class="muted"><?= e(date('d M Y, h:i A', strtotime($o['created_at']))) ?></span>
                </td>
                <td><?= e($o['customer_name']) ?><br><span class="muted"><?= e($o['phone']) ?></span><br><span class="muted"><?= e($o['address']) ?></span></td>
                <td><?= e($o['items']) ?></td>
                <td><?= price($o['total']) ?></td>
                <td><?= e($o['payment_status']) ?></td>
                <td><?= e($o['status']) ?></td>
                <td>
                    <form method="post" class="inline-form">
                        <?= csrf_field() ?>
                        <input type="hidden" name="order_id" value="<?= (int)$o['id'] ?>">
                        <select name="status">
                            <?php foreach ($statuses as $s): ?>
                                <option value="<?= e($s) ?>" <?= $o['status'] === $s ? 'selected' : '' ?>><?= e($s) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="btn btn-small">Save</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
