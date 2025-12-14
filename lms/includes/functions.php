<?php
// functions.php - Shared helper functions

// Render page header with nav
function renderHeader($title, $user, $isAdmin = false) {
    $homeLink = $isAdmin ? '/admin/dashboard.php' : '/user/home.php';
    ?>
    <header class="header">
        <div class="header-left">
            <a href="<?php echo $homeLink; ?>" class="logo">Library Management System</a>
        </div>
        <div class="header-right">
            <a href="/auth/profile.php" class="username"><?php echo htmlspecialchars($user['name']); ?></a>
            <a href="/auth/process.php?logout=1" class="btn btn-small">Logout</a>
        </div>
    </header>
    <?php
}

// Render page head (doctype, meta, css)
function renderHead($pageTitle) {
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php echo htmlspecialchars($pageTitle); ?> - Library</title>
        <link rel="stylesheet" href="/style.css">
    </head>
    <body>
    <?php
}

// Render page footer
function renderFooter() {
    ?>
    </body>
    </html>
    <?php
}

// Get grouped books (for listing) - returns one entry per title with counts
function getGroupedBooks($db, $where = [], $params = []) {
    $whereClause = $where ? "WHERE " . implode(" AND ", $where) : "";
    
    $sql = "SELECT 
                title, author, category, genres, year,
                MIN(id) as id,
                COUNT(*) as total_count,
                SUM(CASE WHEN status = 'available' THEN 1 ELSE 0 END) as available_count
            FROM books 
            $whereClause
            GROUP BY title, author
            ORDER BY title";
    
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Get filter options (authors, categories, years)
function getFilterOptions($db) {
    return [
        'authors' => $db->query("SELECT DISTINCT author FROM books ORDER BY author")->fetchAll(PDO::FETCH_COLUMN),
        'categories' => $db->query("SELECT DISTINCT category FROM books WHERE category IS NOT NULL ORDER BY category")->fetchAll(PDO::FETCH_COLUMN),
        'years' => $db->query("SELECT DISTINCT year FROM books ORDER BY year DESC")->fetchAll(PDO::FETCH_COLUMN)
    ];
}

// Check if user has already requested this book (by title)
function userHasRequestedBook($db, $title, $userId) {
    $stmt = $db->prepare("SELECT COUNT(*) FROM books WHERE title = ? AND member_id = ? AND status IN ('requested', 'borrowed')");
    $stmt->execute([$title, $userId]);
    return $stmt->fetchColumn() > 0;
}

// Get first available book ID by title
function getFirstAvailableBookId($db, $title) {
    $stmt = $db->prepare("SELECT id FROM books WHERE title = ? AND status = 'available' LIMIT 1");
    $stmt->execute([$title]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result ? $result['id'] : null;
}

// Get user's requested book ID by title (for cancel)
function getUserRequestedBookId($db, $title, $userId) {
    $stmt = $db->prepare("SELECT id FROM books WHERE title = ? AND member_id = ? AND status = 'requested' LIMIT 1");
    $stmt->execute([$title, $userId]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result ? $result['id'] : null;
}
?>
