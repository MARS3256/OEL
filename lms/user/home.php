<?php
// user/home.php - User home page with search, filters, grouped book grid
require_once __DIR__ . '/../auth/session.php';
require_once __DIR__ . '/../database/db.php';
require_once __DIR__ . '/../utils/ui.php';
require_once __DIR__ . '/../utils/book.php';

requireLogin();
if (isAdmin()) {
    header('Location: /admin/dashboard.php');
    exit;
}

// Get filter params
$search = $_GET['search'] ?? '';
$filterAuthor = $_GET['author'] ?? '';
$filterCategory = $_GET['category'] ?? '';
$filterYear = $_GET['year'] ?? '';

// Build query conditions
$where = [];
$params = [];

if ($search) {
    $where[] = "(title LIKE ? OR author LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}
if ($filterAuthor) {
    $where[] = "author = ?";
    $params[] = $filterAuthor;
}
if ($filterCategory) {
    $where[] = "category = ?";
    $params[] = $filterCategory;
}
if ($filterYear) {
    $where[] = "year = ?";
    $params[] = $filterYear;
}

// Get grouped books
$books = getGroupedBooks($db, $where, $params);
$filters = getFilterOptions($db);

renderHead('Home');
?>
<body>
<?php renderHeader('Home', false); ?>

<main class="container">
    <!-- Search and Filters -->
    <form method="GET" class="filter-form" id="filterForm">
        <input type="text" name="search" placeholder="Search by title or author..." value="<?= htmlspecialchars($search) ?>">
        <select name="author" onchange="this.form.submit()">
            <option value="">All Authors</option>
            <?php foreach ($filters['authors'] as $author): ?>
                <option value="<?= htmlspecialchars($author) ?>" <?= $filterAuthor === $author ? 'selected' : '' ?>><?= htmlspecialchars($author) ?></option>
            <?php endforeach; ?>
        </select>
        <select name="category" onchange="this.form.submit()">
            <option value="">All Categories</option>
            <?php foreach ($filters['categories'] as $cat): ?>
                <option value="<?= htmlspecialchars($cat) ?>" <?= $filterCategory === $cat ? 'selected' : '' ?>><?= htmlspecialchars($cat) ?></option>
            <?php endforeach; ?>
        </select>
        <select name="year" onchange="this.form.submit()">
            <option value="">All Years</option>
            <?php foreach ($filters['years'] as $year): ?>
                <option value="<?= $year ?>" <?= $filterYear == $year ? 'selected' : '' ?>><?= $year ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn">Search</button>
    </form>
    
    <!-- All Books -->
    <h2>All Books (<?= count($books) ?>)</h2>
    <div class="book-grid">
        <?php foreach ($books as $book): ?>
            <a href="book.php?title=<?= urlencode($book['title']) ?>" class="book-card">
                <div class="book-title"><?= htmlspecialchars($book['title']) ?></div>
                <div class="book-author"><?= htmlspecialchars($book['author']) ?></div>
                <div class="book-meta"><?= htmlspecialchars($book['category']) ?> - <?= $book['year'] ?></div>
                <?php if ($book['available_count'] > 0): ?>
                    <span class="status available"><?= $book['available_count'] ?> Available</span>
                <?php else: ?>
                    <span class="status borrowed">Unavailable</span>
                <?php endif; ?>
            </a>
        <?php endforeach; ?>
    </div>
</main>
</body>
</html>
