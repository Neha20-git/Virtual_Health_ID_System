<?php
// Start session safely (prevents duplicate session_start notices)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// DATABASE CONFIG
$DB_HOST = '127.0.0.1';
$DB_NAME = 'virtual_health';
$DB_USER = 'root';
$DB_PASS = '';

try {
    $pdo = new PDO(
        "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4",
        $DB_USER,
        $DB_PASS
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die('DB Connection failed: ' . $e->getMessage());
}

// Base URL
$BASE_URL = 'http://localhost/virtual_health_id';

// Ensure required directories exist
if (!file_exists(__DIR__ . '/../uploads')) {
    mkdir(__DIR__ . '/../uploads', 0755, true);
}
if (!file_exists(__DIR__ . '/../uploads/profile_photos')) {
    mkdir(__DIR__ . '/../uploads/profile_photos', 0755, true);
}
if (!file_exists(__DIR__ . '/../qrcodes')) {
    mkdir(__DIR__ . '/../qrcodes', 0755, true);
}

// Autoload dependencies (QR code library)
if (file_exists(__DIR__ . '/../vendor/autoload.php')) {
    require_once __DIR__ . '/../vendor/autoload.php';
}
?>
