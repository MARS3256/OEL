<?php
// admin/members/edit.php - Edit existing member
require_once __DIR__ . '/../../auth/session.php';
require_once __DIR__ . '/../../database/db.php';
require_once __DIR__ . '/../../utils/ui.php';
require_once __DIR__ . '/../../utils/member.php';
requireAdmin();

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: manage.php');
    exit;
}

$member = getMemberById($db, $id);
if (!$member) {
    header('Location: manage.php');
    exit;
}

$message = '';
$error = '';

// Handle form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $userid = trim($_POST['userid'] ?? '');
    $dept = trim($_POST['dept'] ?? '');
    $password = trim($_POST['password'] ?? '');
    
    if ($name && $userid) {
        if (usernameExists($db, $userid, $id)) {
            $error = "Username already exists.";
        } else {
            updateMember($db, $id, $name, $userid, $dept, $password ?: null);
            $message = "Member updated successfully!";
            $member = getMemberById($db, $id); // Refresh
        }
    } else {
        $error = "Name and Username are required.";
    }
}

renderHead('Edit Member');
?>
<body>
<?php renderHeader('Edit Member', true); ?>

<main class="container">
    <div class="page-header">
        <h1>Edit Member #<?= $id ?></h1>
        <a href="manage.php" class="btn">← Back to List</a>
    </div>
    
    <?php if ($message): ?>
        <div class="alert success"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    
    <form method="POST" class="form-card">
        <div class="form-group">
            <label>ID</label>
            <input type="text" value="<?= $member['id'] ?>" disabled>
        </div>
        <div class="form-group">
            <label>Name *</label>
            <input type="text" name="name" value="<?= htmlspecialchars($member['name']) ?>" required>
        </div>
        <div class="form-group">
            <label>Username *</label>
            <input type="text" name="userid" value="<?= htmlspecialchars($member['userid']) ?>" required>
        </div>
        <div class="form-group">
            <label>New Password (leave blank to keep)</label>
            <input type="password" name="password" placeholder="Enter new password">
        </div>
        <div class="form-group">
            <label>Department</label>
            <input type="text" name="dept" value="<?= htmlspecialchars($member['dept'] ?? '') ?>">
        </div>
        <div class="form-actions">
            <button type="submit" class="btn">Save Changes</button>
            <a href="manage.php" class="btn">Cancel</a>
        </div>
    </form>
</main>
</body>
</html>
