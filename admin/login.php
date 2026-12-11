<?php
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = 'Admin Login | Zaayka';

if (is_admin()) redirect('admin/dashboard.php');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        $error = 'Your form expired. Please try again.';
    } else {
        $username = clean($_POST['username'] ?? '', 50);
        $password = $_POST['password'] ?? '';

        $stmt = $pdo->prepare('SELECT id, username, password_hash, full_name, role FROM admins WHERE username = ?');
        $stmt->execute([$username]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id']   = (int)$admin['id'];
            $_SESSION['admin_name'] = $admin['full_name'];
            $_SESSION['admin_role'] = $admin['role'];
            redirect('admin/dashboard.php');
        }
        $error = 'Incorrect username or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= url('assets/css/style.css') ?>">
</head>
<body class="admin-body">
<div class="admin-login">
    <div class="form-card">
        <div style="text-align:center;margin-bottom:24px">
            <span class="logo-main">ZAAYKA</span>
            <span class="logo-sub" style="display:block">ADMIN LOGIN</span>
        </div>
        <?= show_errors($error ? [$error] : []) ?>
        <form method="post" novalidate>
            <?= csrf_field() ?>
            <label for="username">Username</label>
            <input id="username" name="username" required autofocus>
            <label for="password" style="margin-top:16px">Password</label>
            <input id="password" type="password" name="password" required>
            <div class="form-actions"><button type="submit" class="btn" style="width:100%">Login</button></div>
        </form>
        <p class="form-links"><a href="<?= url('index.php') ?>">&larr; Back to website</a></p>
    </div>
</div>
<script src="<?= url('assets/js/script.js') ?>"></script>
</body>
</html>
