<?php
require 'config.php';

$isLoggedIn = !empty($_SESSION['user_id']);
$username   = $isLoggedIn ? ($_SESSION['username'] ?? '') : '';
$userRole   = $isLoggedIn ? ($_SESSION['user_role'] ?? '') : '';

$statusMessage     = '';
$sellerInfoMessage = '';

if (!$isLoggedIn) {
    $statusMessage     = 'Please log in as a seller to create listings.';
    $sellerInfoMessage = 'Not logged in.';
} elseif ($userRole !== 'seller') {
    $statusMessage     = 'Only seller accounts can list shoes.';
    $sellerInfoMessage = 'Logged in as ' . $username . ' (' . $userRole . ').';
} else {
    $statusMessage     = 'You are logged in as a seller. Fill the form to add a shoe.';
    $sellerInfoMessage = 'Seller: ' . $username . '.';
}

$errors = [];
$successMessage = '';

// Sticky form values
$name = $price = $category = $color = $size = $location = $image_url = $description = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['sell-name'] ?? '');
    $price       = trim($_POST['sell-price'] ?? '');
    $category    = trim($_POST['sell-cat'] ?? '');
    $color       = trim($_POST['sell-color'] ?? '');
    $size        = trim($_POST['sell-size'] ?? '');
    $location    = trim($_POST['sell-location'] ?? '');
    $image_url   = trim($_POST['sell-img'] ?? '');
    $description = trim($_POST['sell-desc'] ?? '');

    // Basic validation
    if (!$isLoggedIn) {
        $errors['general'] = 'You must be logged in to create listings.';
    } elseif ($userRole !== 'seller') {
        $errors['general'] = 'Only seller accounts can list shoes.';
    }

    if ($name === '') {
        $errors['name'] = 'Shoe name is required.';
    }
    if ($price === '' || !is_numeric($price) || $price <= 0) {
        $errors['price'] = 'Please enter a valid price.';
    }
    if ($category === '') {
        $errors['category'] = 'Please choose a category.';
    }
    if ($color === '') {
        $errors['color'] = 'Please choose a color.';
    }
    if ($size === '') {
        $errors['size'] = 'Please enter at least one size.';
    }
    if ($location === '') {
        $errors['location'] = 'Location is required.';
    }
    if ($description === '') {
        $errors['description'] = 'Description is required.';
    }

    if (!$errors) {
        // Insert into products table (type omitted; it can stay NULL/default)
        $stmt = $pdo->prepare("
            INSERT INTO products
                (seller_id, name, description, price, category, size, color, location, image_url, created_at)
            VALUES
                (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
        ");

        $stmt->execute([
            $_SESSION['user_id'],
            $name,
            $description,
            number_format((float)$price, 2, '.', ''),
            $category,
            $size,
            $color,
            $location,
            $image_url
        ]);

        $successMessage = 'Your listing has been created.';

        // Clear sticky values
        $name = $price = $category = $color = $size = $location = $image_url = $description = '';
    }
}
?>

<!-- 
    Group Name: NextGenDevelopers
    Project Chosen: Online Marketplace
    Date: 11/22/2025
    Filename: sell.php
    Purpose: Allows sellers to list shoes for sale with form validation + DB insert.
-->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Jutta - Sell Shoes</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/jutta.css">
</head>
<body>
<a href="#main" class="skip-link">Skip to main content</a>
<header>
    <div class="logo">Jutta</div>

    <!-- Global search bar -->
    <div class="search-bar">
        <input type="text" class="search-input" placeholder="Search shoes...">
    </div>

    <!-- DYNAMIC NAV BAR -->
    <nav aria-label="Main navigation">
        <ul>

            <!-- Home -->
            <li>
                <a class="nav-btn-link" href="index.php">Home</a>
            </li>

            <!-- My Profile + username when logged in -->
            <li>
                <a class="nav-btn-link" href="profile.php">
                    My Profile<?php
                        if ($isLoggedIn && $username !== '') {
                            echo ' (' . htmlspecialchars($username) . ')';
                        }
                    ?>
                </a>
            </li>

            <!-- Login OR Logout -->
            <li>
                <a class="nav-btn-link" href="<?= $isLoggedIn ? 'logout.php' : 'login.php' ?>">
                    <?= $isLoggedIn ? 'Logout' : 'Login' ?>
                </a>
            </li>

            <!-- Cart -->
            <li>
                <a class="nav-btn-link" href="cart.php">Cart</a>
            </li>

        </ul>
    </nav>
</header>


<!-- Category navigation -->
<nav class="category-nav" aria-label="Category navigation">
    <ul>
        <li><a href="men.php">Men's Shoes</a></li>
        <li><a href="women.php">Women's Shoes</a></li>
        <li><a href="kids.php">Kid's Shoes</a></li>
        <li><a href="sell.php"><strong>Sell on Jutta</strong></a></li>
    </ul>
</nav>

<div class="page-wrapper">
    <main id="main">
        <div class="form-page-wrapper">
            <section class="auth-card form-card-wide">
                <div class="form-card-heading">
                    <h2>Sell on Jutta</h2>
                    <p>Check your seller status and fill in the shoe details to publish a new listing.</p>
                </div>

                <?php if ($successMessage): ?>
                    <p class="success-message" style="color:#2e7d32;margin-bottom:1rem;">
                        <?= htmlspecialchars($successMessage) ?>
                    </p>
                <?php endif; ?>

                <?php if (!empty($errors['general'])): ?>
                    <p class="error-message" style="margin-bottom:1rem;">
                        <?= htmlspecialchars($errors['general']) ?>
                    </p>
                <?php endif; ?>

                <!-- Seller login / role info -->
                <p id="sell-status" class="form-section-note">
                    <?= htmlspecialchars($statusMessage) ?>
                </p>
                <p id="seller-info" class="form-section-note" style="margin-bottom: 1rem;">
                    <?= htmlspecialchars($sellerInfoMessage) ?>
                </p>

                <form id="sell-form" class="auth-form" method="post" action="sell.php" novalidate>

                    <h3 class="form-section-title">Listing details</h3>

                    <label for="sell-name">Shoe name</label>
                    <input type="text" id="sell-name" name="sell-name"
                           value="<?= htmlspecialchars($name) ?>">
                    <p id="sellNameErr" class="error-message">
                        <?= htmlspecialchars($errors['name'] ?? '') ?>
                    </p>

                    <label for="sell-price">Price ($)</label>
                    <input type="number" id="sell-price" name="sell-price" min="1" step="1"
                           value="<?= htmlspecialchars($price) ?>">
                    <p id="sellPriceErr" class="error-message">
                        <?= htmlspecialchars($errors['price'] ?? '') ?>
                    </p>

                    <label for="sell-cat">Category</label>
                    <select id="sell-cat" name="sell-cat">
                        <option value="">Select category</option>
                        <option value="men"   <?= $category === 'men'   ? 'selected' : '' ?>>Men's</option>
                        <option value="women" <?= $category === 'women' ? 'selected' : '' ?>>Women’s</option>
                        <option value="kids"  <?= $category === 'kids'  ? 'selected' : '' ?>>Kid's</option>
                    </select>
                    <p id="sellCatErr" class="error-message">
                        <?= htmlspecialchars($errors['category'] ?? '') ?>
                    </p>

                    <!-- Shoe Color -->
                    <label for="sell-color">Shoe color</label>
                    <select id="sell-color" name="sell-color">
                        <option value="">Select color</option>
                        <option value="White" <?= $color === 'White' ? 'selected' : '' ?>>White</option>
                        <option value="Black" <?= $color === 'Black' ? 'selected' : '' ?>>Black</option>
                        <option value="Gray"  <?= $color === 'Gray'  ? 'selected' : '' ?>>Gray</option>
                        <option value="Brown" <?= $color === 'Brown' ? 'selected' : '' ?>>Brown</option>
                        <option value="Blue"  <?= $color === 'Blue'  ? 'selected' : '' ?>>Blue</option>
                        <option value="Tan"   <?= $color === 'Tan'   ? 'selected' : '' ?>>Tan</option>
                        <option value="Pink"  <?= $color === 'Pink'  ? 'selected' : '' ?>>Pink</option>
                    </select>
                    <p id="sellColorErr" class="error-message">
                        <?= htmlspecialchars($errors['color'] ?? '') ?>
                    </p>

                    <!-- Shoe Size (comma-separated) -->
                    <label for="sell-size">Available sizes</label>
                    <input type="text" id="sell-size" name="sell-size"
                           placeholder="e.g. 3,4,5,6"
                           value="<?= htmlspecialchars($size) ?>">
                    <p id="sellSizeErr" class="error-message">
                        <?= htmlspecialchars($errors['size'] ?? '') ?>
                    </p>

                    <label for="sell-location">Location</label>
                    <input type="text" id="sell-location" name="sell-location"
                           value="<?= htmlspecialchars($location) ?>">
                    <p id="sellLocErr" class="error-message">
                        <?= htmlspecialchars($errors['location'] ?? '') ?>
                    </p>

                    <label for="sell-img">Image URL </label>
                    <input type="url" id="sell-img" name="sell-img" placeholder="images/yourshoe.png"
                           value="<?= htmlspecialchars($image_url) ?>">

                    <label for="sell-desc">Description</label>
                    <textarea id="sell-desc" name="sell-desc"><?= htmlspecialchars($description) ?></textarea>
                    <p id="sellDescErr" class="error-message">
                        <?= htmlspecialchars($errors['description'] ?? '') ?>
                    </p>

                    <button type="submit" class="btn-primary auth-btn">Create listing</button>
                </form>
            </section>
        </div>
    </main>

</div>
<footer>
    <div class="footer-inner">
        <div>© <?= date('Y') ?> Jutta. All rights reserved. Class project prototype.</div>
        <div class="footer-links">
            <a href="terms.php">Terms</a>
            <a href="privacy.php">Privacy</a>
            <a href="contact.php">Contact</a>
        </div>
    </div>
</footer>

<!-- JS files -->
<script src="js/common.js"></script>
</body>
</html>
