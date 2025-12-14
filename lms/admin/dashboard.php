<?php
// admin/dashboard.php - Admin dashboard
require_once __DIR__ . '/../auth/session.php';
require_once __DIR__ . '/../database/db.php';
require_once __DIR__ . '/../utils/ui.php';

requireAdmin();

// Get stats
$totalBooks = $db->query("SELECT COUNT(*) FROM books")->fetchColumn();
$availableBooks = $db->query("SELECT COUNT(*) FROM books WHERE status = 'available'")->fetchColumn();
$totalMembers = $db->query("SELECT COUNT(*) FROM users WHERE role = 'user'")->fetchColumn();
$pendingRequests = $db->query("SELECT COUNT(*) FROM books WHERE status = 'requested'")->fetchColumn();

renderHead('Admin Dashboard');
?>
<body>
<?php renderHeader('Admin Dashboard', true); ?>

<main class="container">
    <h1>Admin Dashboard</h1>
    
    <div class="stats-grid">
        <div class="stat-card"><div class="stat-value"><?= $totalBooks ?></div><div class="stat-label">Total Books</div></div>
        <div class="stat-card"><div class="stat-value"><?= $availableBooks ?></div><div class="stat-label">Available</div></div>
        <div class="stat-card"><div class="stat-value"><?= $totalMembers ?></div><div class="stat-label">Members</div></div>
        <div class="stat-card"><div class="stat-value"><?= $pendingRequests ?></div><div class="stat-label">Pending</div></div>
    </div>
    
    <div class="menu-grid">
        <a href="books/manage.php" class="menu-card">
            <div class="menu-title">Manage Books</div>
            <div class="menu-desc">Add, edit, remove, list, search books</div>
        </a>
        <a href="members/manage.php" class="menu-card">
            <div class="menu-title">Manage Members</div>
            <div class="menu-desc">Add, edit, remove, list, search members</div>
        </a>
        <a href="issue/manage.php" class="menu-card">
            <div class="menu-title">Issue Books</div>
            <div class="menu-desc">Direct issue, approve requests, return</div>
        </a>
    </div>
</main>
</body>
</html>
