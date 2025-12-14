<?php
// admin/members/add.php - Add new member
require_once __DIR__ . '/../../auth/session.php';
require_once __DIR__ . '/../../database/db.php';
require_once __DIR__ . '/../../utils/ui.php';
require_once __DIR__ . '/../../utils/member.php';
requireAdmin();

$message = '';
$error = '';

// Handle form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $userid = trim($_POST['userid'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $dept = trim($_POST['dept'] ?? '');
    
    if ($name && $userid && $password) {
        if (usernameExists($db, $userid)) {
            $error = "Username already exists.";
        } else {
            addMember($db, $name, $userid, $password, $dept);
            $message = "Member added successfully!";
        }
    } else {
        $error = "Name, Username and Password are required.";
    }
}

$nextId = getNextMemberId($db);
renderHead('Add Member');
?>
<body>
<?php renderHeader('Add Member', true); ?>

<main class="container">
    <div class="page-header">
        <h1>Add New Member</h1>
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
            <label>ID (Auto)</label>
            <input type="text" value="<?= $nextId ?>" disabled>
        </div>
        <div class="form-group">
            <label>Name *</label>
            <input type="text" name="name" required>
        </div>
        <div class="form-group">
            <label>Username *</label>
            <input type="text" name="userid" required>
        </div>
        <div class="form-group">
            <label>Password *</label>
            <input type="password" name="password" required>
        </div>
        <div class="form-group">
            <label>Department</label>
            <input type="text" name="dept" placeholder="e.g., Computer Science">
        </div>
        <div class="form-actions">
            <button type="submit" class="btn">Add Member</button>
            <a href="manage.php" class="btn">Cancel</a>
        </div>
    </form>
</main>
</body>
</html>
