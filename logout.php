<?php
require_once "config.php";

setcookie("remember_email", "", [
    "expires"  => time() - 3600,
    "path"     => "/",
    "secure"   => COOKIE_SECURE,
    "httponly" => true,
    "samesite" => "Lax"
]);

session_unset();
session_destroy();
header("Location: login.php");
exit();
?>