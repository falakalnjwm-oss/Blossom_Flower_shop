<?php
session_start();

require_once __DIR__ . "/config/database.php";

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["login-email"] ?? "");
    $password = $_POST["login-password"] ?? "";

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email.";

    } elseif ($password === "") {

        $error = "Please enter your password.";

    } else {

        try {

            $sql = "SELECT id, full_name, email, password_hash, role
                    FROM users
                    WHERE email = :email";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([":email" => $email]);

            $user = $stmt->fetch();

            if ($user && password_verify(
                $password,
                $user["password_hash"]
            )) {

                session_regenerate_id(true);

                $_SESSION["user_id"] = $user["id"];
                $_SESSION["user_name"] = $user["full_name"];
                $_SESSION["user_email"] = $user["email"];
                $_SESSION["user_role"] = $user["role"];

                $success = "Welcome back, " .
                    htmlspecialchars($user["full_name"], ENT_QUOTES, "UTF-8") .
                    "! Login successful.";

            } else {

                $error = "Incorrect email or password.";

            }

        } catch (PDOException $e) {

            error_log($e->getMessage());
            $error = "Something went wrong. Please try again.";

        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Blossom - Login</title>
    <link rel="stylesheet" href="style.css">
</head>

<body id="account-page">

<header class="header">
    <h1 id="logo">Blossom</h1>

    <nav class="navbar">
        <a class="nav-link" href="Index.html">Home</a>
        <a class="nav-link" href="flowers.php">Flowers</a>
        <a class="nav-link" href="account.php">Account</a>
        <a class="nav-link" href="order.php">Order</a>
        <a class="nav-link" href="about.html">About</a>
    </nav>
</header>

<section id="login-section" class="section">

    <h2 class="section-title">Login</h2>

    <form id="login-form" class="form-box"
          action="account.php" method="POST">

        <label class="form-label" for="login-email">
            Email:
        </label>
        <br>

        <input class="input-field" type="email"
               id="login-email" name="login-email" required>

        <br><br>

        <label class="form-label" for="login-password">
            Password:
        </label>
        <br>

        <input class="input-field" type="password"
               id="login-password"
               name="login-password" required>

        <br>
        <span class="error">
            <?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?>
        </span>
        <br>

        <input type="checkbox" id="show-login-password">
        <label for="show-login-password">Show Password</label>

        <br><br>

        <input class="button" type="submit" value="Login">

        <p id="login-message">
            <?= $success ?>
        </p>

        <p>Don't have an account?
            <a href="register.php">Create Account</a>
        </p>

    </form>

</section>

<footer class="footer">
    <p>Contact:
        <a class="footer-link" href="mailto:blossom@gmail.com">
            blossom@gmail.com
        </a>
    </p>

    <p>© 2026 Blossom Flower Shop</p>
</footer>

<script>

    var loginPassword = document.getElementById("login-password");
    var showLoginPassword = document.getElementById("show-login-password");

    showLoginPassword.addEventListener("change", function () {

        loginPassword.type =
            showLoginPassword.checked ? "text" : "password";

    });

</script>

</body>
</html>