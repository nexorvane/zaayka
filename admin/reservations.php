<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$pageTitle = 'Reservations | Zaayka Admin';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        set_flash('error', 'Invalid request. Please try again.');
        redirect('admin/reservations.php');
    }
    $status = $_POST['status'] ?? '';
    if (in_array($status, ['Approved', 'Rejected', 'Pending'], true)) {
        $pdo->prepare('UPDATE reservations SET status = ? WHERE id = ?')
            ->execute([$status, (int)($_POST['reservation_id'] ?? 0)]);
        set_flash('success', 'Reservation marked as ' . $status . '.');
    }
    redirect('admin/reservations.php');
}

$rows = $pdo->query('SELECT * FROM reservations ORDER BY reservation_date DESC, reservation_time DESC LIMIT 200')->fetchAll();

include __DIR__ . '/../includes/admin_header.php';
?>
<h1>Reservations</h1>
<div class="table-wrap">
    <table>
        <thead><tr><th>Guest</th><th>Date & Time</th><th>Guests</th><th>Requests</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
        <?php if (!$rows): ?>
            <tr><td colspan="6" class="empty">No reservations yet.</td></tr>
        <?php endif; ?>
        <?php foreach ($rows as $r): ?>
            <tr>
                <td><?= e($r['name']) ?><br><span class="muted"><?= e($r['phone']) ?></span><br><span class="muted"><?= e($r['email']) ?></span></td>
                <td><?= e($r['reservation_date']) ?><br><?= e(substr($r['reservation_time'], 0, 5)) ?></td>
                <td><?= (int)$r['guests'] ?></td>
                <td><?= e($r['special_requests']) ?></td>
                <td><?= e($r['status']) ?></td>
                <td>
                    <form method="post" class="inline-form">
                        <?= csrf_field() ?>
                        <input type="hidden" name="reservation_id" value="<?= (int)$r['id'] ?>">
                        <button name="status" value="Approved" class="btn btn-small">Approve</button>
                        <button name="status" value="Rejected" class="btn btn-small btn-danger">Reject</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
