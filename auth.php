<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function requireAdmin() {
    if (!isset($_SESSION['admin_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
        header("Location: login.php");
        exit();
    }
}

function requireLogin() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }
}

function isLoggedIn() {
    return isset($_SESSION['user_id']) || isset($_SESSION['admin_id']);
}

function isAdmin() {
    return isset($_SESSION['admin_id']) && ($_SESSION['role'] ?? '') === 'admin';
}

function logAdminAction($adminConn, $action, $target, $details = "") {
    $adminId    = $_SESSION['admin_id'] ?? 0;
    $adminEmail = $_SESSION['admin_email'] ?? '';
    $stmt = $adminConn->prepare(
        "INSERT INTO admin_log (admin_id, admin_email, action, target, details)
         VALUES (?, ?, ?, ?, ?)"
    );
    $stmt->bind_param("issss", $adminId, $adminEmail, $action, $target, $details);
    $stmt->execute();
    $stmt->close();
}
?>