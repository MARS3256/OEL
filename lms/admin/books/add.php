<?php
// admin/books/add.php - Add new book
require_once __DIR__ . '/../../auth/session.php';
require_once __DIR__ . '/../../database/db.php';
require_once __DIR__ . '/../../utils/ui.php';
require_once __DIR__ . '/../../utils/book.php';
requireAdmin();

$message = '';
$error = '';

// Handle form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $genres = trim($_POST['genres'] ?? '');
    $year = trim($_POST['year'] ?? '');
    
    if ($title && $author) {
        addBook($db, $title, $author, $category, $genres, $year);
        $message = "Book added successfully!";
    } else {
        $error = "Title and Author are required.";
    }
}

$nextId = getNextBookId($db);
renderHead('Add Book');
?>
<body>
<?php renderHeader('Add Book', true); ?>

<main class="container">
    <div class="page-header">
        <h1>Add New Book</h1>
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
            <label>Title *</label>
            <input type="text" name="title" required>
        </div>
        <div class="form-group">
            <label>Author *</label>
            <input type="text" name="author" required>
        </div>
        <div class="form-group">
            <label>Category</label>
            <input type="text" name="category" placeholder="e.g., Fiction, Non-Fiction">
        </div>
        <div class="form-group">
            <label>Genres</label>
            <input type="text" name="genres" placeholder="e.g., Romance, Mystery">
        </div>
        <div class="form-group">
            <label>Year</label>
            <input type="number" name="year" min="1000" max="2030">
        </div>
        <div class="form-actions">
            <button type="submit" class="btn">Add Book</button>
            <a href="manage.php" class="btn">Cancel</a>
        </div>
    </form>
</main>
</body>
</html>
