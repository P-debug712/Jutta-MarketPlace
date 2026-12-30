<?php
/*
    Group Name: NextGenDevelopers
    Project Chosen: Online Marketplace
    Date: 12/11/2025
    Filename: product.php
    Purpose: This page shows one product details and lets user add review + add to cart.
*/

// turning  on error display while we are still working on this page (can remove later)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// config.php already starts session and gives us $pdo
require 'config.php';

// here we  are checking login so header can show username
$isLoggedIn = !empty($_SESSION['user_id']);
$username   = $isLoggedIn ? ($_SESSION['username'] ?? '') : '';

// Messages for the review form
$reviewError   = '';
$reviewSuccess = '';

// when user submits new review form
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_review'])) {

    if (!isset($_SESSION['user_id'])) {
        $reviewError = "You must be logged in to leave a review.";
    } else {
        $productId = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
        $rating    = isset($_POST['rating']) ? (int)$_POST['rating'] : 0;
        $comment   = trim($_POST['comment'] ?? '');
        $userId    = (int)$_SESSION['user_id'];

        if ($productId <= 0) {
            $reviewError = "Invalid product.";
        } elseif ($rating < 1 || $rating > 5) {
            $reviewError = "Rating must be between 1 and 5.";
        } elseif (strlen($comment) < 3) {
            $reviewError = "Comment is too short.";
        } else {
            try {
                // Here we save the review into reviews table
                $stmt = $pdo->prepare(
                    "INSERT INTO reviews (product_id, user_id, rating, comment)
                     VALUES (?, ?, ?, ?)"
                );
                $stmt->execute([$productId, $userId, $rating, $comment]);
                $reviewSuccess = "Thank you! Your review has been added.";
            } catch (PDOException $e) {
                $reviewError = "DB error: " . $e->getMessage();
            }
        }
    }
}

// loading  product based on id from query string
$productId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($productId <= 0) {
    die("Invalid product id.");
}

$stmt = $pdo->prepare(
    "SELECT p.*, u.username AS seller_username
     FROM products p
     JOIN users u ON p.seller_id = u.id
     WHERE p.id = ?"
);
$stmt->execute([$productId]);
$product = $stmt->fetch();

if (!$product) {
    die("Product not found.");
}

// Loading  all reviews for this product
$stmt = $pdo->prepare(
    "SELECT r.rating, r.comment, r.created_at, u.username
     FROM reviews r
     JOIN users u ON r.user_id = u.id
     WHERE r.product_id = ?
     ORDER BY r.created_at DESC"
);
$stmt->execute([$productId]);
$reviews = $stmt->fetchAll();

// computeing  average rating so we can show simple rating summary
$totalRating  = 0;
$countRatings = count($reviews);
foreach ($reviews as $r) {
    $totalRating += (int)$r['rating'];
}
$avgRating = $countRatings > 0 ? round($totalRating / $countRatings, 1) : null;

$currentUserId = $_SESSION['user_id'] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title><?php echo htmlspecialchars($product['name']); ?> - Jutta</title>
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

    <!-- Dynamic Navigation -->
    <nav aria-label="Main navigation">
        <ul>

            <!-- Home -->
            <li>
                <a class="nav-btn-link" href="index.php">Home</a>
            </li>

            <!-- My Profile  which is not active on product page  -->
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

<div class="category-nav">
    <ul>
        <li><a href="men.php">Men's Shoes</a></li>
        <li><a href="women.php">Women's Shoes</a></li>
        <li><a href="kids.php">Kids' Shoes</a></li>
    </ul>
</div>

<div class="page-wrapper">
    <main id="main">
        <section class="main-card">
            <!-- Product + main details -->
            <div style="display:grid; grid-template-columns: minmax(0, 1.1fr) minmax(0, 1.4fr); gap:2rem; align-items:flex-start;">
                <div>
                    <img src="<?php echo htmlspecialchars($product['image_url']); ?>"
                         alt="<?php echo htmlspecialchars($product['name']); ?>"
                         style="max-width:100%; border-radius:18px; box-shadow:0 8px 24px rgba(15,23,42,0.18);">
                </div>

                <div>
                    <h2><?php echo htmlspecialchars($product['name']); ?></h2>
                    <p class="hero-price" style="margin-top:0.4rem;">
                        $<?php echo number_format((float)$product['price'], 2); ?>
                    </p>

                    <p class="hero-text">
                        <span class="label">Category:</span>
                        <?php echo htmlspecialchars($product['category']); ?> – 
                        <?php echo htmlspecialchars($product['type']); ?>
                    </p>
                    <p class="hero-text">
                        <span class="label">Location:</span>
                        <?php echo htmlspecialchars($product['location']); ?>
                    </p>
                    <p class="hero-text">
                        <span class="label">Seller:</span>
                        <a href="profile.php?sellerId=<?php echo (int)$product['seller_id']; ?>">
                            <?php echo htmlspecialchars($product['seller_username']); ?>
                        </a>
                    </p>

                    <p style="margin-top:0.8rem;">
                        <?php echo nl2br(htmlspecialchars($product['description'])); ?>
                    </p>

                    <p style="margin-top:0.6rem; font-weight:600;">
                        Rating:
                        <?php if ($avgRating !== null): ?>
                            <?php echo $avgRating; ?> out of 5 (<?php echo $countRatings; ?> reviews)
                        <?php else: ?>
                            No reviews yet.
                        <?php endif; ?>
                    </p>

                    <div class="hero-cta" style="justify-content:flex-start; margin-top:1.4rem;">
                        <!-- button uses JS addToCart helper from common.js -->
                        <button class="btn-primary" id="add-to-cart-btn">
                            Add to Cart
                        </button>
                    </div>
                </div>
            </div>

            <!-- Reviews list -->
            <div style="margin-top:2.2rem;">
                <h3>Reviews</h3>
                <?php if (empty($reviews)): ?>
                    <p>No reviews yet. Be the first to review this product.</p>
                <?php else: ?>
                    <ul style="list-style:none; padding:0; margin-top:0.8rem;">
                        <?php foreach ($reviews as $rev): ?>
                            <li style="padding:0.7rem 0; border-bottom:1px solid #E5E7EB;">
                                <strong><?php echo htmlspecialchars($rev['username']); ?></strong>
                                - Rating: <?php echo (int)$rev['rating']; ?>/5<br>
                                <span style="font-size:0.86rem; color:#6B7280;">
                                    <?php echo htmlspecialchars($rev['created_at']); ?>
                                </span>
                                <p style="margin-top:0.25rem;">
                                    <?php echo nl2br(htmlspecialchars($rev['comment'])); ?>
                                </p>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>

            <!-- Add review form -->
            <div style="margin-top:2rem;">
                <h3>Leave a Review</h3>

                <?php if ($reviewError): ?>
                    <p class="error-message"><?php echo htmlspecialchars($reviewError); ?></p>
                <?php endif; ?>

                <?php if ($reviewSuccess): ?>
                    <p style="color:#15803D; font-size:0.9rem;">
                        <?php echo htmlspecialchars($reviewSuccess); ?>
                    </p>
                <?php endif; ?>

                <?php if (!$currentUserId): ?>
                    <p>You must <a href="login.php">log in</a> to post a review.</p>
                <?php else: ?>
                    <!-- simple review form tied to this product id -->
                    <form method="post" style="max-width:480px; margin-top:0.6rem;">
                        <input type="hidden" name="product_id" value="<?php echo $productId; ?>">
                        <input type="hidden" name="add_review" value="1">

                        <label for="rating">Rating (1–5)</label>
                        <select name="rating" id="rating" required>
                            <option value="">Choose rating</option>
                            <option value="5">5 - Excellent</option>
                            <option value="4">4 - Good</option>
                            <option value="3">3 - Average</option>
                            <option value="2">2 - Poor</option>
                            <option value="1">1 - Bad</option>
                        </select>

                        <label for="comment">Comment</label>
                        <textarea name="comment" id="comment" required></textarea>

                        <button type="submit" class="btn-primary" style="margin-top:0.6rem;">
                            Submit Review
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </section>
    </main>
</div>

<footer>
    <div class="footer-inner">
        <div>© <?php echo date('Y'); ?> Jutta Marketplace</div>
        <div class="footer-links">
            <a href="terms.php">Terms</a>
            <a href="privacy.php">Privacy</a>
            <a href="contact.php">Contact</a>
        </div>
    </div>
</footer>

<script src="js/common.js"></script>
<script>
document.getElementById('add-to-cart-btn').addEventListener('click', function () {
    const pid = <?php echo (int)$productId; ?>;
    if (typeof addToCart === 'function') {
        addToCart(pid);
        alert("Added to cart");
    } else {
        alert("Cart system not loaded.");
    }
});
</script>

</body>
</html>
