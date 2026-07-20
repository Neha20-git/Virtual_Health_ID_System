<?php
session_start();
require_once "../includes/config.php";
require_once "../includes/auth.php";
requireLogin();

if ($_SESSION['role'] !== 'doctor') {
    exit("Access denied");
}

if (isset($_GET['email'])) {
    $email = trim($_GET['email']);

    $stmt = $pdo->prepare("SELECT health_id FROM users WHERE email=?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user) {
        echo $user['health_id'];
    } else {
        echo ""; // empty if not found
    }
}
