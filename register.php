<?php
/*
    Group Name: NextGenDevelopers
    Project Chosen: Online Marketplace
    Date: 12/11/2025
    Filename: register.php
    Purpose: This page lets new users create account and saves them into DB with server validation.
*/

require 'config.php';

$errors = [];
$first = $last = $phone = $username = $email = $role = '';

// when form is submitted we handle it here
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // pull all fields from the form
    $first    = trim($_POST['first_name'] ?? '');
    $last     = trim($_POST['last_name'] ?? '');
    $phone    = trim($_POST['phone'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role     = $_POST['role'] ?? '';

    // server side validations so we do not trust only JS
    if ($first === '' || strlen($first) < 3) {
        $errors['first'] = "First name must be at least 3 characters.";
    }

    if ($last === '' || strlen($last) < 3) {
        $errors['last'] = "Last name must be at least 3 characters.";
    }

    // phone: exactly 10 digits like your JS
    if (!preg_match('/^[0-9]{10}$/', $phone)) {
        $errors['phone'] = "Phone number must be exactly 10 digits.";
    }

    if ($username === '' || strlen($username) < 3) {
        $errors['username'] = "Username must be at least 3 characters.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Enter a valid email address.";
    }

    // strong password rule same as client side: 12+ chars, 1 uppercase, 1 number, 1 symbol
    $strongPass = '/^(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{12,}$/';
    if (!preg_match($strongPass, $password)) {
        $errors['password'] = "Password must be 12+ chars, include 1 uppercase, 1 number, 1 symbol.";
    }

    if (!in_array($role, ['buyer', 'seller'], true)) {
        $errors['role'] = "Please choose a valid role.";
    }

    // now we check if username or email already in users table
    if (!$errors) {
        $check = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ? LIMIT 1");
        $check->execute([$username, $email]);
        if ($check->fetch()) {
            $errors['username'] = "Username or email already exists.";
        }
    }

    // if everything is fine we insert new user in database
    if (!$errors) {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("
            INSERT INTO users (first_name, last_name, phone, username, email, password_hash, role)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([$first, $last, $phone, $username, $email, $hash, $role]);

        // also we log that user registered in activity_log table
        $newUserId = $pdo->lastInsertId();
        $log = $pdo->prepare("INSERT INTO activity_log (user_id, action, details)
                              VALUES (?, 'register', 'New user registered')");
        $log->execute([$newUserId]);

        // then send them to login page with small success flag
        header("Location: login.php?registered=1");
        exit;
    }
}
?>
<!-- 
    Group Name: NextGenDevelopers
    Project Chosen: Online Marketplace
    Date: 11/22/2025
    Filename: register.php (was register.html)
    Purpose: Allows new users to create an account with SERVER validation + DB.
-->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Jutta - Register</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/jutta.css">
</head>
<body>

<!-- this skip link helps keyboard users jump straight to the form -->
<a href="#main" class="skip-link">Skip to main content</a>

<header>
    <div class="logo">Jutta</div>

    <!-- simple search bar here just to keep header consistent -->
    <div class="search-bar">
        <input type="text" class="search-input" placeholder="Search shoes...">
    </div>

    <!-- Navigation -->
    <nav aria-label="Main navigation">
        <ul>
            <li><a class="nav-btn-link" href="index.php">Home</a></li>
            <li><a class="nav-btn-link active" href="register.php">Register</a></li>
            <li><a class="nav-btn-link" href="cart.php">Cart</a></li>
        </ul>
    </nav>
</header>

<div class="page-wrapper">
    <main id="main">

        <section class="auth-card">
            <h1 class="auth-title">Jutta</h1>
            <h2 class="auth-sub">Create Account</h2>

            <!-- if server side found any error we show general message on top -->
            <?php if ($errors): ?>
                <div class="error-message" style="margin-bottom: 0.8rem;">
                    Please fix the errors below.
                </div>
            <?php endif; ?>

            <!-- Registration form -->
            <form id="reg-form" class="auth-form" method="post" action="register.php" novalidate>

                <!-- First Name -->
                <input type="text" id="reg-first" name="first_name"
                       placeholder="First Name *" required minlength="3"
                       value="<?= htmlspecialchars($first) ?>">
                <div id="regFirstErr" class="error-message">
                    <?= $errors['first'] ?? '' ?>
                </div>

                <!-- Last Name -->
                <input type="text" id="reg-last" name="last_name"
                       placeholder="Last Name *" required minlength="3"
                       value="<?= htmlspecialchars($last) ?>">
                <div id="regLastErr" class="error-message">
                    <?= $errors['last'] ?? '' ?>
                </div>

                <!-- Phone -->
                <input type="text" id="reg-phone" name="phone"
                       placeholder="Phone Number *" required minlength="10"
                       value="<?= htmlspecialchars($phone) ?>">
                <div id="regPhoneErr" class="error-message">
                    <?= $errors['phone'] ?? '' ?>
                </div>

                <!-- Username -->
                <input type="text" id="reg-user" name="username"
                       placeholder="Username *" required minlength="3"
                       value="<?= htmlspecialchars($username) ?>">
                <div id="regUserErr" class="error-message">
                    <?= $errors['username'] ?? '' ?>
                </div>

                <!-- Email -->
                <input type="email" id="reg-email" name="email"
                       placeholder="Email *" required
                       value="<?= htmlspecialchars($email) ?>">
                <div id="regEmailErr" class="error-message">
                    <?= $errors['email'] ?? '' ?>
                </div>

                <!-- Password -->
                <input type="password" id="reg-pass" name="password"
                       placeholder="Password *" required minlength="12">
                <div class="password-rule">
                    At least 12 characters, 1 uppercase letter, 1 number &amp; 1 symbol.
                </div>
                <div id="regPassErr" class="error-message">
                    <?= $errors['password'] ?? '' ?>
                </div>

                <!-- Role selection -->
                <select id="reg-role" name="role" required>
                    <option value="">Role *</option>
                    <option value="buyer" <?= $role==='buyer' ? 'selected' : '' ?>>Buyer</option>
                    <option value="seller" <?= $role==='seller' ? 'selected' : '' ?>>Seller</option>
                </select>
                <div id="regRoleErr" class="error-message">
                    <?= $errors['role'] ?? '' ?>
                </div>

                <!-- Submit button -->
                <button type="submit" class="btn-primary auth-btn">Create Account</button>

                <!-- Link to Login -->
                <button type="button" class="auth-secondary-btn" onclick="location.href='login.php'">
                    Already registered? Login
                </button>

            </form>

        </section>

    </main>
</div>

<footer>
    <div class="footer-inner">
        <div>© 2025 Jutta. All rights reserved. Class project prototype.</div>
        <div class="footer-links">
            <a href="terms.php">Terms</a>
            <a href="privacy.php">Privacy</a>
            <a href="contact.php">Contact</a>
        </div>
    </div>
</footer>

<!-- we only load common.js here for shared helpers -->
<script src="js/common.js"></script>
</body>
</html>
