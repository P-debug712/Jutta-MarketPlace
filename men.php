<?php
/*
    Group Name: NextGenDevelopers
    Project Chosen: Online Marketplace
    Date: 12/11/2025
    Filename: men.php
    Purpose: This page shows men's shoes with filtering and search.
*/

require 'config.php';

// checking login information whic is being used for showing username in top 
$isLoggedIn = !empty($_SESSION['user_id']);
$username   = $isLoggedIn ? ($_SESSION['username'] ?? '') : '';

// here we grab all men's products from database including rating summary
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
    WHERE p.category = 'men'
    GROUP BY p.id
    ORDER BY p.created_at DESC, p.id DESC
");
$stmt->execute();
$menProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);

// converting data to JSON so JavaScript can show the products
$menJson = json_encode($menProducts, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Jutta - Men's Shoes</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/jutta.css">

    <script>
        /* here we send men's products to JS so  that filtering will  work */
        window.menProducts = <?php echo $menJson; ?>;
    </script>
</head>

<body>

<!-- skip link helps keyboard users jump straight to men's products -->
<a href="#main" class="skip-link">Skip to main content</a>

<header>
    <div class="logo">Jutta</div>

    <!-- this search bar is only for men's shoes -->
    <div class="search-bar">
        <input type="text" id="men-search" class="search-input" placeholder="Search men's shoes...">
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

<nav class="category-nav" aria-label="Category navigation">
    <ul>
        <li><a href="men.php"><strong>Men's Shoes</strong></a></li>
        <li><a href="women.php">Women's Shoes</a></li>
        <li><a href="kids.php">Kid's Shoes</a></li>
        <li><a href="sell.php">Sell on Jutta</a></li>
    </ul>
</nav>

<div class="page-wrapper">
    <main id="main">

        <section class="main-card men-layout">

            <!-- left side for category buttons like sneakers, boots, etc. -->
            <aside class="side-nav" aria-label="Men shoe categories">
                <h3>Men's Categories</h3>
                <ul id="men-type-filter">
                    <li><button type="button" data-type="" class="side-nav-btn active">All</button></li>
                    <li><button type="button" data-type="Sneaker"  class="side-nav-btn">Sneakers</button></li>
                    <li><button type="button" data-type="Boot"     class="side-nav-btn">Boots</button></li>
                    <li><button type="button" data-type="Running Shoe" class="side-nav-btn">Running Shoes</button></li>
                </ul>
            </aside>

            <div class="men-content">

                <h2 class="products-title">Men's Shoes and Sneakers</h2>

                <!-- filter bar for size, color, and price -->
                <div class="filter-bar" aria-label="Filter men's shoes">
                    <div class="filter-group">
                        <label for="filter-size-men">Size</label>
                        <select id="filter-size-men">
                            <option value="">All</option>
                            <option value="6">6</option>
                            <option value="7">7</option>
                            <option value="8">8</option>
                            <option value="9">9</option>
                            <option value="10">10</option>
                            <option value="11">11</option>
                            <option value="12">12</option>
                        </select>
                    </div>
                    
                    <div class="filter-group">
                        <label for="filter-color-men">Color</label>
                        <select id="filter-color-men">
                            <option value="">All</option>
                            <option value="White">White</option>
                            <option value="Brown">Brown</option>
                            <option value="Gray">Gray</option>
                            <option value="Black">Black</option>
                            <option value="Blue">Blue</option>
                            <option value="Tan">Tan</option>
                            <option value="Pink">Pink</option>
                        </select>
                    </div>
                    
                    <div class="filter-group">
                        <label for="filter-price-min-men">Min price ($)</label>
                        <input type="number" id="filter-price-min-men" min="0" placeholder="0">
                    </div>
                    
                    <div class="filter-group">
                        <label for="filter-price-max-men">Max price ($)</label>
                        <input type="number" id="filter-price-max-men" min="0" placeholder="100">
                    </div>
                </div>

                <!-- this grid is going to fill by men.js with product cards -->
                <div class="products-grid" id="men-grid" aria-live="polite"></div>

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
<script src="js/men.js"></script>

</body>
</html>
