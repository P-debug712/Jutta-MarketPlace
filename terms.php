<?php
require 'config.php';

$isLoggedIn = !empty($_SESSION['user_id']);
$username   = $isLoggedIn ? ($_SESSION['username'] ?? '') : '';
?>

<!-- 
    Group Name: NextGenDevelopers
    Project Chosen: Online Marketplace
    Filename: terms.php
    Purpose: Terms of use for Jutta shoe marketplace prototype.
-->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Jutta - Terms of Use</title>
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
            <h2>Terms of Use</h2>

            <p class="form-section-note">
                These Terms of Use explain how the Jutta online shoe marketplace prototype works.
                Jutta is a student project and not a real shopping website.
            </p>

            <h3>1. Purpose of the site</h3>
            <p>
                Jutta was created for a class project to show how an online marketplace might work.
                Buyers can browse shoes and sellers can make example listings. All products, prices,
                and orders are <strong>only for practice</strong> and not real.
            </p>

            <h3>2. No real payments or shipping</h3>
            <p>
                Even though the site has features like a cart and checkout page, nothing here is real.
                No money is taken, and no items will ever be shipped.
            </p>

            <h3>3. User accounts</h3>
            <ul>
                <li>You can create a buyer or seller account using the registration form.</li>
                <li>Your account information is stored locally for this project.</li>
                <li>Since this is just for school, please do not use a real password that you use anywhere else.</li>
            </ul>

            <h3>4. Seller listings</h3>
            <ul>
                <li>Sellers can add sample listings for men’s, women’s, or kids’ shoes.</li>
                <li>The images, descriptions, and prices are only for demonstration.</li>
                <li>We don’t guarantee that any listing information is accurate because this is just a prototype.</li>
            </ul>

            <h3>5. Acceptable use</h3>
            <ul>
                <li>Use this site only for learning, testing, and academic purposes.</li>
                <li>Do not upload harmful, offensive, or misleading content.</li>
                <li>Do not try to hack, bypass, or break any part of the prototype.</li>
            </ul>

            <h3>6. Changes to these terms</h3>
            <p>
                Because this is an ongoing class project, features and terms may change as the assignment is updated.
            </p>

            <h3>7. Contact</h3>
            <p>
                If you have questions about these terms, please visit our 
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
