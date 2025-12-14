<?php
// process.php - Handle login/logout

require_once __DIR__ . '/session.php';
require_once __DIR__ . '/../database/db.php';

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: login.php');
    exit;
}

// Handle login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userid = $_POST['userid'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if (empty($userid) || empty($password)) {
        header('Location: login.php?error=Please fill all fields');
        exit;
    }
    
    // Find user
    $stmt = $db->prepare("SELECT * FROM users WHERE userid = ?");
    $stmt->execute([$userid]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user && $password === $user['password']) {
        // Set session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['userid'] = $user['userid'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['role'] = $user['role'];
        
        // Redirect based on role
        if ($user['role'] === 'admin') {
            header('Location: /admin/dashboard.php');
        } else {
            header('Location: /user/home.php');
        }
        exit;
    } else {
        header('Location: login.php?error=Invalid username or password');
        exit;
    }
}

header('Location: login.php');
?>
