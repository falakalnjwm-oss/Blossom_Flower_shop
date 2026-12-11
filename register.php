<?php
require_once __DIR__ . "/config/database.php";

$errors = [];
$success = "";

$fullName = "";
$email = "";
$phone = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $fullName = trim($_POST["fullname"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $password = $_POST["password"] ?? "";

    // Server-side validation

    if ($fullName === "") {
        $errors["fullname"] = "Please enter your full name.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Please enter a valid email.";
    }

    if (!preg_match("/^05[0-9]{8}$/", $phone)) {
        $errors["phone"] = "Enter a valid 10-digit Saudi mobile number.";
    }

    if (strlen($password) < 8) {
        $errors["password"] = "Password must be at least 8 characters.";
    }

    // Insert account into database

    if (empty($errors)) {

        try {

            $hashedPassword = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $sql = "INSERT INTO users
                    (full_name, email, phone, password_hash)
                    VALUES
                    (:full_name, :email, :phone, :password_hash)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ":full_name" => $fullName,
                ":email" => $email,
                ":phone" => $phone,
                ":password_hash" => $hashedPassword
            ]);

            $success = "Account created successfully!";

            $fullName = "";
            $email = "";
            $phone = "";

        } catch (PDOException $e) {

            if ($e->getCode() == "23000") {
                $errors["email"] = "This email is already registered.";
            } else {
                error_log($e->getMessage());
                $errors["general"] = "Something went wrong. Please try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Blossom - Create Account</title>
    <link rel="stylesheet" href="style.css">
</head>

<body id="register-page">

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

<section id="create-account" class="section">

    <h2 class="section-title">Create Account</h2>

    <form id="register-form" class="form-box"
          action="register.php" method="POST">

        <label class="form-label" for="fullname">Full Name:</label><br>

        <input class="input-field" type="text"
               id="fullname" name="fullname"
               value="<?= htmlspecialchars($fullName) ?>"
               required>

        <br>
        <span class="error">
            <?= htmlspecialchars($errors["fullname"] ?? "") ?>
        </span>
        <br><br>

        <label class="form-label" for="email">Email:</label><br>

        <input class="input-field" type="email"
               id="email" name="email"
               value="<?= htmlspecialchars($email) ?>"
               required>

        <br>
        <span class="error">
            <?= htmlspecialchars($errors["email"] ?? "") ?>
        </span>
        <br><br>

        <label class="form-label" for="phone">Phone Number:</label><br>

        <input class="input-field" type="tel"
               id="phone" name="phone"
               value="<?= htmlspecialchars($phone) ?>"
               required>

        <br>
        <span class="error">
            <?= htmlspecialchars($errors["phone"] ?? "") ?>
        </span>
        <br><br>

        <label class="form-label" for="password">Password:</label><br>

        <input class="input-field" type="password"
               id="password" name="password"
               minlength="8" required>

        <br>
        <span class="error">
            <?= htmlspecialchars($errors["password"] ?? "") ?>
        </span>
        <br>

        <input type="checkbox" id="show-register-password">
        <label for="show-register-password">Show Password</label>

        <br><br>

        <input class="button" type="submit"
               value="Create Account">

        <p id="register-message">
            <?= htmlspecialchars($success) ?>
        </p>

        <p class="error">
            <?= htmlspecialchars($errors["general"] ?? "") ?>
        </p>

        <p>Already have an account?
            <a href="account.php">Login</a>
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

    var password = document.getElementById("password");

    var showPassword = document.getElementById(
        "show-register-password"
    );

    showPassword.addEventListener("change", function () {

        password.type = showPassword.checked ? "text" : "password";

    });

</script>

</body>
</html>