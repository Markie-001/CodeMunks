<?php
// Database connection. Credentials live in config.local.php (not in git).

$configFile = __DIR__ . '/config.local.php';
if (!is_file($configFile)) {
    error_log('config.local.php is missing - copy config.local.example.php and fill it in.');
    http_response_code(500);
    exit('De website is tijdelijk niet beschikbaar.');
}
$cfg = require $configFile;

$dsn = "mysql:host={$cfg['host']};dbname={$cfg['db']};charset={$cfg['charset']}";

try {
    $conn = new PDO($dsn, $cfg['user'], $cfg['pass'], [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (PDOException $e) {
    // Log the real error for yourself; never show host/user details to visitors.
    error_log('DB connection failed: ' . $e->getMessage());
    http_response_code(500);
    exit('De website is tijdelijk niet beschikbaar.');
}

unset($cfg, $configFile);
