<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../vendor/autoload.php'; // QR Code Library
requireLogin();

// Get logged-in user ID
$user_id = $_SESSION['user_id'];

// Fetch user details
$stmt = $pdo->prepare("SELECT * FROM users WHERE id=?");
$stmt->execute([$user_id]);
$u = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$u) {
    echo "User not found";
    exit;
}

// Escape output
function esc($str) { return htmlspecialchars($str, ENT_QUOTES, 'UTF-8'); }

// Generate QR Code path
$qrDir = "../qrcodes/";
if (!is_dir($qrDir)) mkdir($qrDir, 0777, true);

$qrPath = $qrDir . "qr_" . $u['health_id'] . ".png";

// Generate QR Code if not exists
if (!file_exists($qrPath)) {
    $qr = new Endroid\QrCode\QrCode($u['health_id']); 
    $qr->setSize(250);
    $writer = new Endroid\QrCode\Writer\PngWriter();
    $result = $writer->write($qr);
    $result->saveToFile($qrPath);
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Health Card</title>
<style>
body {
    font-family: Arial, sans-serif;
    background: #e9e9e9;
    padding: 30px;
}
.card {
    width: 400px;
    margin: auto;
    padding: 22px;
    background: white;
    border-radius: 12px;
    box-shadow: 0 0 12px rgba(0,0,0,0.2);
}
.card h2 {
    text-align: center;
    margin-bottom: 12px;
    color: #2c3e50;
}
.photo-box {
    text-align: center;
    margin-bottom: 15px;
}
.photo-box img {
    width:130px;
    height:130px;
    border-radius:50%;
    object-fit: cover;
    border: 3px solid #3498db;
}
.info {
    font-size: 16px;
    margin-top: 10px;
}
.info p { margin: 6px 0; }
.qr-box {
    text-align: center;
    margin-top: 18px;
}
.print-btn {
    width: 100%;
    margin-top: 20px;
    padding: 12px;
    background: #0066ff;
    color: white;
    font-size: 17px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
}
</style>
</head>

<body>

<div class="card">
    <h2>Virtual Health ID Card</h2>

    <div class="photo-box">
        <?php if (!empty($u['photo'])): ?>
            <img src="../uploads/<?= esc($u['photo']) ?>" alt="Photo">
        <?php else: ?>
            <p>No Photo Available</p>
        <?php endif; ?>
    </div>

    <div class="info">
        <p><b>Name:</b> <?= esc($u['name']) ?></p>
        <p><b>Health ID:</b> <?= esc($u['health_id']) ?></p>
        <p><b>Email:</b> <?= esc($u['email']) ?></p>
        <p><b>Gender:</b> <?= esc($u['gender']) ?></p>
        <p><b>DOB:</b> <?= esc($u['dob']) ?></p>
        <p><b>Age:</b> <?= esc($u['age']) ?></p>
        <p><b>Blood Group:</b> <?= esc($u['blood_group']) ?></p>
        <p><b>Mobile:</b> <?= esc($u['mobile']) ?></p>
        <p><b>City:</b> <?= esc($u['current_city']) ?></p>
        <p><b>State:</b> <?= esc($u['state']) ?></p>
        <p><b>Country:</b> <?= esc($u['country']) ?></p>
    </div>

    <div class="qr-box">
        <img src="<?= esc($qrPath) ?>" width="150">
    </div>

    <button class="print-btn" onclick="window.print()">Print / Save as PDF</button>
    <a href="user_dashboard.php">⬅ Back to Dashboard</a>

</div>

</body>
</html>
