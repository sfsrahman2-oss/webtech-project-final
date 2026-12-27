<?php
require_once "config.php";
$pageTitle = "Login";
require "includes/header.php";

$remembered = $_COOKIE["remember_email"] ?? "";
?>
<h1>Login</h1>
<p>Enter your credentials to access your account.</p>

<?php if (count($_COOKIE) == 0): ?>
  <p style="color:red;">Cookies appear to be disabled. Please enable cookies to log in.</p>
<?php endif; ?>

<form action="process_login.php" method="post" novalidate>
  <fieldset>
    <legend>Account Information</legend>

    <p>
      <label for="email">Email:</label>
      <input type="email" id="email" name="email"
             value="<?php echo htmlspecialchars($remembered); ?>"
             required placeholder="you@example.com">
    </p>

    <p>
      <label for="password">Password:</label>
      <input type="password" id="password" name="password" required placeholder="Enter your password">
    </p>

    <p>
      <label for="role">Login As:</label>
      <select id="role" name="role" required>
        <option value="user">User</option>
        <option value="admin">Admin</option>
      </select>
    </p>

    <p>
      <label>
        <input type="checkbox" name="remember" value="1">
        Remember me for 30 days
      </label>
    </p>
  </fieldset>

  <p>
    <button type="submit">Login</button>
    <button type="reset">Clear</button>
  </p>
</form>

<p>Don't have an account? <a href="signup.php">Sign up here</a></p>
<?php require "includes/footer.php"; ?>