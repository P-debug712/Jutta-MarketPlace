<?php
/*
    Group Name: NextGenDevelopers
    Project Chosen: Online Marketplace
    Date: 12/11/2025
    Filename: contact.php
    Purpose: Simple contact page where user can send message .
*/

require 'config.php';

// here we ARE Checkinglogin 
$isLoggedIn = !empty($_SESSION['user_id']);
$username   = $isLoggedIn ? ($_SESSION['username'] ?? '') : '';

// Feedback messages and sticky form values
$successMessage = '';
$errorMessage   = '';
$name = $email = $topic = $message = '';

// When user submits the contact form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['contact-name'] ?? '');
    $email   = trim($_POST['contact-email'] ?? '');
    $topic   = trim($_POST['contact-topic'] ?? '');
    $message = trim($_POST['contact-message'] ?? '');

    // small server side validation
    if ($name === '' || $email === '' || $topic === '' || $message === '') {
        $errorMessage = 'Please fill out all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errorMessage = 'Please enter a valid email address.';
    } else {
        // here we just pretend message is sent, no real email logic
        $successMessage = 'Thank you! Your message has been sent .';

        // clearing form fields after "sending"
        $name = $email = $topic = $message = '';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Jutta - Contact Us</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/jutta.css">
</head>
<body>

<!-- skippig link to jump quickly to the main contact section -->
<a href="#main" class="skip-link">Skip to main content</a>

<header>
    <div class="logo">Jutta</div>

    <div class="search-bar">
        <input type="text" class="search-input" placeholder="Search shoes...">
    </div>

    <nav aria-label="Main navigation">
        <ul>
            <li>
                <a class="nav-btn-link" href="index.php">Home</a>
            </li>

            <!--My Profile + username when logged in: -->
            <li>
                <a class="nav-btn-link" href="profile.php">
                    My Profile<?php
                        if ($isLoggedIn && $username !== '') {
                            echo ' (' . htmlspecialchars($username) . ')';
                        }
                    ?>
                </a>
            </li>

            <!--Login or Logout -->
            <li>
                <a class="nav-btn-link" href="<?= $isLoggedIn ? 'logout.php' : 'login.php' ?>">
                    <?= $isLoggedIn ? 'Logout' : 'Login' ?>
                </a>
            </li>

            <!--Cart -->
            <li>
                <a class="nav-btn-link" href="cart.php">Cart</a>
            </li>
        </ul>
    </nav>
</header>

<nav class="category-nav" aria-label="Category navigation">
    <ul>
        <li><a href="men.php">Men's Shoes</a></li>
        <li><a href="women.php">Women’s Shoes</a></li>
        <li><a href="kids.php">Kid's Shoes</a></li>
        <li><a href="sell.php">Sell on Jutta</a></li>
    </ul>
</nav>

<div class="page-wrapper">
    <main id="main">
        <div class="form-page-wrapper">
            <section class="auth-card form-card-wide">
                <div class="form-card-heading">
                    <h2>Contact Us</h2>
                    <p>
                        Have a question about a shoe listing, your order, or your seller account?
                        Use the form below and our Jutta support team will respond as soon as possible.
                        This site is a class project prototype, so responses are for demo purposes only.
                    </p>
                </div>

                <!-- Small area to show success or error message after submit -->
                <?php if ($successMessage): ?>
                    <p class="form-section-note" style="color: green; font-weight: 600;">
                        <?= htmlspecialchars($successMessage) ?>
                    </p>
                <?php endif; ?>

                <?php if ($errorMessage): ?>
                    <p class="form-section-note" style="color: red; font-weight: 600;">
                        <?= htmlspecialchars($errorMessage) ?>
                    </p>
                <?php endif; ?>

                <form class="auth-form" id="contact-form" method="post" action="contact.php">
                    <h3 class="form-section-title">Your details</h3>

                    <label for="contact-name">Full name</label>
                    <input
                        type="text"
                        id="contact-name"
                        name="contact-name"
                        required
                        placeholder="Alex Doe"
                        value="<?= htmlspecialchars($name) ?>"
                    >

                    <label for="contact-email">Email address</label>
                    <input
                        type="email"
                        id="contact-email"
                        name="contact-email"
                        required
                        placeholder="you@example.com"
                        value="<?= htmlspecialchars($email) ?>"
                    >

                    <label for="contact-topic">Topic</label>
                    <select id="contact-topic" name="contact-topic" required>
                        <option value="">Choose a topic</option>
                        <option value="buyer"   <?= $topic === 'buyer'   ? 'selected' : '' ?>>Buyer question</option>
                        <option value="seller"  <?= $topic === 'seller'  ? 'selected' : '' ?>>Seller / listing help</option>
                        <option value="order"   <?= $topic === 'order'   ? 'selected' : '' ?>>Order or payment question</option>
                        <option value="account" <?= $topic === 'account' ? 'selected' : '' ?>>Account / login issue</option>
                        <option value="other"   <?= $topic === 'other'   ? 'selected' : '' ?>>Other</option>
                    </select>

                    <h3 class="form-section-title">Message</h3>

                    <label for="contact-message">How can we help?</label>
                    <textarea
                        id="contact-message"
                        name="contact-message"
                        required
                        placeholder="Tell us a bit more about your question or problem."
                    ><?= htmlspecialchars($message) ?></textarea>

                    <button type="submit" class="btn-primary auth-btn">Send message</button>

                    <p class="form-section-note" style="margin-top:0.8rem;">
                        You can also reach us at: <strong>support@jutta-marketplace.com</strong><br>
                        Support hours: Monday–Friday, 9:00 AM – 5:00 PM (CST).
                    </p>
                </form>
            </section>
        </div>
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

<script src="js/common.js"></script>
</body>
</html>
