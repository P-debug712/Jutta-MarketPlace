<?php
/*
    Group Name: NextGenDevelopers
    Project Chosen: Online Marketplace
    Date: 12/11/2025
    Filename: profile.php
    Purpose: This page shows profile info. You can see your own profile or a seller public profile.
*/

require 'config.php'; // gives us $pdo + session_start()

// --- Handle delete product (same page) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_product_id'])) {
    if (empty($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }

    $sellerId  = (int)$_SESSION['user_id'];
    $productId = (int)$_POST['delete_product_id'];

    // Delete only if this product belongs to the logged-in seller
    $stmt = $pdo->prepare("
        DELETE FROM products
        WHERE id = ? AND seller_id = ?
    ");
    $stmt->execute([$productId, $sellerId]);

    // Redirect to avoid resubmission on refresh
    header('Location: profile.php');
    exit;
}

$profileUser  = null;
$isOwnProfile = false;

// login state so header can show username or login button
$isLoggedIn = !empty($_SESSION['user_id']);
$username   = $isLoggedIn ? ($_SESSION['username'] ?? '') : '';

// here we check if user clicked on a seller link like profile.php?sellerId=3
$sellerId = isset($_GET['sellerId']) ? (int) $_GET['sellerId'] : null;

if ($sellerId) {
    // viewing some other seller profile
    $stmt = $pdo->prepare(
        "SELECT id, first_name, last_name, username, email, phone, role, created_at
         FROM users
         WHERE id = ?
         LIMIT 1"
    );
    $stmt->execute([$sellerId]);
    $profileUser = $stmt->fetch();

} elseif (!empty($_SESSION['user_id'])) {
    // viewing  own profile information 
    $stmt = $pdo->prepare(
        "SELECT id, first_name, last_name, username, email, phone, role, created_at
         FROM users
         WHERE id = ?
         LIMIT 1"
    );
    $stmt->execute([$_SESSION['user_id']]);
    $profileUser  = $stmt->fetch();
    $isOwnProfile = true;
}

// Load all listings if this profile belongs to a seller  otherwise not 
$sellerListings = [];

if ($profileUser && $profileUser['role'] === 'seller') {
    $stmt = $pdo->prepare(
        "SELECT id, name, price, category, type, image_url
         FROM products
         WHERE seller_id = ?
         ORDER BY created_at DESC, id DESC"
    );
    $stmt->execute([$profileUser['id']]);
    $sellerListings = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Jutta - Profile</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/jutta.css">
</head>
<body>
<a href="#main" class="skip-link">Skip to main content</a>

<!-- Dynamic header same look as other pages -->
<header>
    <div class="logo">Jutta</div>

    <!-- global search bar at top keeping everything consistent  -->
    <div class="search-bar">
        <input type="text" class="search-input" placeholder="Search shoes...">
    </div>

    <nav aria-label="Main navigation">
        <ul>
            <!-- Home -->
            <li>
                <a class="nav-btn-link" href="index.php">Home</a>
            </li>

            <!-- My Profile + username -->
            <li>
                <a class="nav-btn-link active" href="profile.php">
                    My Profile<?php
                        if ($isLoggedIn && $username !== '') {
                            echo ' (' . htmlspecialchars($username) . ')';
                        }
                    ?>
                </a>
            </li>

            <!-- Login or Logout -->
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


<div class="page-wrapper">
    <main id="main">
        <section class="main-card">
            <h2>Profile</h2>

            <div id="profile-content">
                <?php if (!$profileUser): ?>
                    <p>User not found or you are not logged in.</p>

                <?php else: ?>
                    <p><strong>Name:</strong>
                        <?= htmlspecialchars($profileUser['first_name'] . ' ' . $profileUser['last_name']) ?>
                    </p>
                    <p><strong>Username:</strong>
                        <?= htmlspecialchars($profileUser['username']) ?>
                    </p>
                    <p><strong>Email:</strong>
                        <?= htmlspecialchars($profileUser['email']) ?>
                    </p>
                    <p><strong>Phone:</strong>
                        <?= htmlspecialchars($profileUser['phone']) ?>
                    </p>
                    <p><strong>Role:</strong>
                        <?= htmlspecialchars($profileUser['role']) ?>
                    </p>
                    <p><strong>Member since:</strong>
                        <?= htmlspecialchars($profileUser['created_at']) ?>
                    </p>

                    <?php if ($isOwnProfile): ?>
                        <p style="margin-top:1rem;">This is your profile.</p>
                    <?php else: ?>
                        <p style="margin-top:1rem;">Viewing public profile of this user.</p>
                    <?php endif; ?>

                <?php endif; ?>
            </div>

            <?php if ($profileUser && $profileUser['role'] === 'seller'): ?>
                <div class="seller-listings">
                    <h3>Listings by this seller</h3>

                    <?php if (empty($sellerListings)): ?>
                        <p>This seller has no active listings.</p>
                    <?php else: ?>
                        <!-- small grid of shoes for this seller -->
                        <div class="product-grid-small">
                            <?php foreach ($sellerListings as $p): ?>
                                <article class="product-card-small">
                                    <a href="product.php?id=<?= (int)$p['id'] ?>">
                                        <img src="<?= htmlspecialchars($p['image_url']) ?>"
                                            alt="<?= htmlspecialchars($p['name']) ?>">
                                    </a>

                                    <div class="product-name">
                                        <?= htmlspecialchars($p['name']) ?>
                                    </div>

                                    <div class="product-price">
                                        $<?= number_format((float)$p['price'], 2) ?>
                                    </div>

                                    <a href="product.php?id=<?= (int)$p['id'] ?>">View</a>

                                    <?php if ($isOwnProfile): ?>
                                        <form method="post"
                                              style="margin-top: 0.5rem;"
                                              onsubmit="return confirm('Are you sure you want to delete this listing?');">
                                            <input type="hidden" name="delete_product_id" value="<?= (int)$p['id'] ?>">
                                            <button type="submit" class="delete-button">Delete Listing</button>
                                        </form>
                                    <?php endif; ?>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

            <?php endif; ?>


            <div id="profile-actions" style="margin-top: 1.5rem; text-align: center;">

                <?php if (!$profileUser): ?>
                    <a href="login.php" class="btn-primary">Login</a>
                    <a href="register.php" class="auth-secondary-btn" style="margin-left:0.5rem;">Register</a>

                <?php elseif ($isOwnProfile): ?>
                    <div style="display:flex; justify-content:center; gap:1rem; margin-top:1rem;">
                        <a href="activity.php" class="btn-primary">View My Activity</a>
                        <a href="logout.php" class="btn-primary">Logout</a>
                    </div>
                <?php endif; ?>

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
</body>
</html>
