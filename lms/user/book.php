<?php
// user/book.php - Book details page with request/cancel
require_once __DIR__ . '/../auth/session.php';
require_once __DIR__ . '/../database/db.php';
require_once __DIR__ . '/../utils/ui.php';
require_once __DIR__ . '/../utils/book.php';

requireLogin();
$user = getCurrentUser();

// Get book by title (grouped view)
$title = $_GET['title'] ?? '';
if (!$title) {
    header('Location: home.php');
    exit;
}

// Get book info (grouped)
$stmt = $db->prepare("SELECT title, author, category, genres, year,
                      COUNT(*) as total_count,
                      SUM(CASE WHEN status = 'available' THEN 1 ELSE 0 END) as available_count
                      FROM books WHERE title = ? GROUP BY title, author");
$stmt->execute([$title]);
$book = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$book) {
    header('Location: home.php');
    exit;
}

// Check if user already requested/borrowed this book
$hasRequested = userHasRequestedBook($db, $title, $user['id']);
$message = '';

// Handle request/cancel actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['request']) && !$hasRequested) {
        $availableId = getFirstAvailableBookId($db, $title);
        if ($availableId) {
            $stmt = $db->prepare("UPDATE books SET status = 'requested', member_id = ? WHERE id = ?");
            $stmt->execute([$user['id'], $availableId]);
            $message = 'Book requested successfully!';
            $hasRequested = true;
            $book['available_count']--;
        } else {
            $message = 'No copies available';
        }
    } elseif (isset($_POST['cancel']) && $hasRequested) {
        $requestedId = getUserRequestedBookId($db, $title, $user['id']);
        if ($requestedId) {
            $stmt = $db->prepare("UPDATE books SET status = 'available', member_id = NULL WHERE id = ?");
            $stmt->execute([$requestedId]);
            $message = 'Request cancelled';
            $hasRequested = false;
            $book['available_count']++;
        }
    }
}

renderHead($book['title']);
?>
<body>
<?php renderHeader($book['title'], false); ?>

<main class="container">
    <div class="page-header">
        <h1><?= htmlspecialchars($book['title']) ?></h1>
        <a href="home.php" class="btn">← Back to Home</a>
    </div>
    
    <div class="form-card">
        <div class="book-info">
            <p><strong>Author:</strong> <?= htmlspecialchars($book['author']) ?></p>
            <p><strong>Category:</strong> <?= htmlspecialchars($book['category']) ?></p>
            <p><strong>Genres:</strong> <?= htmlspecialchars($book['genres']) ?></p>
            <p><strong>Year:</strong> <?= $book['year'] ?></p>
            <p><strong>Total Copies:</strong> <?= $book['total_count'] ?></p>
            <p>
                <strong>Availability:</strong>
                <?php if ($book['available_count'] > 0): ?>
                    <span class="status available"><?= $book['available_count'] ?> Available</span>
                <?php else: ?>
                    <span class="status borrowed">Unavailable</span>
                <?php endif; ?>
            </p>
        </div>
        
        <?php if ($message): ?>
            <div class="alert <?= strpos($message, 'successfully') !== false ? 'success' : 'error' ?>"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>
        
        <form method="POST" class="form-actions">
            <?php if ($hasRequested): ?>
                <button type="submit" name="cancel" class="btn red">Cancel Request</button>
            <?php elseif ($book['available_count'] > 0): ?>
                <button type="submit" name="request" class="btn">Request Book</button>
            <?php endif; ?>
        </form>
    </div>
</main>
</body>
</html>
