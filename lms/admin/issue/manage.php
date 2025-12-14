<?php
// admin/issue/manage.php - Issue books management with searchable list
require_once __DIR__ . '/../../auth/session.php';
require_once __DIR__ . '/../../database/db.php';
require_once __DIR__ . '/../../utils/ui.php';
require_once __DIR__ . '/../../utils/book.php';
require_once __DIR__ . '/../../utils/member.php';
requireAdmin();

$message = $_GET['msg'] ?? '';

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $bookId = intval($_POST['book_id'] ?? 0);
    
    if ($action === 'randomize') {
        randomizeBookStates($db);
        header("Location: manage.php?msg=Book states randomized");
        exit;
    } elseif ($action === 'approve' && $bookId) {
        if (approveRequest($db, $bookId)) {
            header("Location: manage.php?msg=Request approved");
            exit;
        }
    } elseif ($action === 'deny' && $bookId) {
        if (denyRequest($db, $bookId)) {
            header("Location: manage.php?msg=Request denied");
            exit;
        }
    } elseif ($action === 'return' && $bookId) {
        if (returnBook($db, $bookId)) {
            header("Location: manage.php?msg=Book returned");
            exit;
        }
    }
}

// Get filters
$search = $_GET['search'] ?? '';
$filterStatus = $_GET['status'] ?? '';

// Build query - only show books with member activity or requested/borrowed
$where = [];
$params = [];
if ($search) { $where[] = "(title LIKE ? OR author LIKE ?)"; $params[] = "%$search%"; $params[] = "%$search%"; }
if ($filterStatus) { $where[] = "status = ?"; $params[] = $filterStatus; }

$books = getAllBooks($db, $where, $params);

// Books already have member_name from JOIN in getAllBooks

renderHead('Issue Books');
?>
<body>
<?php renderHeader('Issue Books', true); ?>

<main class="container">
    <div class="page-header">
        <h1>Issue Books</h1>
        <form method="POST" style="display:inline">
            <input type="hidden" name="action" value="randomize">
            <button type="submit" class="btn">Randomize</button>
        </form>
    </div>
    
    <?php if ($message): ?>
        <div class="alert success"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>
    
    <!-- Search and Filters -->
    <form method="GET" class="filter-form">
        <input type="text" name="search" placeholder="Search title or author..." value="<?= htmlspecialchars($search) ?>">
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
                    <th>Member</th>
                    <th>Due</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($books as $book): ?>
                <tr>
                    <td><?= $book['id'] ?></td>
                    <td><?= htmlspecialchars($book['title']) ?></td>
                    <td><?= htmlspecialchars($book['author']) ?></td>
                    <td><?= $book['member_name'] ? htmlspecialchars($book['member_name']) : '-' ?></td>
                    <td><?= $book['return_date'] ?? '-' ?></td>
                    <td><span class="status <?= $book['status'] ?>"><?= ucfirst($book['status']) ?></span></td>
                    <td class="actions">
                        <?php if ($book['status'] === 'requested'): ?>
                            <form method="POST" style="display:inline">
                                <input type="hidden" name="action" value="approve">
                                <input type="hidden" name="book_id" value="<?= $book['id'] ?>">
                                <button type="submit" class="btn small green">Approve</button>
                            </form>
                            <form method="POST" style="display:inline">
                                <input type="hidden" name="action" value="deny">
                                <input type="hidden" name="book_id" value="<?= $book['id'] ?>">
                                <button type="submit" class="btn small red">Deny</button>
                            </form>
                        <?php elseif ($book['status'] === 'borrowed'): ?>
                            <form method="POST" style="display:inline">
                                <input type="hidden" name="action" value="return">
                                <input type="hidden" name="book_id" value="<?= $book['id'] ?>">
                                <button type="submit" class="btn small">Return</button>
                            </form>
                        <?php elseif ($book['status'] === 'available'): ?>
                            <a href="direct.php?book=<?= $book['id'] ?>" class="btn small">Issue</a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($books)): ?>
                <tr><td colspan="7" class="empty">No books found</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>
</body>
</html>
