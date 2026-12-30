<?php
/*
    Group Name: NextGenDevelopers
    Project Chosen: Online Marketplace
    Date: 12/11/2025
    Filename: privacy.php
    Purpose: Simple privacy page explaining how this class project handles data.
*/

require 'config.php';

$isLoggedIn = !empty($_SESSION['user_id']);
$username   = $isLoggedIn ? ($_SESSION['username'] ?? '') : '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Jutta - Privacy Policy</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/jutta.css">
</head>
<body>

<a href="#main" class="skip-link">Skip to main content</a>

<header>
    <div class="logo">Jutta</div>

    <div class="search-bar">
        <input type="text" class="search-input" placeholder="Search shoes...">
    </div>

    <nav aria-label="Main navigation">
        <ul>
            <!-- Home -->
            <li><a class="nav-btn-link" href="index.php">Home</a></li>

            <!-- Profile + Username -->
            <li>
                <a class="nav-btn-link" href="profile.php">
                    My Profile<?php
                        if ($isLoggedIn && $username !== '') {
                            echo ' (' . htmlspecialchars($username) . ')';
                        }
                    ?>
                </a>
            </li>

            <!-- Login / Logout -->
            <li>
                <a class="nav-btn-link"
                   href="<?= $isLoggedIn ? 'logout.php' : 'login.php' ?>">
                    <?= $isLoggedIn ? 'Logout' : 'Login' ?>
                </a>
            </li>

            <!-- Cart -->
            <li><a class="nav-btn-link" href="cart.php">Cart</a></li>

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
        <section class="main-card">

            <h2>Privacy Policy</h2>

            <p class="form-section-note">
                This Privacy Policy explains how the Jutta marketplace prototype handles information.
                Jutta is a student project and not a real commercial website.
            </p>

            <h3>1. Information we collect</h3>
            <ul>
                <li>Basic account details like username, email, and whether you are a buyer or seller.</li>
                <li>Sample product listings created by sellers.</li>
                <li>Ratings and reviews added to products.</li>
            </ul>

            <h3>2. Where data is stored</h3>
            <p>
                All data for this project is stored locally in your browser using
                <code>localStorage</code>. Nothing is stored on a real server, and no data is sent anywhere outside your device.
            </p>

            <h3>3. How your information is used</h3>
            <ul>
                <li>To let you log in and show features based on your role (buyer or seller).</li>
                <li>To display products, reviews, and your cart items.</li>
                <li>To demonstrate how a real marketplace might work for class and grading purposes.</li>
            </ul>

            <h3>4. Cookies and tracking</h3>
            <p>
                This project does not use tracking cookies or third-party analytics.
                Only the basic browser storage required for the demo is used.
            </p>

            <h3>5. Passwords and security</h3>
            <ul>
                <li>Passwords are hashed in the browser using SHA-256 before being stored.</li>
                <li>Since this is just a class project, do not use a real password that you use on other websites.</li>
            </ul>

            <h3>6. Your choices</h3>
            <ul>
                <li>You can clear your browser’s site data or localStorage at any time to remove everything saved.</li>
                <li>You can browse the site without creating an account if you prefer.</li>
            </ul>

            <h3>7. Contact</h3>
            <p>
                If you have any questions about this Privacy Policy, please reach out through the
                <a href="contact.php">Contact page</a>.
            </p>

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

<script src="js/common.js"></script>
</body>
</html>
