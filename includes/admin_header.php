<?php
require_once __DIR__ . '/functions.php';
$pageTitle   = $pageTitle ?? 'Admin | Zaayka';
$currentPage = basename($_SERVER['PHP_SELF']);
$flash       = get_flash();
$adminLinks = [
    'dashboard.php'    => 'Dashboard',
    'orders.php'       => 'Orders',
    'menu.php'         => 'Menu Items',
    'reservations.php' => 'Reservations',
    'inbox.php'        => 'Catering & Messages',
];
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
<div class="admin-wrap">
    <aside class="admin-side">
        <a href="<?= url('admin/dashboard.php') ?>" class="logo">
            <span class="logo-main">ZAAYKA</span>
            <span class="logo-sub">ADMIN PANEL</span>
        </a>
        <br>
        <?php foreach ($adminLinks as $file => $label): ?>
            <a href="<?= url('admin/' . $file) ?>" class="<?= $currentPage === $file ? 'active' : '' ?>"><?= e($label) ?></a>
        <?php endforeach; ?>
        <a href="<?= url('index.php') ?>" target="_blank">View Website</a>
        <a href="<?= url('admin/logout.php') ?>">Logout</a>
    </aside>
    <section class="admin-main">
        <?php if ($flash): ?>
            <div class="flash flash-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
        <?php endif; ?>
