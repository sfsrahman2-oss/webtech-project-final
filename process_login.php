<?php
require_once "config.php";

$errors = [];

if (!isset($_SESSION['login_attempts'])) $_SESSION['login_attempts'] = 0;
if (!isset($_SESSION['lock_until']))     $_SESSION['lock_until'] = 0;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (time() < $_SESSION['lock_until']) {
        $wait = $_SESSION['lock_until'] - time();
        $errors[] = "Too many wrong attempts. Try again after $wait seconds.";
    } else {
        $email    = trim($_POST["email"] ?? "");
        $password = $_POST["password"] ?? "";
        $role     = $_POST["role"] ?? "user";

        if (empty($email)) {
            $errors[] = "Email must be filled out.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Please enter a valid email address.";
        }
        if (empty($password)) {
            $errors[] = "Password must be filled out.";
        } elseif (strlen($password) < 6) {
            $errors[] = "Password must be at least 6 characters.";
        }

        if (count($errors) == 0) {
            if ($role === "admin") {
                $stmt = $adminConn->prepare("SELECT * FROM admins WHERE email = ?");
                $stmt->bind_param("s", $email);
                $stmt->execute();
                $admin = $stmt->get_result()->fetch_assoc();
                $stmt->close();

                if ($admin && password_verify($password, $admin["password"])) {
                    session_regenerate_id(true);
                    $_SESSION['admin_id']    = $admin['id'];
                    $_SESSION['admin_name']  = $admin['full_name'];
                    $_SESSION['admin_email'] = $admin['email'];
                    $_SESSION['role']        = 'admin';
                    $_SESSION['login_attempts'] = 0;
                    $_SESSION['lock_until'] = 0;

                    if (!empty($_POST['remember'])) {
                        setcookie("remember_email", $email, [
                            "expires"  => time() + (86400 * 30),
                            "path"     => "/",
                            "secure"   => COOKIE_SECURE,
                            "httponly" => true,
                            "samesite" => "Lax"
                        ]);
                    }
                    header("Location: admin.php");
                    exit();
                }
            } else {
                $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? AND role = 'user'");
                $stmt->bind_param("s", $email);
                $stmt->execute();
                $user = $stmt->get_result()->fetch_assoc();
                $stmt->close();

                if ($user && password_verify($password, $user["password"])) {
                    session_regenerate_id(true);
                    $_SESSION['user_id']   = $user['id'];
                    $_SESSION['user_name'] = $user['full_name'];
                    $_SESSION['email']     = $user['email'];
                    $_SESSION['role']      = 'user';
                    $_SESSION['login_attempts'] = 0;
                    $_SESSION['lock_until'] = 0;

                    if (!empty($_POST['remember'])) {
                        setcookie("remember_email", $email, [
                            "expires"  => time() + (86400 * 30),
                            "path"     => "/",
                            "secure"   => COOKIE_SECURE,
                            "httponly" => true,
                            "samesite" => "Lax"
                        ]);
                    }
                    header("Location: index.php");
                    exit();
                }
            }

            $_SESSION['login_attempts']++;
            if ($_SESSION['login_attempts'] >= 3) {
                $_SESSION['lock_until'] = time() + 60;
                $_SESSION['login_attempts'] = 0;
                $errors[] = "Too many wrong attempts. Login locked for 1 minute.";
            } else {
                $errors[] = "Wrong email or password. Attempt "
                          . $_SESSION['login_attempts'] . " of 3.";
            }
        }
    }
}

$pageTitle = "Login Result";
require "includes/header.php";
?>
<h2>Login Result</h2>
<?php
if (count($errors) > 0) {
    echo "<h3>Login Failed</h3>";
    foreach ($errors as $e) echo "<p>" . htmlspecialchars($e) . "</p>";
    echo '<a href="login.php">Go Back</a>';
}
?>
<?php require "includes/footer.php"; ?>