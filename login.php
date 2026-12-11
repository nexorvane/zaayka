<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Login | Zaayka Desi Kitchen';

if (is_logged_in()) redirect('profile.php');

$errors = [];
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        $errors[] = 'Your form expired. Please try again.';
    }
    $email = clean($_POST['email'] ?? '', 150);
    $password = $_POST['password'] ?? '';

    if (!valid_email($email) || $password === '') {
        $errors[] = 'Please enter your email and password.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare('SELECT id, full_name, password_hash FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int)$user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            set_flash('success', 'Welcome back, ' . $user['full_name'] . '!');
            redirect('profile.php');
        } else {
            $errors[] = 'Incorrect email or password.';
        }
    }
}

include __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
    <div class="container">
        <span class="eyebrow">Welcome Back</span>
        <h1>Login</h1>
    </div>
</section>

<section>
    <div class="container">
        <?= show_errors($errors) ?>
        <form method="post" class="form-card" novalidate>
            <?= csrf_field() ?>
            <div class="form-grid">
                <div class="full"><label for="email">Email</label><input id="email" type="email" name="email" value="<?= e($email) ?>" required></div>
                <div class="full"><label for="password">Password</label><input id="password" type="password" name="password" required></div>
            </div>
            <div class="form-actions"><button type="submit" class="btn">Login</button></div>
            <p class="form-links">New here? <a href="<?= url('register.php') ?>">Create an account</a></p>
        </form>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
