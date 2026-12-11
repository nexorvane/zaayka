<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Contact Us | Zaayka Desi Kitchen';

$errors = [];
$old = ['name' => '', 'email' => '', 'phone' => '', 'subject' => '', 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) $errors[] = 'Your form expired. Please try again.';

    $old['name']    = clean($_POST['name'] ?? '', 100);
    $old['email']   = clean($_POST['email'] ?? '', 150);
    $old['phone']   = clean($_POST['phone'] ?? '', 20);
    $old['subject'] = clean($_POST['subject'] ?? '', 150);
    $old['message'] = clean($_POST['message'] ?? '', 2000);

    if ($old['name'] === '') $errors[] = 'Please enter your name.';
    if (!valid_email($old['email'])) $errors[] = 'Please enter a valid email address.';
    if (!valid_phone($old['phone'])) $errors[] = 'Please enter a valid phone number.';
    if ($old['subject'] === '') $errors[] = 'Please enter a subject.';
    if (strlen($old['message']) < 10) $errors[] = 'Your message should be at least 10 characters long.';

    if (!$errors) {
        $stmt = $pdo->prepare('INSERT INTO contact_messages (name, email, phone, subject, message) VALUES (?,?,?,?,?)');
        $stmt->execute([$old['name'], $old['email'], $old['phone'], $old['subject'], $old['message']]);
        set_flash('success', 'Thank you for contacting us! We will reply as soon as possible.');
        redirect('contact.php');
    }
}

include __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
    <div class="container">
        <span class="eyebrow">Get in Touch</span>
        <h1>Contact Us</h1>
    </div>
</section>

<section>
    <div class="container about-split">
        <div>
            <h2 style="margin-bottom:16px">Visit or Call</h2>
            <p style="margin-bottom:10px">Email: info@zaayka.example (replace with real email)</p>
            <p style="margin-bottom:10px">Phone: 0300-0000000 (sample number)</p>
            <p style="margin-bottom:10px">Hours: 12:00 PM – 11:00 PM daily</p>
            <p>Find all branch addresses on our <a href="<?= url('locations.php') ?>" style="color:var(--golden)">Locations</a> page.</p>
        </div>
        <div>
            <?= show_errors($errors) ?>
            <form method="post" class="form-card" novalidate>
                <?= csrf_field() ?>
                <div class="form-grid">
                    <div class="full"><label for="name">Name</label><input id="name" name="name" value="<?= e($old['name']) ?>" required></div>
                    <div class="full"><label for="email">Email</label><input id="email" type="email" name="email" value="<?= e($old['email']) ?>" required></div>
                    <div class="full"><label for="phone">Phone</label><input id="phone" name="phone" value="<?= e($old['phone']) ?>" required></div>
                    <div class="full"><label for="subject">Subject</label><input id="subject" name="subject" value="<?= e($old['subject']) ?>" required></div>
                    <div class="full"><label for="message">Message</label><textarea id="message" name="message" required><?= e($old['message']) ?></textarea></div>
                </div>
                <div class="form-actions"><button type="submit" class="btn">Send Message</button></div>
            </form>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
