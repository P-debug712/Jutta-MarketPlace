<?php
/*
    Group Name: NextGenDevelopers
    Project Chosen: Online Marketplace
    Date: 12/11/2025
    Filename: women.php
    Purpose: This page shows women's shoes with filtering and search system.
*/

require 'config.php';

// checking login info which is being used for showing username in top bar
$isLoggedIn = !empty($_SESSION['user_id']);
$username   = $isLoggedIn ? ($_SESSION['username'] ?? '') : '';

// here we grab all women's shoes from database including ratings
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
    WHERE p.category = 'women'
    GROUP BY p.id
    ORDER BY p.created_at DESC, p.id DESC
");
$stmt->execute();
$womenProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);

// sending the data to javascript in JSON format
$womenJson = json_encode($womenProducts, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Jutta - Women’s Shoes</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/jutta.css">

    <script>
        /* here we are passing  women's products to JS so filter works */
        window.womenProducts = <?php echo $womenJson; ?>;
    </script>
</head>
<body>

<!-- skip link for quick keyboard navigation -->
<a href="#main" class="skip-link">Skip to main content</a>

<header>
    <div class="logo">Jutta</div>

    <!-- search bar which is meant only for women's shoes -->
    <div class="search-bar">
        <input type="text" id="women-search" class="search-input" placeholder="Search women’s shoes...">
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
        <li><a href="men.php">Men's Shoes</a></li>
        <li><a href="women.php"><strong>Women’s Shoes</strong></a></li>
        <li><a href="kids.php">Kid's Shoes</a></li>
        <li><a href="sell.php">Sell on Jutta</a></li>
    </ul>
</nav>

<div class="page-wrapper">
    <main id="main">

        <section class="main-card men-layout">

            <!--category buttons for filtering types of women shoes -->
            <aside class="side-nav" aria-label="Women shoe categories">
                <h3>Women’s Categories</h3>
                <ul id="women-type-filter">
                    <li><button type="button" data-type="" class="side-nav-btn active">All</button></li>
                    <li><button type="button" data-type="Boot" class="side-nav-btn">Boots</button></li>
                    <li><button type="button" data-type="Flat" class="side-nav-btn">Flats</button></li>
                    <li><button type="button" data-type="Sandal" class="side-nav-btn">Sandals</button></li>
                </ul>
            </aside>

            <div class="men-content">
                <h2 class="products-title">Women’s Shoes</h2>

                <!-- filter bar   for size, color, and price -->
                <div class="filter-bar" aria-label="Filter women's shoes">
                    <div class="filter-group">
                        <label for="filter-size-women">Size</label>
                        <select id="filter-size-women">
                            <option value="">All</option>
                            <option value="6">6</option>
                            <option value="7">7</option>
                            <option value="8">8</option>
                            <option value="9">9</option>
                            <option value="10">10</option>
                        </select>
                    </div>
                    
                    <div class="filter-group">
                        <label for="filter-color-women">Color</label>
                        <select id="filter-color-women">
                            <option value="">All</option>
                            <option value="Black">Black</option>
                            <option value="Brown">Brown</option>
                            <option value="Gray">Gray</option>
                            <option value="White">White</option>
                            <option value="Blue">Blue</option>
                            <option value="Tan">Tan</option>
                            <option value="Pink">Pink</option>
                        </select>
                    </div>
                    
                    <div class="filter-group">
                        <label for="filter-price-min-women">Min price ($)</label>
                        <input type="number" id="filter-price-min-women" min="0" placeholder="0">
                    </div>
                    
                    <div class="filter-group">
                        <label for="filter-price-max-women">Max price ($)</label>
                        <input type="number" id="filter-price-max-women" min="0" placeholder="100">
                    </div>
                </div>

                <!-- JAVASCRIPT will put women's product cards here -->
                <div class="products-grid" id="women-grid" aria-live="polite"></div>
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
<script src="js/women.js"></script>

</body>
</html>
