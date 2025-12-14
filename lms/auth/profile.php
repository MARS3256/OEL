<?php
// auth/profile.php - User profile management
require_once __DIR__ . '/session.php';
require_once __DIR__ . '/../database/db.php';
require_once __DIR__ . '/../utils/ui.php';

requireLogin();
$user = getCurrentUser();
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $newUserid = trim($_POST['userid'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    
    if (empty($name) || empty($newUserid)) {
        $error = 'Name and username required';
    } elseif ($newUserid !== $user['userid']) {
        $stmt = $db->prepare("SELECT COUNT(*) FROM users WHERE userid = ? AND id != ?");
        $stmt->execute([$newUserid, $user['id']]);
        if ($stmt->fetchColumn() > 0) $error = 'Username taken';
    }
    
    if (!$error && $password && $password !== $confirmPassword) {
        $error = 'Passwords do not match';
    }
    
    if (!$error) {
        if ($password) {
            $stmt = $db->prepare("UPDATE users SET name = ?, userid = ?, password = ? WHERE id = ?");
            $stmt->execute([$name, $newUserid, password_hash($password, PASSWORD_DEFAULT), $user['id']]);
        } else {
            $stmt = $db->prepare("UPDATE users SET name = ?, userid = ? WHERE id = ?");
            $stmt->execute([$name, $newUserid, $user['id']]);
        }
        $_SESSION['name'] = $name;
        $_SESSION['userid'] = $newUserid;
        $user = getCurrentUser();
        $success = 'Profile updated';
    }
}

$stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user['id']]);
$userData = $stmt->fetch(PDO::FETCH_ASSOC);

renderHead('Profile');
?>
<body>
<?php renderHeader('Profile', isAdmin()); ?>

<main class="container">
    <div class="page-header">
        <h1>Edit Profile</h1>
        <a href="<?= isAdmin() ? '/admin/dashboard.php' : '/user/home.php' ?>" class="btn">← Back</a>
    </div>
    
    <?php if ($error): ?>
        <div class="alert error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>
    
    <form method="POST" class="form-card">
        <div class="form-group">
            <label>Name</label>
            <input type="text" name="name" value="<?= htmlspecialchars($userData['name']) ?>" required>
        </div>
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="userid" value="<?= htmlspecialchars($userData['userid']) ?>" required>
        </div>
        <div class="form-group">
            <label>New Password (optional)</label>
            <input type="password" name="password">
        </div>
        <div class="form-group">
            <label>Confirm Password</label>
            <input type="password" name="confirm_password">
        </div>
        <button type="submit" class="btn">Save</button>
    </form>
</main>
</body>
</html>
