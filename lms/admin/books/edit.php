<?php
// admin/books/edit.php - Edit existing book
require_once __DIR__ . '/../../auth/session.php';
require_once __DIR__ . '/../../database/db.php';
require_once __DIR__ . '/../../utils/ui.php';
require_once __DIR__ . '/../../utils/book.php';
requireAdmin();

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: manage.php');
    exit;
}

$book = getBookById($db, $id);
if (!$book) {
    header('Location: manage.php');
    exit;
}

$message = '';
$error = '';

// Handle form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $genres = trim($_POST['genres'] ?? '');
    $year = trim($_POST['year'] ?? '');
    $status = $_POST['status'] ?? $book['status'];
    
    if ($title && $author) {
        updateBook($db, $id, $title, $author, $category, $genres, $year, $status);
        $message = "Book updated successfully!";
        $book = getBookById($db, $id); // Refresh
    } else {
        $error = "Title and Author are required.";
    }
}

renderHead('Edit Book');
?>
<body>
<?php renderHeader('Edit Book', true); ?>

<main class="container">
    <div class="page-header">
        <h1>Edit Book #<?= $id ?></h1>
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
            <input type="text" value="<?= $book['id'] ?>" disabled>
        </div>
        <div class="form-group">
            <label>Title *</label>
            <input type="text" name="title" value="<?= htmlspecialchars($book['title']) ?>" required>
        </div>
        <div class="form-group">
            <label>Author *</label>
            <input type="text" name="author" value="<?= htmlspecialchars($book['author']) ?>" required>
        </div>
        <div class="form-group">
            <label>Category</label>
            <input type="text" name="category" value="<?= htmlspecialchars($book['category'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label>Genres</label>
            <input type="text" name="genres" value="<?= htmlspecialchars($book['genres'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label>Year</label>
            <input type="number" name="year" value="<?= htmlspecialchars($book['year'] ?? '') ?>" min="1000" max="2030">
        </div>
        <div class="form-group">
            <label>Status</label>
            <select name="status">
                <option value="available" <?= $book['status'] === 'available' ? 'selected' : '' ?>>Available</option>
                <option value="requested" <?= $book['status'] === 'requested' ? 'selected' : '' ?>>Requested</option>
                <option value="borrowed" <?= $book['status'] === 'borrowed' ? 'selected' : '' ?>>Borrowed</option>
            </select>
        </div>
        <?php if ($book['member_id']): ?>
        <div class="form-group">
            <label>Member ID</label>
            <input type="text" value="<?= $book['member_id'] ?>" disabled>
        </div>
        <?php endif; ?>
        <div class="form-actions">
            <button type="submit" class="btn">Save Changes</button>
            <a href="manage.php" class="btn">Cancel</a>
        </div>
    </form>
</main>
</body>
</html>
