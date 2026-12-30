<?php
/*
    Group Name: NextGenDevelopers
    Project Chosen: Online Marketplace
    Date: 12/11/2025
    Filename: receipt.php
    Purpose: This page shows a simple receipt after checkout. Only the buyer who made order can see it.
*/

require 'config.php';

$isLoggedIn = !empty($_SESSION['user_id']);
$userId     = $isLoggedIn ? $_SESSION['user_id'] : null;

// here we grab order id from url like receipt.php?order_id=5
$orderId = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;
$order   = null;
$items   = [];

if ($orderId && $userId) {
    // make sure this order actually belongs to the logged in user
    $stmt = $pdo->prepare("
        SELECT o.id, o.total_amount, o.status, o.created_at, u.username, u.email
        FROM orders o
        JOIN users u ON o.buyer_id = u.id
        WHERE o.id = ? AND o.buyer_id = ?
        LIMIT 1
    ");
    $stmt->execute([$orderId, $userId]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($order) {
        // now we pull all line items for this order
        $itemStmt = $pdo->prepare("
            SELECT oi.quantity, oi.price_each, p.name
            FROM order_items oi
            JOIN products p ON oi.product_id = p.id
            WHERE oi.order_id = ?
        ");
        $itemStmt->execute([$orderId]);
        $items = $itemStmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Receipt - Jutta</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/jutta.css">

    <!-- small layout tweak only for this receipt table -->
    <style>
        .receipt-table {
            width: 100%;
            border-collapse: collapse;
            margin: 0.75rem 0 1.25rem;
        }
        .receipt-table th,
        .receipt-table td {
            padding: 0.35rem 0.75rem;
            font-size: 0.95rem;
        }
        .receipt-table th {
            text-align: left;
            font-weight: 600;
        }
        .receipt-table td:nth-child(2) { /* Qty */
            text-align: center;
            width: 60px;
        }
        .receipt-table td:nth-child(3),
        .receipt-table td:nth-child(4) { /* prices */
            text-align: right;
            white-space: nowrap;
        }
    </style>
</head>
<body>

<header>
    <div class="logo">Jutta</div>
</header>

<div class="page-wrapper">
    <main>
        <section class="main-card">

            <h2>Payment Receipt</h2>

            <?php if (!$isLoggedIn): ?>
                <p class="error-message">You must be logged in to view this receipt.</p>

            <?php elseif (!$order): ?>
                <p class="error-message">Order not found.</p>

            <?php else: ?>

                <p style="color:#2e7d32; font-weight:600;">
                    Thank you! Your order has been placed successfully.
                </p>

                <p>
                    <strong>Order #:</strong> <?= htmlspecialchars($order['id']) ?><br>
                    <strong>Status:</strong> <?= htmlspecialchars(ucfirst($order['status'])) ?><br>
                    <strong>Date:</strong> <?= htmlspecialchars($order['created_at']) ?><br>
                    <strong>Total Paid:</strong> $<?= htmlspecialchars(number_format($order['total_amount'], 2)) ?><br>
                    <strong>Account:</strong> <?= htmlspecialchars($order['username']) ?>
                    (<?= htmlspecialchars($order['email']) ?>)
                </p>

                <h3>Items</h3>
                <table class="receipt-table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Qty</th>
                            <th>Price Each</th>
                            <th>Line Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $it): ?>
                            <tr>
                                <td><?= htmlspecialchars($it['name']) ?></td>
                                <td><?= (int)$it['quantity'] ?></td>
                                <td>$<?= number_format($it['price_each'], 2) ?></td>
                                <td>$<?= number_format($it['price_each'] * $it['quantity'], 2) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <!-- this extra paragraph will be filled from localStorage to show billing info -->
                <p id="extra-billing" style="margin-top:0.5rem; font-size:0.95rem;"></p>

                <button class="btn-primary" onclick="window.print()">Print Receipt</button>
                <br><br>
                <button class="btn-primary" onclick="window.location.href='index.php'">Back to Home</button>

            <?php endif; ?>

        </section>
    </main>
</div>

<script>
    // here we read the simple receipt object from localStorage just for display
    document.addEventListener("DOMContentLoaded", () => {
        const p = document.getElementById("extra-billing");
        if (!p) return;

        const raw = localStorage.getItem("jutta_receipt");
        if (!raw) return;

        try {
            const data = JSON.parse(raw);
            p.innerHTML = `
                <strong>Name:</strong> ${data.name || ""}<br>
                <strong>Email:</strong> ${data.email || ""}<br>
                <strong>Phone:</strong> ${data.phone || ""}<br>
                <strong>Address:</strong> ${data.address || ""}<br><br>
                <strong>Card Used:</strong> **** **** **** ${data.cardLast4 || ""}<br>
            `;
        } catch (e) {
            // if parse fails we just skip extra info
        }

        // after receipt is shown we clear cart on client side
        if (typeof state !== "undefined") {
            state.cart = [];
            saveState(state);
        }
    });
</script>

</body>
</html>
