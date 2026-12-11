<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Reserve a Table | Zaayka Desi Kitchen';

$errors = [];
$old = ['name' => '', 'email' => '', 'phone' => '', 'guests' => '2', 'reservation_date' => '', 'reservation_time' => '', 'special_requests' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) $errors[] = 'Your form expired. Please try again.';

    foreach ($old as $key => $value) {
        $old[$key] = clean($_POST[$key] ?? '', 500);
    }

    if ($old['name'] === '') $errors[] = 'Please enter your name.';
    if (!valid_email($old['email'])) $errors[] = 'Please enter a valid email address.';
    if (!valid_phone($old['phone'])) $errors[] = 'Please enter a valid phone number.';

    $guests = (int)$old['guests'];
    if ($guests < 1 || $guests > 50) $errors[] = 'Number of guests must be between 1 and 50.';

    $date = DateTime::createFromFormat('Y-m-d', $old['reservation_date']);
    if (!$date || $date->format('Y-m-d') !== $old['reservation_date']) {
        $errors[] = 'Please choose a valid date.';
    } elseif ($old['reservation_date'] < date('Y-m-d')) {
        $errors[] = 'The reservation date cannot be in the past.';
    }

    if (!preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $old['reservation_time'])) {
        $errors[] = 'Please choose a valid time.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare('INSERT INTO reservations (name, email, phone, guests, reservation_date, reservation_time, special_requests) VALUES (?,?,?,?,?,?,?)');
        $stmt->execute([$old['name'], $old['email'], $old['phone'], $guests, $old['reservation_date'], $old['reservation_time'], $old['special_requests']]);
        set_flash('success', 'Thank you, ' . $old['name'] . '! Your table request for ' . $guests . ' guest(s) on ' . $old['reservation_date'] . ' at ' . $old['reservation_time'] . ' has been received. We will confirm it shortly.');
        redirect('reservation.php');
    }
}

include __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
    <div class="container">
        <span class="eyebrow">Book a Table</span>
        <h1>Reserve Your Table</h1>
    </div>
</section>

<section>
    <div class="container">
        <?= show_errors($errors) ?>
        <form method="post" class="form-card" novalidate>
            <?= csrf_field() ?>
            <div class="form-grid">
                <div><label for="name">Name</label><input id="name" name="name" value="<?= e($old['name']) ?>" required></div>
                <div><label for="email">Email</label><input id="email" type="email" name="email" value="<?= e($old['email']) ?>" required></div>
                <div><label for="phone">Phone</label><input id="phone" name="phone" value="<?= e($old['phone']) ?>" required></div>
                <div><label for="guests">Number of Guests</label><input id="guests" type="number" min="1" max="50" name="guests" value="<?= e($old['guests']) ?>" required></div>
                <div><label for="reservation_date">Date</label><input id="reservation_date" type="date" name="reservation_date" min="<?= date('Y-m-d') ?>" value="<?= e($old['reservation_date']) ?>" required></div>
                <div><label for="reservation_time">Time</label><input id="reservation_time" type="time" name="reservation_time" value="<?= e($old['reservation_time']) ?>" required></div>
                <div class="full"><label for="special_requests">Special Requests</label><textarea id="special_requests" name="special_requests" placeholder="E.g. birthday celebration, window seat, high chair"><?= e($old['special_requests']) ?></textarea></div>
            </div>
            <div class="form-actions"><button type="submit" class="btn">Request Reservation</button></div>
        </form>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
