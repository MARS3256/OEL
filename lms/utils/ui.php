<?php
// utils/ui.php - UI rendering functions
require_once __DIR__ . '/../auth/session.php';

function renderHead($pageTitle) {
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?= htmlspecialchars($pageTitle) ?> - Library</title>
        <link rel="stylesheet" href="/style.css">
    </head>
    <?php
}

function renderHeader($title, $isAdmin = false) {
    $user = getCurrentUser();
    $homeLink = $isAdmin ? '/admin/dashboard.php' : '/user/home.php';
    $userName = $user ? ($user['name'] ?? 'User') : 'Guest';
    ?>
    <header class="header">
        <div class="header-left">
            <a href="<?= $homeLink ?>" class="logo">Library Management System</a>
        </div>
        <div class="header-right">
            <a href="/auth/profile.php" class="username"><?= htmlspecialchars($userName) ?></a>
            <a href="/auth/process.php?logout=1" class="btn btn-small">Logout</a>
        </div>
    </header>
    <?php
}

function renderFooter() {
    ?>
    </body>
    </html>
    <?php
}

// Render search and filter section
function renderFilters($filters, $search = '', $filterAuthor = '', $filterCategory = '', $filterYear = '', $filterStatus = '', $showStatus = false) {
    ?>
    <form method="GET" class="search-section" id="filterForm">
        <div class="search-form">
            <input type="text" name="search" placeholder="Search..." value="<?php echo htmlspecialchars($search); ?>" class="search-input">
            <button type="submit" class="btn">Search</button>
        </div>
        <div class="filters">
            <select name="author" onchange="this.form.submit()">
                <option value="">All Authors</option>
                <?php foreach ($filters['authors'] as $a): ?>
                    <option value="<?php echo htmlspecialchars($a); ?>" <?php echo $filterAuthor === $a ? 'selected' : ''; ?>><?php echo htmlspecialchars($a); ?></option>
                <?php endforeach; ?>
            </select>
            <select name="category" onchange="this.form.submit()">
                <option value="">All Categories</option>
                <?php foreach ($filters['categories'] as $c): ?>
                    <option value="<?php echo htmlspecialchars($c); ?>" <?php echo $filterCategory === $c ? 'selected' : ''; ?>><?php echo htmlspecialchars($c); ?></option>
                <?php endforeach; ?>
            </select>
            <select name="year" onchange="this.form.submit()">
                <option value="">All Years</option>
                <?php foreach ($filters['years'] as $y): ?>
                    <option value="<?php echo $y; ?>" <?php echo $filterYear == $y ? 'selected' : ''; ?>><?php echo $y; ?></option>
                <?php endforeach; ?>
            </select>
            <?php if ($showStatus): ?>
            <select name="status" onchange="this.form.submit()">
                <option value="">All Status</option>
                <option value="available" <?php echo $filterStatus === 'available' ? 'selected' : ''; ?>>Available</option>
                <option value="requested" <?php echo $filterStatus === 'requested' ? 'selected' : ''; ?>>Requested</option>
                <option value="borrowed" <?php echo $filterStatus === 'borrowed' ? 'selected' : ''; ?>>Borrowed</option>
            </select>
            <?php endif; ?>
        </div>
    </form>
    <?php
}
?>
