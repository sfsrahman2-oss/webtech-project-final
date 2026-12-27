<?php
require_once "config.php";

$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullName = trim($_POST["fullName"] ?? "");
    $email    = trim($_POST["email"] ?? "");
    $phone    = trim($_POST["phone"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm  = $_POST["confirmPassword"] ?? "";

    if (empty($fullName)) {
        $errors[] = "Full name must be filled out.";
    } elseif (!preg_match('/^[A-Za-z ]+$/', $fullName)) {
        $errors[] = "Name can only have letters and spaces.";
    }

    if (empty($email)) {
        $errors[] = "Email must be filled out.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }

    if (empty($phone)) {
        $errors[] = "Phone number must be filled out.";
    } elseif (!preg_match('/^[0-9]{11}$/', $phone)) {
        $errors[] = "Phone number must be 11 digits.";
    }

    if (empty($password)) {
        $errors[] = "Password must be filled out.";
    } elseif (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters.";
    }

    if (empty($confirm)) {
        $errors[] = "Please confirm your password.";
    } elseif ($password !== $confirm) {
        $errors[] = "Passwords do not match.";
    }

    if (count($errors) == 0) {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $errors[] = "This email is already registered.";
        }
        $stmt->close();

        if (count($errors) == 0) {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (full_name, email, phone, password) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $fullName, $email, $phone, $hash);
            $stmt->execute();
            $stmt->close();

            header("Location: login.php");
            exit();
        }
    }
}

$pageTitle = "Sign Up Result";
require "includes/header.php";
?>
<h2>Registration Result</h2>
<?php
if (count($errors) > 0) {
    echo "<h3>Sign Up Failed</h3>";
    foreach ($errors as $e) {
        echo "<p>" . htmlspecialchars($e) . "</p>";
    }
    echo '<a href="signup.php">Go Back</a>';
}
?>
<?php require "includes/footer.php"; ?>