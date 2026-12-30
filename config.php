<?php
$host = 'localhost';
$db   = 'jutta_marketplace';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    exit('Database connection failed.');
}

// start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* simple session timeout, user logs out after 5 minutes of no activity */
$timeout = 300; // 5 min in seconds

if (!empty($_SESSION['user_id'])) {

    // check if user was inactive too long
    if (isset($_SESSION['LAST_ACTIVITY'])) {
        if (time() - $_SESSION['LAST_ACTIVITY'] > $timeout) {
            session_unset();
            session_destroy();
            header("Location: login.php?timeout=1");
            exit;
        }
    }

    // update last activity time
    $_SESSION['LAST_ACTIVITY'] = time();
}
?>
