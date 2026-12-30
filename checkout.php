<?php
/*
    Group Name: NextGenDevelopers
    Project Chosen: Online Marketplace
    Date: 12/11/2025
    Filename: checkout.php
    Purpose: This page handles checkout form and creates order in database.
*/

require 'config.php';

// here We check login state so we know who is buying
$isLoggedIn = !empty($_SESSION['user_id']);
$username   = $isLoggedIn ? ($_SESSION['username'] ?? '') : '';
$userRole   = $isLoggedIn ? ($_SESSION['user_role'] ?? '') : '';

$orderError = '';
$orderTotal = 0.00;

// When user submits checkout form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // The user must be logged in to place order
    if (!$isLoggedIn) {
        $orderError = 'You must be logged in to place an order.';
    } else {

        $cartJson = $_POST['cart_data'] ?? '';
        if ($cartJson === '') {
            $orderError = 'Cart data is missing.';
        } else {

            $items = json_decode($cartJson, true);
            if (!is_array($items) || empty($items)) {
                $orderError = 'Cart is empty or invalid.';
            } else {

                // Collectproduct ids from cart for price check
                $productIds = array_column($items, 'product_id');
                $productIds = array_map('intval', $productIds);
                $productIds = array_unique($productIds);

                if (!$productIds) {
                    $orderError = 'No valid items found in the cart.';
                } else {
                    // here we always trust DB price instead of client side price
                    $placeholders = implode(',', array_fill(0, count($productIds), '?'));
                    $stmt = $pdo->prepare("SELECT id, price FROM products WHERE id IN ($placeholders)");
                    $stmt->execute($productIds);

                    $priceMap = [];
                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        $priceMap[(int)$row['id']] = (float)$row['price'];
                    }

                    $lineItems  = [];
                    $orderTotal = 0.0;

                    foreach ($items as $it) {
                        $pid = (int)($it['product_id'] ?? 0);
                        $qty = (int)($it['quantity'] ?? 0);

                        if ($pid <= 0 || $qty <= 0 || !isset($priceMap[$pid])) {
                            continue;
                        }

                        $priceEach   = $priceMap[$pid];
                        $orderTotal += $priceEach * $qty;

                        $lineItems[] = [
                            'product_id' => $pid,
                            'quantity'   => $qty,
                            'price_each' => $priceEach
                        ];
                    }

                    if (!$lineItems) {
                        $orderError = 'No valid line items to place an order.';
                    } else {
                        try {
                            $pdo->beginTransaction();

                            // saving one row in orders table
                            $orderStmt = $pdo->prepare("
                                INSERT INTO orders (buyer_id, total_amount, status, created_at)
                                VALUES (?, ?, 'paid', NOW())
                            ");
                            $orderStmt->execute([$_SESSION['user_id'], $orderTotal]);
                            $orderId = $pdo->lastInsertId();

                            // saving each cart item into order_items table
                            $itemStmt = $pdo->prepare("
                                INSERT INTO order_items (order_id, product_id, quantity, price_each)
                                VALUES (?, ?, ?, ?)
                            ");

                            foreach ($lineItems as $li) {
                                $itemStmt->execute([
                                    $orderId,
                                    $li['product_id'],
                                    $li['quantity'],
                                    $li['price_each']
                                ]);
                            }

                            // log order activity for this user
                            $log = $pdo->prepare("
                                INSERT INTO activity_log (user_id, action, details)
                                VALUES (?, 'order', CONCAT('Order #', ?, ' placed'))
                            ");
                            $log->execute([$_SESSION['user_id'], $orderId]);

                            $pdo->commit();

                            // after success we send user to receipt
                            header("Location: receipt.php?order_id=" . $orderId);
                            exit;

                        } catch (Exception $e) {
                            $pdo->rollBack();
                            $orderError = 'There was a problem completing your order. Please try again.';
                        }
                    }
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Checkout - Jutta</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/jutta.css">
</head>
<body>

<!-- skipping link so keyboard users can go straight to checkout form -->
<a href="#main" class="skip-link">Skip to main content</a>

<header>
    <div class="logo">Jutta</div>
    <nav aria-label="Main navigation">
        <ul>
            <li><a class="nav-btn-link" href="index.php">Home</a></li>
            <li><a class="nav-btn-link" href="cart.php">Cart</a></li>
        </ul>
    </nav>
</header>

<div class="page-wrapper" style="display:flex; justify-content:center;">
    <main id="main">

        <section class="auth-card">
            <h1 class="auth-title">Checkout</h1>
            <h2 class="auth-sub" style="margin-bottom: 1rem;">Complete Your Order</h2>

            <?php if ($orderError): ?>
                <p class="error-message" style="margin-bottom:1rem;">
                    <?= htmlspecialchars($orderError) ?>
                </p>
            <?php endif; ?>

            <!-- This shows a simple summary of items and total before paying -->
            <h3 style="text-align:left;">Order Summary</h3>
            <ul id="checkout-items" style="text-align:left; margin-bottom:0.5rem;"></ul>
            <p id="checkout-total" style="font-size:1.1rem; font-weight:600; text-align:left;"></p>

            <!-- Checkout form -->
            <form id="checkoutForm" class="auth-form" method="post" action="checkout.php">

                <!-- hidden fields to send cart info to PHP -->
                <input type="hidden" id="cart-data" name="cart_data">
                <input type="hidden" id="cart-total" name="cart_total">

                <h3 style="text-align:left;">Billing Details</h3>

                <input type="text" id="chk-name" placeholder="Full Name *" required minlength="3">
                <input type="email" id="chk-email" placeholder="Email *" required>
                <input type="text" id="chk-phone" placeholder="Phone Number *" required minlength="10">
                <textarea id="chk-address" placeholder="Address *" required minlength="10"></textarea>

                <h3 style="text-align:left;">Payment Details</h3>

                <input type="text" id="chk-card" placeholder="Card Number *" required minlength="16">
                <input type="text" id="chk-exp" placeholder="Expiry (MM/YY) *" required minlength="4">
                <input type="password" id="chk-cvv" placeholder="CVV *" required minlength="3">

                <button type="submit" class="btn-primary" style="margin-top:1rem;">
                    PAY NOW
                </button>
            </form>

        </section>

    </main>
</div>

<!-- This is Shared JS -->
<script src="js/common.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", () => {

        const itemsListEl   = document.getElementById("checkout-items");
        const cartDataField = document.getElementById("cart-data");
        const cartTotalField = document.getElementById("cart-total");

        let total = 0;
        const orderItems = [];

        // building order summary from state.cart and state.products on client side
        state.cart.forEach(item => {
            const p = state.products.find(prod => prod.id === item.productId);
            if (p) {
                const lineTotal = p.price * item.qty;
                total += lineTotal;

                const li = document.createElement("li");
                li.textContent = `${p.name} (x${item.qty}) - $${p.price} each = $${lineTotal.toFixed(2)}`;
                itemsListEl.appendChild(li);

                orderItems.push({
                    product_id: p.id,
                    quantity: item.qty,
                    price_each: p.price
                });
            }
        });

        document.getElementById("checkout-total").textContent =
            "Total Amount: $" + total.toFixed(2);

        // sending data to PHP   using hidden inputs
        cartDataField.value  = JSON.stringify(orderItems);
        cartTotalField.value = total.toFixed(2);

        // simple front -end validation before sending to PHP
        document.getElementById("checkoutForm").addEventListener("submit", e => {

            const name    = document.getElementById("chk-name").value.trim();
            const email   = document.getElementById("chk-email").value.trim();
            const phone   = document.getElementById("chk-phone").value.trim();
            const address = document.getElementById("chk-address").value.trim();
            const card    = document.getElementById("chk-card").value.trim();
            const exp     = document.getElementById("chk-exp").value.trim();
            const cvv     = document.getElementById("chk-cvv").value.trim();

            if (!name || !email || !phone || !address || !card || !exp || !cvv) {
                alert("Please fill all fields correctly.");
                e.preventDefault();
                return;
            }

            if (orderItems.length === 0) {
                alert("Your cart is empty.");
                e.preventDefault();
                return;
            }

            // storing simple receipt info in localStorage for receipt.php
            const receipt = {
                name,
                email,
                phone,
                address,
                cardLast4: card.slice(-4),
                total: total.toFixed(2)
            };
            localStorage.setItem("jutta_receipt", JSON.stringify(receipt));

            // we  are letting  the form to get  submit normally so PHP can create order
        });

    });
</script>

</body>
</html>
 