<?php
// admin/issue/direct.php - Direct issue book to member
require_once __DIR__ . '/../../auth/session.php';
require_once __DIR__ . '/../../database/db.php';
require_once __DIR__ . '/../../utils/ui.php';
require_once __DIR__ . '/../../utils/book.php';
require_once __DIR__ . '/../../utils/member.php';
requireAdmin();

$message = '';
$error = '';
$selectedBook = $_GET['book'] ?? '';

// Handle form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bookId = intval($_POST['book_id'] ?? 0);
    $memberId = intval($_POST['member_id'] ?? 0);
    $returnDays = intval($_POST['return_days'] ?? 14);
    
    if (!$bookId || !$memberId) {
        $error = 'Please select book and member';
    } else {
        $book = getBookById($db, $bookId);
        if (!$book || $book['status'] !== 'available') {
            $error = 'Book not available';
        } else {
            issueBook($db, $bookId, $memberId, $returnDays);
            $message = 'Book issued successfully!';
            $selectedBook = '';
        }
    }
}

// Search members
$memberSearch = $_GET['member_search'] ?? '';
$members = getAllMembers($db);
if ($memberSearch) {
    $members = array_filter($members, function($m) use ($memberSearch) {
        return stripos($m['name'], $memberSearch) !== false || stripos($m['userid'], $memberSearch) !== false;
    });
}

renderHead('Direct Issue');
?>
<body>
<?php renderHeader('Direct Issue', true); ?>

<main class="container">
    <div class="page-header">
        <h1>Direct Issue Book</h1>
        <a href="manage.php" class="btn">← Back to Issue</a>
    </div>
    
    <?php if ($message): ?>
        <div class="alert success"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    
    <!-- Issue Form -->
    <form method="POST" class="form-card">
        <div class="form-row">
            <div class="form-group">
                <label>Book ID *</label>
                <input type="number" name="book_id" value="<?= htmlspecialchars($selectedBook) ?>" placeholder="Enter book ID" required>
                <small>Only available books can be issued</small>
            </div>
            <div class="form-group">
                <label>Return Period (days)</label>
                <input type="number" name="return_days" value="14" min="1" max="90">
            </div>
        </div>
        <div class="form-group">
            <label>Member ID *</label>
            <input type="number" name="member_id" placeholder="Select from list below" required id="memberIdInput">
        </div>
        <button type="submit" class="btn">Issue Book</button>
    </form>
    
    <!-- Member Search -->
    <h2>Select Member</h2>
    <form method="GET" class="filter-form">
        <?php if ($selectedBook): ?>
            <input type="hidden" name="book" value="<?= htmlspecialchars($selectedBook) ?>">
        <?php endif; ?>
        <input type="text" name="member_search" placeholder="Search member name or username..." value="<?= htmlspecialchars($memberSearch) ?>">
        <button type="submit" class="btn">Search</button>
    </form>
    
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Username</th>
                    <th>Department</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($members as $m): ?>
                <tr>
                    <td><?= $m['id'] ?></td>
                    <td><?= htmlspecialchars($m['name']) ?></td>
                    <td><?= htmlspecialchars($m['userid']) ?></td>
                    <td><?= htmlspecialchars($m['dept'] ?? '-') ?></td>
                    <td>
                        <button type="button" class="btn small" onclick="document.getElementById('memberIdInput').value=<?= $m['id'] ?>">Select</button>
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
