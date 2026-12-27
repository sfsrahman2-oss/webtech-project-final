<?php
require_once "config.php";
$pageTitle = "Sign Up";
require "includes/header.php";
?>
<h1>Create an Account</h1>

<form action="process_signup.php" method="post" novalidate>
  <fieldset>
    <legend>Personal Information</legend>
    <p>
      <label for="fullName">Full Name:</label>
      <input type="text" id="fullName" name="fullName" required placeholder="Enter your full name">
    </p>
    <p>
      <label for="email">Email:</label>
      <input type="email" id="email" name="email" required placeholder="you@example.com">
    </p>
    <p>
      <label for="phone">Phone:</label>
      <input type="tel" id="phone" name="phone" required placeholder="11-digit mobile number">
    </p>
  </fieldset>

  <fieldset>
    <legend>Security</legend>
    <p>
      <label for="password">Password:</label>
      <input type="password" id="password" name="password" required placeholder="Min 6 characters">
    </p>
    <p>
      <label for="confirmPassword">Confirm Password:</label>
      <input type="password" id="confirmPassword" name="confirmPassword" required placeholder="Re-enter password">
    </p>
  </fieldset>

  <p>
    <button type="submit">Sign Up</button>
    <button type="reset">Clear</button>
  </p>
</form>

<p>Already have an account? <a href="login.php">Login here</a></p>
<?php require "includes/footer.php"; ?>