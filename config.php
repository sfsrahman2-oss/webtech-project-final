<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Public app database
$conn = new mysqli("localhost", "root", "", "eventhub");
if ($conn->connect_error) {
    die("Connection failed (eventhub): " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");

// Admin database
$adminConn = new mysqli("localhost", "root", "", "eventhub_admin");
if ($adminConn->connect_error) {
    die("Connection failed (eventhub_admin): " . $adminConn->connect_error);
}
$adminConn->set_charset("utf8mb4");

// Secure cookie flag only on HTTPS (so localhost demo works)
$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
           || (($_SERVER['SERVER_PORT'] ?? '') == 443);
define('COOKIE_SECURE', $isHttps);
?>