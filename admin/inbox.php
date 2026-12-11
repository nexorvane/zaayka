<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$pageTitle = 'Catering & Messages | Zaayka Admin';

$catering = $pdo->query('SELECT * FROM catering_inquiries ORDER BY created_at DESC LIMIT 100')->fetchAll();
$messages = $pdo->query('SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT 100')->fetchAll();

include __DIR__ . '/../includes/admin_header.php';
?>
<h1>Catering Enquiries</h1>
<div class="table-wrap admin-section">
    <table>
        <thead><tr><th>Name</th><th>Contact</th><th>Event</th><th>Date</th><th>Guests</th><th>Location & Requirements</th></tr></thead>
        <tbody>
        <?php if (!$catering): ?><tr><td colspan="6" class="empty">No catering enquiries yet.</td></tr><?php endif; ?>
        <?php foreach ($catering as $c): ?>
            <tr>
                <td><?= e($c['name']) ?></td>
                <td><?= e($c['phone']) ?><br><span class="muted"><?= e($c['email']) ?></span></td>
                <td><?= e($c['event_type']) ?></td>
                <td><?= e($c['event_date']) ?></td>
                <td><?= (int)$c['guests'] ?></td>
                <td><?= e($c['event_location']) ?><br><span class="muted"><?= e($c['requirements']) ?></span></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<h1>Contact Messages</h1>
<div class="table-wrap">
    <table>
        <thead><tr><th>Date</th><th>From</th><th>Subject</th><th>Message</th></tr></thead>
        <tbody>
        <?php if (!$messages): ?><tr><td colspan="4" class="empty">No messages yet.</td></tr><?php endif; ?>
        <?php foreach ($messages as $m): ?>
            <tr>
                <td><?= e(date('d M Y', strtotime($m['created_at']))) ?></td>
                <td><?= e($m['name']) ?><br><span class="muted"><?= e($m['email']) ?></span></td>
                <td><?= e($m['subject']) ?></td>
                <td><?= nl2br(e($m['message'])) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
