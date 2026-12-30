<?php
/*
    Group Name: NextGenDevelopers
    Project Chosen: Online Marketplace
    Date: 12/11/2025
    Filename: activity.php
    Purpose: This page shows user activity like logins, logouts and other actions.
*/

require 'auth.php';
// this page should only be visible if user is logged in
require_login();
require 'config.php';

// here we grab current user info from session
$userId   = $_SESSION['user_id'];
$username = $_SESSION['username'] ?? '';

// we load up to 50 recent activity rows for this user
$stmt = $pdo->prepare("
    SELECT action, details, created_at
    FROM activity_log
    WHERE user_id = ?
    ORDER BY created_at DESC
    LIMIT 50
");
$stmt->execute([$userId]);
$events = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Jutta - My Activity</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/jutta.css">
</head>
<body>

<!-- skip link so keyboard users can jump directly to activity section -->
<a href="#main" class="skip-link">Skip to main content</a>

<header>
    <div class="logo">Jutta</div>

    <!-- simple header nav, showing profile name and logout link -->
    <nav aria-label="Main navigation">
        <ul>
            <li><a class="nav-btn-link" href="index.php">Home</a></li>
            <li>
                <a class="nav-btn-link" href="profile.php">
                    My Profile (<?= htmlspecialchars($username) ?>)
                </a>
            </li>
            <li><a class="nav-btn-link" href="logout.php">Logout</a></li>
            <li><a class="nav-btn-link" href="cart.php">Cart</a></li>
        </ul>
    </nav>
</header>

<div class="page-wrapper">
    <main id="main">
        <section class="main-card">
            <h2>My Activity</h2>
            <p style="margin-bottom:1rem;">
                Recent actions for <strong><?= htmlspecialchars($username) ?></strong>.
            </p>

            <?php if (!$events): ?>
                <p>No activity recorded yet.</p>
            <?php else: ?>
                <!-- table lists the recent actions from activity_log -->
                <table class="activity-table" style="width:100%; border-collapse:collapse; margin-top:1rem;">
                    <thead>
                        <tr>
                            <th style="text-align:left; padding:0.4rem;">Time</th>
                            <th style="text-align:left; padding:0.4rem;">Action</th>
                            <th style="text-align:left; padding:0.4rem;">Details</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($events as $row): ?>
                            <tr>
                                <td style="padding:0.4rem;"><?= htmlspecialchars($row['created_at']) ?></td>
                                <td style="padding:0.4rem;"><?= htmlspecialchars($row['action']) ?></td>
                                <td style="padding:0.4rem;"><?= htmlspecialchars($row['details']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>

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

</body>
</html>
