<?php
/*
    Group Name: NextGenDevelopers
    Project Chosen: Online Marketplace
    Date: 12/11/2025
    Filename: index.php
    Purpose: This is home page for Jutta. Here we load products from DB so search and slider can work.
*/

require 'config.php';

$isLoggedIn = !empty($_SESSION['user_id']);
$username   = $isLoggedIn ? ($_SESSION['username'] ?? '') : '';

// here we grab all products from database and also small review summary for rating
$allStmt = $pdo->prepare("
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
    GROUP BY p.id
    ORDER BY p.created_at DESC, p.id DESC
");
$allStmt->execute();
$allProducts = $allStmt->fetchAll(PDO::FETCH_ASSOC);

// here we pick one item from men, women, kids to show as featured
$featuredByCategory = [];
foreach ($allProducts as $row) {
    $cat = $row['category'];
    if (!isset($featuredByCategory[$cat]) && in_array($cat, ['men', 'women', 'kids'], true)) {
        $featuredByCategory[$cat] = $row;
    }
}
$featuredShoes = array_values($featuredByCategory);

// sending PHP data to JS in JSON form
$featuredJson = json_encode($featuredShoes, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
$allJson      = json_encode($allProducts,  JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Jutta - Shoe Marketplace</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/jutta.css">

    <script>
        // here featured shoes from php are loaded for the slider
        window.featuredShoes = <?php echo $featuredJson; ?>;

        // here we load all products so search bar can use it
        window.allProducts = <?php echo $allJson; ?>;
    </script>
</head>
<body>

<!-- this skip link helps screen readers and keyboard users jump to main content fast -->
<a href="#main" class="skip-link">Skip to main content</a>

<header>
    <div class="logo">Jutta</div>

    <!-- this is the top search bar user sees on every page -->
    <div class="search-bar">
        <input type="text" class="search-input" placeholder="Search shoes...">
    </div>

    <nav aria-label="Main navigation">
        <ul>
            <li><a class="nav-btn-link active" href="index.php">Home</a></li>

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
        <li><a href="women.php">Women's Shoes</a></li>
        <li><a href="kids.php">Kid's Shoes</a></li>
        <li><a href="sell.php">Sell on Jutta</a></li>
    </ul>
</nav>

<div class="page-wrapper">
    <main id="main">

        <section class="main-card" id="home-search-results" style="margin-top:2rem; display:none;">
            <h2 class="products-title">Search Results</h2>

            <!-- this grid will be filled by JS when user types in search -->
            <div class="products-grid" id="home-results-grid"></div>
        </section>

        <section class="main-card">
            <h2 class="products-title">Featured Items:</h2>

            <div class="hero-slider">

                <button class="hero-nav-btn" id="hero-prev" aria-label="Previous shoe">&#8249;</button>

                <div class="hero-main">

                    <div class="hero-image-frame">
                        <img id="hero-image" src="" alt="" class="hero-img">
                    </div>

                    <div class="hero-info">
                        <p class="hero-category" id="hero-category"></p>
                        <h1 class="hero-title" id="hero-title"></h1>
                        <p class="hero-price" id="hero-price"></p>

                        <p class="hero-text"><span class="label">Type:</span> <span id="hero-type"></span></p>

                        <p class="hero-text"><span class="label">Rating:</span> <span id="hero-rating"></span></p>

                        <div class="hero-cta">
                            <button class="btn-primary" id="home-shop-more">SHOP MORE</button>
                            <button class="btn-primary" id="home-buy-now">BUY NOW</button>
                        </div>
                    </div>
                </div>

                <button class="hero-nav-btn" id="hero-next" aria-label="Next shoe">&#8250;</button>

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
<script src="js/home.js"></script>

</body>
</html>
