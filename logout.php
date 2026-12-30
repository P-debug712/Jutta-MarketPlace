<?php
require 'config.php';

// If user is logged in, record logout
if (isset($_SESSION['user_id'])) {
    $log = $pdo->prepare(
        "INSERT INTO activity_log (user_id, action, details)
         VALUES (?, 'logout', 'User logged out')"
    );
    $log->execute([$_SESSION['user_id']]);
}

// Clear session
$_SESSION = [];
session_unset();
session_destroy();

// Redirect to home page
header('Location: index.php');
exit;
