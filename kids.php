<?php
/*
    Group Name: NextGenDevelopers
    Project Chosen: Online Marketplace
    Date: 12/11/2025
    Filename: kids.php
    Purpose: This page shows kid's shoes with filters and search.
*/

require 'config.php';

// here we check logged in user info for top navbar
$isLoggedIn = !empty($_SESSION['user_id']);
$username   = $isLoggedIn ? ($_SESSION['username'] ?? '') : '';

// Here we are  loading  kids shoes from database with rating join
$stmt = $pdo->prepare("
    SELECT 
        p.id,
        p.name,
        p.description,
        p.price,
        p.category,
        p.type,
        p.size,
        p.color,
        p.location,
        p.image_url AS image,
        p.seller_id AS sellerId,
        COALESCE(AVG(r.rating), 0) AS avg_rating,
        COUNT(r.id)                AS review_count
    FROM products p
    LEFT JOIN reviews r ON r.product_id = p.id
    WHERE p.category = 'kids'
    GROUP BY p.id
    ORDER BY p.created_at DESC, p.id DESC
");
$stmt->execute();
$kidsProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Sending this data to JS so filtering works
$kidsJson = json_encode($kidsProducts, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Jutta - Kid's Shoes</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/jutta.css">

    <script>
        /* kids products passed into js for drawing cards */
        window.kidsProducts = <?php echo $kidsJson; ?>;
    </script>
</head>
<body>

<!-- skip link   helps jump to content fast -->
<a href="#main" class="skip-link">Skip to main content</a>

<header>
    <div class="logo">Jutta</div>

    <!-- search bar used for filtering kid's shoes -->
    <div class="search-bar">
        <input type="text" id="kids-search" class="search-input" placeholder="Search kid's shoes...">
    </div>

    <nav aria-label="Main navigation">
        <ul>
            <li><a class="nav-btn-link" href="index.php">Home</a></li>

            <li>
                <a class="nav-btn-link" href="profile.php">
                    My Profile<?php 
                        if ($isLoggedIn && $username !== '') {
                            echo ' (' . htmlspecialchars($username) . ')';
                        }
                    ?>
                </a>
            </li>

            <li>
                <a class="nav-btn-link" href="<?= $isLoggedIn ? 'logout.php' : 'login.php' ?>">
                    <?= $isLoggedIn ? 'Logout' : 'Login' ?>
                </a>
            </li>

            <li><a class="nav-btn-link" href="cart.php">Cart</a></li>
        </ul>
    </nav>
</header>

<!-- CAtegory bar for all big shoe sections -->
<nav class="category-nav" aria-label="Category navigation">
    <ul>
        <li><a href="men.php">Men's Shoes</a></li>
        <li><a href="women.php">Women's Shoes</a></li>
        <li><a href="kids.php"><strong>Kid's Shoes</strong></a></li>
        <li><a href="sell.php">Sell on Jutta</a></li>
    </ul>
</nav>

<div class="page-wrapper">
    <main id="main">

        <section class="main-card men-layout">

            <!-- little side menu for choosing kids shoe type -->
            <aside class="side-nav" aria-label="Kids shoe categories">
                <h3>Kid's Categories</h3>
                <ul id="kids-type-filter">
                    <li><button type="button" data-type="" class="side-nav-btn active">All</button></li>
                    <li><button type="button" data-type="Sneaker" class="side-nav-btn">Sneakers</button></li>
                    <li><button type="button" data-type="Boot" class="side-nav-btn">Boots</button></li>
                    <li><button type="button" data-type="Sandal" class="side-nav-btn">Sandals</button></li>
                </ul>
            </aside>

            <div class="men-content">
                <h2 class="products-title">Kid's Shoes</h2>

                <!-- filter bar forthe  size, color, and price -->
                <div class="filter-bar" aria-label="Filter kids shoes">
                    <div class="filter-group">
                        <label for="filter-size-kids">Size</label>
                        <select id="filter-size-kids">
                            <option value="">All</option>
                            <option value="1">1</option>
                            <option value="2">2</option>
                            <option value="3">3</option>
                            <option value="4">4</option>
                            <option value="5">5</option>
                            <option value="6">6</option>
                            <option value="7">7</option>
                        </select>
                    </div>
                    
                    <div class="filter-group">
                        <label for="filter-color-kids">Color</label>
                        <select id="filter-color-kids">
                            <option value="">All</option>
                            <option value="Blue">Blue</option>
                            <option value="Brown">Brown</option>
                            <option value="Gray">Gray</option>
                            <option value="White">White</option>
                            <option value="Black">Black</option>
                            <option value="Tan">Tan</option>
                            <option value="Pink">Pink</option>
                        </select>
                    </div>
                    
                    <div class="filter-group">
                        <label for="filter-price-min-kids">Min price ($)</label>
                        <input type="number" id="filter-price-min-kids" min="0" placeholder="0">
                    </div>
                    
                    <div class="filter-group">
                        <label for="filter-price-max-kids">Max price ($)</label>
                        <input type="number" id="filter-price-max-kids" min="0" placeholder="100">
                    </div>
                </div>

                <!-- kids product cards are bring added by script -->
                <div class="products-grid" id="kids-grid" aria-live="polite"></div>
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
<script src="js/kids.js"></script>

</body>
</html>
