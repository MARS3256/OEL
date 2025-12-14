<?php
// index.php - Entry point, redirects to login or home
require_once __DIR__ . '/auth/session.php';

if (isLoggedIn()) {
    if (isAdmin()) {
        header('Location: /admin/dashboard.php');
    } else {
        header('Location: /user/home.php');
    }
} else {
    header('Location: /auth/login.php');
}
exit;
?>
