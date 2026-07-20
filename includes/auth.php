<?php
require_once __DIR__ . '/config.php'; // config.php already starts the session

/* ================================
   BASIC LOGIN HELPERS
================================ */
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: " . $GLOBALS['BASE_URL'] . "/login.php");
        exit;
    }
}

function requireRole($role) {
    if (!isLoggedIn() || $_SESSION['role'] !== $role) {
        echo "Access denied";
        exit;
    }
}

function currentUser($pdo = null) {
    if ($pdo === null) {
        $pdo = new PDO(
            "mysql:host={$GLOBALS['DB_HOST']};dbname={$GLOBALS['DB_NAME']}",
            $GLOBALS['DB_USER'],
            $GLOBALS['DB_PASS']
        );
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    if (!isLoggedIn()) return null;

    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function redirect($page) {
    header("Location: " . $GLOBALS['BASE_URL'] . "/" . $page);
    exit;
}

function isUser() {
    return isLoggedIn() && $_SESSION['role'] === 'user';
}

function isAdmin() {
    return isLoggedIn() && $_SESSION['role'] === 'admin';
}

function isDoctor() {
    return isLoggedIn() && $_SESSION['role'] === 'doctor';
}
?>
