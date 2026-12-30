<?php 
/*
    Group Name: NextGenDevelopers
    Project Chosen: Online Marketplace
    Date: 12/11/2025
    Filename: login.php
    Purpose: This page lets buyer or seller log in with username/email and password.
*/

require 'config.php';

$errors   = [];
$role     = '';
$username = '';

// checking if form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $role     = $_POST['role'] ?? '';
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    // simple checks for empty fields
    if (!in_array($role, ['buyer', 'seller'], true)) {
        $errors['role'] = 'Please select Buyer or Seller.';
    }
    if ($username === '') {
        $errors['username'] = 'Username or email is required.';
    }
    if ($password === '') {
        $errors['password'] = 'Password is required.';
    }

    // if everything filled, try to find this user
    if (!$errors) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ? LIMIT 1");
        $stmt->execute([$username, $username]);
        $user = $stmt->fetch();

        // checking password and matching role
        if (!$user || !password_verify($password, $user['password_hash'])) {
            $errors['password'] = 'Invalid username or password.';
        } elseif ($user['role'] !== $role) {
            $errors['role'] = 'Selected role does not match this account.';
        } else {
            // login ok, store user info in session
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['username']  = $user['username'];
            $_SESSION['user_role'] = $user['role'];

            // simple log entry showing user logged in
            $log = $pdo->prepare(
                "INSERT INTO activity_log (user_id, action, details)
                 VALUES (?, 'login', 'User logged in')"
            );
            $log->execute([$user['id']]);

            header('Location: index.php');
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Jutta - Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/jutta.css">
</head>
<body>

<a href="#main" class="skip-link">Skip to main content</a>

<header>
    <div class="logo">Jutta</div>

    <!-- small search bar just for consistent layout -->
    <div class="search-bar">
        <input type="text" class="search-input" placeholder="Search shoes...">
    </div>

    <nav aria-label="Main navigation">
        <ul>
            <li><a class="nav-btn-link" href="index.php">Home</a></li>
            <li><a class="nav-btn-link active" href="login.php">Login</a></li>
            <li><a class="nav-btn-link" href="cart.php">Cart</a></li>
        </ul>
    </nav>
</header>

<div class="page-wrapper">
    <main id="main">

        <section class="auth-card">
            <h1 class="auth-title">Jutta</h1>
            <h2 class="auth-sub">Login</h2>

            <!-- message when user comes after registration -->
            <?php if (isset($_GET['registered']) && $_GET['registered'] == '1'): ?>
                <div style="color:#2e7d32;font-size:0.9rem;margin-bottom:0.75rem;">
                    Account created successfully. Please log in.
                </div>
            <?php endif; ?>

            <!-- message when session timed out -->
            <?php if (isset($_GET['timeout']) && $_GET['timeout'] == '1'): ?>
                <div class="error-message" style="margin-bottom:0.75rem;">
                    You were logged out after 5 minutes of inactivity. Please log in again.
                </div>
            <?php endif; ?>

            <!-- show general error -->
            <?php if ($errors): ?>
                <div class="error-message" style="margin-bottom:0.75rem;">
                    Please fix the errors below.
                </div>
            <?php endif; ?>

            <!-- login form -->
            <form id="login-form" class="auth-form" method="post" action="login.php" novalidate>

                <!-- role picker -->
                <select id="log-role" name="role" required>
                    <option value="">Role *</option>
                    <option value="buyer"  <?= $role === 'buyer'  ? 'selected' : '' ?>>Buyer</option>
                    <option value="seller" <?= $role === 'seller' ? 'selected' : '' ?>>Seller</option>
                </select>
                <div id="logRoleErr" class="error-message">
                    <?= $errors['role'] ?? '' ?>
                </div>

                <!-- username or email -->
                <input type="text"
                       id="log-user"
                       name="username"
                       placeholder="Username or Email *"
                       required
                       minlength="3"
                       value="<?= htmlspecialchars($username) ?>">
                <div id="logUserErr" class="error-message">
                    <?= $errors['username'] ?? '' ?>
                </div>

                <!-- password input -->
                <input type="password"
                       id="log-pass"
                       name="password"
                       placeholder="Password *"
                       required
                       minlength="6">
                <div id="logPassErr" class="error-message">
                    <?= $errors['password'] ?? '' ?>
                </div>

                <!-- login button -->
                <button type="submit" class="btn-primary auth-btn">Login</button>

                <!-- forgot password placeholder -->
                <button type="button" class="auth-forgot-btn"
                        onclick="alert('Password reset feature coming soon!')">
                    Forgot Password?
                </button>

                <!-- go to register -->
                <button type="button" class="auth-secondary-btn" onclick="location.href='register.php'">
                    Not registered? Create Account
                </button>

            </form>

        </section>

    </main>
</div>

<footer>
    <div class="footer-inner">
        <div>© 2025 Jutta. All rights reserved.</div>
        <div class="footer-links">
            <a href="#">Terms</a>
            <a href="#">Privacy</a>
        </div>
    </div>
</footer>

<script src="js/common.js"></script>
</body>
</html>
