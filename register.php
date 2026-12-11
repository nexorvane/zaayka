<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Create Account | Zaayka Desi Kitchen';

if (is_logged_in()) redirect('profile.php');

$errors = [];
$form = ['name' => '', 'email' => '', 'phone' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) $errors[] = 'Your form expired. Please try again.';

    $form['name']  = clean($_POST['name'] ?? '', 100);
    $form['email'] = clean($_POST['email'] ?? '', 150);
    $form['phone'] = clean($_POST['phone'] ?? '', 20);
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm'] ?? '';

    if ($form['name'] === '') $errors[] = 'Please enter your full name.';
    if (!valid_email($form['email'])) $errors[] = 'Please enter a valid email address.';
    if (!valid_phone($form['phone'])) $errors[] = 'Please enter a valid phone number.';
    if (strlen($password) < 8) $errors[] = 'Password must be at least 8 characters.';
    if ($password !== $confirm) $errors[] = 'Passwords do not match.';

    if (!$errors) {
        $check = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $check->execute([$form['email']]);
        if ($check->fetch()) {
            $errors[] = 'An account with this email already exists. Please log in.';
        }
    }

    if (!$errors) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('INSERT INTO users (full_name, email, phone, password_hash) VALUES (?,?,?,?)');
        $stmt->execute([$form['name'], $form['email'], $form['phone'], $hash]);

        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$pdo->lastInsertId();
        $_SESSION['user_name'] = $form['name'];
        set_flash('success', 'Welcome to Zaayka, ' . $form['name'] . '!');
        redirect('profile.php');
    }
}

include __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
    <div class="container">
        <span class="eyebrow">Join Us</span>
        <h1>Create Your Account</h1>
    </div>
</section>

<section>
    <div class="container">
        <?= show_errors($errors) ?>
        <form method="post" class="form-card" novalidate>
            <?= csrf_field() ?>
            <div class="form-grid">
                <div class="full"><label for="name">Full Name</label><input id="name" name="name" value="<?= e($form['name']) ?>" required></div>
                <div class="full"><label for="email">Email</label><input id="email" type="email" name="email" value="<?= e($form['email']) ?>" required></div>
                <div class="full"><label for="phone">Phone</label><input id="phone" name="phone" value="<?= e($form['phone']) ?>" required></div>
                <div><label for="password">Password</label><input id="password" type="password" name="password" required></div>
                <div><label for="confirm">Confirm Password</label><input id="confirm" type="password" name="confirm" required></div>
            </div>
            <div class="form-actions"><button type="submit" class="btn">Create Account</button></div>
            <p class="form-links">Already have an account? <a href="<?= url('login.php') ?>">Login here</a></p>
        </form>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
