<?php
// admin/members/manage.php - Member list with filters
require_once __DIR__ . '/../../auth/session.php';
require_once __DIR__ . '/../../database/db.php';
require_once __DIR__ . '/../../utils/ui.php';
require_once __DIR__ . '/../../utils/member.php';
requireAdmin();

$message = $_GET['msg'] ?? '';

// Handle delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
    $id = intval($_POST['id'] ?? 0);
    if ($id && deleteMember($db, $id)) {
        header("Location: manage.php?msg=Member deleted");
        exit;
    }
}

// Get filters
$search = $_GET['search'] ?? '';
$filterDept = $_GET['dept'] ?? '';

// Build query
$where = [];
$params = [];
if ($search) { $where[] = "(name LIKE ? OR userid LIKE ?)"; $params[] = "%$search%"; $params[] = "%$search%"; }
if ($filterDept) { $where[] = "dept = ?"; $params[] = $filterDept; }

$members = getAllMembers($db, $where, $params);
$depts = getDepartments($db);

renderHead('Manage Members');
?>
<body>
<?php renderHeader('Manage Members', true); ?>

<main class="container">
    <div class="page-header">
        <h1>Manage Members (<?= count($members) ?>)</h1>
        <a href="add.php" class="btn">+ Add Member</a>
    </div>
    
    <?php if ($message): ?>
        <div class="alert success"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>
    
    <!-- Search and Filters -->
    <form method="GET" class="filter-form">
        <input type="text" name="search" placeholder="Search name or username..." value="<?= htmlspecialchars($search) ?>">
        <select name="dept" onchange="this.form.submit()">
            <option value="">All Departments</option>
            <?php foreach ($depts as $d): ?>
                <option value="<?= htmlspecialchars($d) ?>" <?= $filterDept === $d ? 'selected' : '' ?>><?= htmlspecialchars($d) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn">Search</button>
    </form>
    
    <!-- Members Table -->
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Username</th>
                    <th>Department</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($members as $m): ?>
                <tr>
                    <td><?= $m['id'] ?></td>
                    <td><?= htmlspecialchars($m['name']) ?></td>
                    <td><?= htmlspecialchars($m['userid']) ?></td>
                    <td><?= htmlspecialchars($m['dept'] ?? '-') ?></td>
                    <td class="actions">
                        <a href="edit.php?id=<?= $m['id'] ?>" class="btn small">Edit</a>
                        <form method="POST" style="display:inline" onsubmit="return confirm('Delete member #<?= $m['id'] ?>?')">
                            <input type="hidden" name="delete" value="1">
                            <input type="hidden" name="id" value="<?= $m['id'] ?>">
                            <button type="submit" class="btn small red">Delete</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($members)): ?>
                <tr><td colspan="5" class="empty">No members found</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>
</body>
</html>
