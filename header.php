<?php
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>EventHub | <?php echo htmlspecialchars($pageTitle ?? 'Home'); ?></title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <header>
    <h1>EventHub</h1>
    <p>
      <a href="index.php">Home</a> |
      <a href="events.php">Events</a> |
      <a href="event-details.php">Details</a> |
      <a href="register.php">Register</a> |
      <a href="my_registrations.php">My Tickets</a> |
      <?php if (isset($_SESSION['admin_id'])): ?>
        <a href="admin.php">Admin</a> |
      <?php endif; ?>
      <?php if (isset($_SESSION['user_id']) || isset($_SESSION['admin_id'])): ?>
        <a href="logout.php">Logout</a>
      <?php else: ?>
        <a href="login.php">Login</a>
      <?php endif; ?>
    </p>
  </header>
  <main>