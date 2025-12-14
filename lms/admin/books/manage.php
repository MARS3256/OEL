<?php
// admin/books/manage.php - Book list with filters
require_once __DIR__ . '/../../auth/session.php';
require_once __DIR__ . '/../../database/db.php';
require_once __DIR__ . '/../../utils/ui.php';
require_once __DIR__ . '/../../utils/book.php';
requireAdmin();

$message = $_GET['msg'] ?? '';

// Handle delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
    $id = intval($_POST['id'] ?? 0);
    if ($id && deleteBook($db, $id)) {
        header("Location: manage.php?msg=Book deleted");
        exit;
    }
}

// Get filters
$search = $_GET['search'] ?? '';
$filterAuthor = $_GET['author'] ?? '';
$filterCategory = $_GET['category'] ?? '';
$filterYear = $_GET['year'] ?? '';
$filterStatus = $_GET['status'] ?? '';

// Build query
$where = [];
$params = [];
if ($search) { $where[] = "(title LIKE ? OR author LIKE ?)"; $params[] = "%$search%"; $params[] = "%$search%"; }
if ($filterAuthor) { $where[] = "author = ?"; $params[] = $filterAuthor; }
if ($filterCategory) { $where[] = "category = ?"; $params[] = $filterCategory; }
if ($filterYear) { $where[] = "year = ?"; $params[] = $filterYear; }
if ($filterStatus) { $where[] = "status = ?"; $params[] = $filterStatus; }

$books = getAllBooks($db, $where, $params);
$filters = getFilterOptions($db);

renderHead('Manage Books');
?>
<body>
<?php renderHeader('Manage Books', true); ?>

<main class="container">
    <div class="page-header">
        <h1>Manage Books (<?= count($books) ?>)</h1>
        <a href="add.php" class="btn">+ Add Book</a>
    </div>
    
    <?php if ($message): ?>
        <div class="alert success"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>
    
    <!-- Search and Filters -->
    <form method="GET" class="filter-form">
        <input type="text" name="search" placeholder="Search title or author..." value="<?= htmlspecialchars($search) ?>">
        <select name="author" onchange="this.form.submit()">
            <option value="">All Authors</option>
            <?php foreach ($filters['authors'] as $a): ?>
                <option value="<?= htmlspecialchars($a) ?>" <?= $filterAuthor === $a ? 'selected' : '' ?>><?= htmlspecialchars($a) ?></option>
            <?php endforeach; ?>
        </select>
        <select name="category" onchange="this.form.submit()">
            <option value="">All Categories</option>
            <?php foreach ($filters['categories'] as $c): ?>
                <option value="<?= htmlspecialchars($c) ?>" <?= $filterCategory === $c ? 'selected' : '' ?>><?= htmlspecialchars($c) ?></option>
            <?php endforeach; ?>
        </select>
        <select name="year" onchange="this.form.submit()">
            <option value="">All Years</option>
            <?php foreach ($filters['years'] as $y): ?>
                <option value="<?= $y ?>" <?= $filterYear == $y ? 'selected' : '' ?>><?= $y ?></option>
            <?php endforeach; ?>
        </select>
        <select name="status" onchange="this.form.submit()">
            <option value="">All Status</option>
            <option value="available" <?= $filterStatus === 'available' ? 'selected' : '' ?>>Available</option>
            <option value="requested" <?= $filterStatus === 'requested' ? 'selected' : '' ?>>Requested</option>
            <option value="borrowed" <?= $filterStatus === 'borrowed' ? 'selected' : '' ?>>Borrowed</option>
        </select>
        <button type="submit" class="btn">Search</button>
    </form>
    
    <!-- Books Table -->
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Category</th>
                    <th>Genres</th>
                    <th>Year</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($books as $book): ?>
                <tr>
                    <td><?= $book['id'] ?></td>
                    <td><?= htmlspecialchars($book['title']) ?></td>
                    <td><?= htmlspecialchars($book['author']) ?></td>
                    <td><?= htmlspecialchars($book['category']) ?></td>
                    <td><?= htmlspecialchars($book['genres']) ?></td>
                    <td><?= $book['year'] ?></td>
                    <td><span class="status <?= $book['status'] ?>"><?= ucfirst($book['status']) ?></span></td>
                    <td class="actions">
                        <a href="edit.php?id=<?= $book['id'] ?>" class="btn small">Edit</a>
                        <form method="POST" style="display:inline" onsubmit="return confirm('Delete book #<?= $book['id'] ?>?')">
                            <input type="hidden" name="delete" value="1">
                            <input type="hidden" name="id" value="<?= $book['id'] ?>">
                            <button type="submit" class="btn small red">Delete</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($books)): ?>
                <tr><td colspan="8" class="empty">No books found</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>
</body>
</html>
