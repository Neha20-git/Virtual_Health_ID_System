<?php
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;

require_once __DIR__ . '/../vendor/autoload.php';  // QR library autoload

// Escape helper
function esc($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

// Get logged-in user
function currentUser($pdo) {
    if (!isset($_SESSION['user_id'])) return null;

    $stmt = $pdo->prepare("SELECT * FROM users WHERE id=? LIMIT 1");
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

/*******************************
  UNIQUE HEALTH ID GENERATOR  
*******************************/
function generateHealthID($category, $mobile) {

    $cat = strtoupper(substr($category ?: "USR", 0, 3));
    $last4 = substr($mobile ?: "0000", -4);

    // 6 char secure unique code
    $unique = strtoupper(bin2hex(random_bytes(3)));

    // Example: USR-1234-A1B2C3
    return "$cat-$last4-$unique";
}

/*******************************
  UNIQUE QR CODE GENERATOR  
*******************************/
function createQRCode($text, $user_id) {

    // Unique file name
    $fileName = "qr_" . $user_id . "_" . time() . ".png";

    // Save to /qr directory
    $savePath = __DIR__ . "/../qr/" . $fileName;

    // Generate QR
    $qr = new QrCode($text);
    $qr->setSize(300);

    $writer = new PngWriter();
    $writer->write($qr)->saveToFile($savePath);

    return $fileName;
}
?>
