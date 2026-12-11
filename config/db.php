<?php
// ==========================================
// Database and site settings (XAMPP)
// ==========================================
define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3307');      // MySQL port used in your XAMPP
define('DB_NAME', 'zaayka_db');
define('DB_USER', 'root');
define('DB_PASS', '');          // XAMPP root has no password by default

// Works out the project's URL path automatically, so the project
// can live in any folder under htdocs (spaces are converted to %20).
$projectDir = str_replace('\\', '/', realpath(__DIR__ . '/..'));
$docRoot    = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT']));
define('SITE_URL', str_replace(' ', '%20', substr($projectDir, strlen($docRoot))));

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    // Shows the real reason during setup. Replace with a generic message before publishing.
    die('Database connection failed: ' . htmlspecialchars($e->getMessage()));
}
