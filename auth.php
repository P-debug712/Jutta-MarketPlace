<?php
require_once 'config.php';

function require_login() {
    if (empty($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }
}

function require_role($role) {
    require_login();
    if (empty($_SESSION['user_role']) || $_SESSION['user_role'] !== $role) {
        // no permission → send to home
        header('Location: index.html');
        exit;
    }
}
