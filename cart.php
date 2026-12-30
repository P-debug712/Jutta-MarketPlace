<?php
/*
    Group Name: NextGenDevelopers
    Project Chosen: Online Marketplace
    Date: 12/11/2025
    Filename: cart.php
    Purpose: This page shows shopping cart items and total for the user.
*/

require 'config.php';

// here we check login state so we can show username on nav bar
$isLoggedIn = !empty($_SESSION['user_id']);
$username   = $isLoggedIn ? ($_SESSION['username'] ?? '') : '';

// here we pull all products so cart.js can match product id to real data from DB
$stmt = $pdo->prepare("
    SELECT 
        p.id,
        p.name,
        p.description,
        p.price,
        p.category,
        p.type,
        p.location,
        p.image_url AS image,
        p.seller_id AS sellerId
    FROM products p
    ORDER BY p.created_at DESC, p.id DESC
");
$stmt->execute();
$allProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Sending all products in JSON so JavaScript can use it for cart display
$allProductsJson = json_encode($allProducts, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Jutta - Cart</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/jutta.css">

    <script>
        // here all products go into JS so cart.js can find item name/price by id
        window.allProducts = <?php echo $allProductsJson; ?>;
    </script>
</head>
<body>

<!-- skip link for accessibility so user can jump to cart section -->
<a href="#main" class="skip-link">Skip to main content</a>

<header>
    <div class="logo">Jutta</div>

    <!-- Simple search bar same as other pages -->
    <div class="search-bar">
        <input type="text" class="search-input" placeholder="Search shoes...">
    </div>

    <nav aria-label="Main navigation">
        <ul>
            <li>
                <a class="nav-btn-link" href="index.php">Home</a>
            </li>

            <!-- My Profile and  username -->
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
                <a class="nav-btn-link" href="<?= $isLoggedIn ? 'logout.php' : 'login.php' ?>">
                    <?= $isLoggedIn ? 'Logout' : 'Login' ?>
                </a>
            </li>

            <!-- Cart  which is active) -->
            <li>
                <a class="nav-btn-link active" href="cart.php">Cart</a>
            </li>
        </ul>
    </nav>
</header>

<div class="page-wrapper">
    <main id="main">
        <section class="main-card">

            <h2 class="cart-title">Shopping Cart</h2>

            <!-- cart.js will insert each cart item card in this container -->
            <div id="cart-items" aria-live="polite"></div>

            <!-- Total row -->
            <div class="cart-total-row" style="margin-top: 1.5rem; font-size: 1.2rem;">
                <span>Total:</span>
                <span id="cart-total">$0</span>
            </div>

            <!-- Checkout button which alow  to go to checkout page -->
            <div style="text-align:center; margin-top:2rem;">
                <button class="btn-primary"
                        onclick="window.location.href='checkout.php'"
                        style="padding:0.7rem 2rem; font-size:1rem;">
                    PROCEED TO CHECKOUT
                </button>
            </div>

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
<script src="js/cart.js"></script>

</body>
</html>
