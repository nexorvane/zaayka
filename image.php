<?php
require_once __DIR__ . '/includes/functions.php';

$id = (int)($_GET['item'] ?? 0);
$stmt = $pdo->prepare('SELECT photo, photo_type FROM menu_items WHERE id = ?');
$stmt->execute([$id]);
$row = $stmt->fetch();

if (!$row || empty($row['photo'])) {
    http_response_code(404);
    exit;
}

header('Content-Type: ' . $row['photo_type']);
header('Cache-Control: public, max-age=86400');
echo $row['photo'];