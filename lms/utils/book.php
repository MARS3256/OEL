<?php
// utils/book.php - Book related functions

// Get all books with filters (individual books, not grouped)
function getAllBooks($db, $where = [], $params = []) {
    $whereClause = $where ? "WHERE " . implode(" AND ", $where) : "";
    $sql = "SELECT b.*, u.name as member_name 
            FROM books b 
            LEFT JOIN users u ON b.member_id = u.id 
            $whereClause 
            ORDER BY b.id DESC";
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Get grouped books (for user listing) - one entry per title with counts
function getGroupedBooks($db, $where = [], $params = []) {
    $whereClause = $where ? "WHERE " . implode(" AND ", $where) : "";
    $sql = "SELECT title, author, category, genres, year,
                MIN(id) as id,
                COUNT(*) as total_count,
                SUM(CASE WHEN status = 'available' THEN 1 ELSE 0 END) as available_count
            FROM books $whereClause
            GROUP BY title, author
            ORDER BY title";
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Get filter options
function getFilterOptions($db) {
    return [
        'authors' => $db->query("SELECT DISTINCT author FROM books ORDER BY author")->fetchAll(PDO::FETCH_COLUMN),
        'categories' => $db->query("SELECT DISTINCT category FROM books WHERE category IS NOT NULL ORDER BY category")->fetchAll(PDO::FETCH_COLUMN),
        'years' => $db->query("SELECT DISTINCT year FROM books ORDER BY year DESC")->fetchAll(PDO::FETCH_COLUMN)
    ];
}

// Get single book by ID
function getBookById($db, $id) {
    $stmt = $db->prepare("SELECT * FROM books WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Get next auto ID for new book
function getNextBookId($db) {
    return $db->query("SELECT COALESCE(MAX(id), 0) + 1 FROM books")->fetchColumn();
}

// Add new book
function addBook($db, $title, $author, $category, $genres, $year) {
    $stmt = $db->prepare("INSERT INTO books (title, author, category, genres, year, status) VALUES (?, ?, ?, ?, ?, 'available')");
    $stmt->execute([$title, $author, $category, $genres, $year]);
    return $db->lastInsertId();
}

// Update book
function updateBook($db, $id, $title, $author, $category, $genres, $year) {
    $stmt = $db->prepare("UPDATE books SET title=?, author=?, category=?, genres=?, year=? WHERE id=?");
    return $stmt->execute([$title, $author, $category, $genres, $year, $id]);
}

// Delete book
function deleteBook($db, $id) {
    $stmt = $db->prepare("DELETE FROM books WHERE id = ?");
    return $stmt->execute([$id]);
}

// Check if user has requested this book title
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

// Get user's requested book ID by title
function getUserRequestedBookId($db, $title, $userId) {
    $stmt = $db->prepare("SELECT id FROM books WHERE title = ? AND member_id = ? AND status = 'requested' LIMIT 1");
    $stmt->execute([$title, $userId]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result ? $result['id'] : null;
}

// Issue book to member
function issueBook($db, $bookId, $memberId, $returnDays = 14) {
    $returnDate = date('Y-m-d', strtotime("+$returnDays days"));
    $stmt = $db->prepare("UPDATE books SET status = 'borrowed', member_id = ?, return_date = ? WHERE id = ?");
    return $stmt->execute([$memberId, $returnDate, $bookId]);
}

// Return book
function returnBook($db, $bookId) {
    $stmt = $db->prepare("UPDATE books SET status = 'available', member_id = NULL, return_date = NULL WHERE id = ?");
    return $stmt->execute([$bookId]);
}

// Approve request
function approveRequest($db, $bookId, $returnDays = 14) {
    $returnDate = date('Y-m-d', strtotime("+$returnDays days"));
    $stmt = $db->prepare("UPDATE books SET status = 'borrowed', return_date = ? WHERE id = ?");
    return $stmt->execute([$returnDate, $bookId]);
}

// Deny request
function denyRequest($db, $bookId) {
    $stmt = $db->prepare("UPDATE books SET status = 'available', member_id = NULL WHERE id = ?");
    return $stmt->execute([$bookId]);
}

// Randomize book states for testing
function randomizeBookStates($db) {
    $members = $db->query("SELECT id FROM users WHERE role = 'user'")->fetchAll(PDO::FETCH_COLUMN);
    $books = $db->query("SELECT id FROM books")->fetchAll(PDO::FETCH_COLUMN);
    $states = ['available', 'requested', 'borrowed'];
    
    foreach ($books as $bookId) {
        $state = $states[array_rand($states)];
        $memberId = null;
        $returnDate = null;
        
        if ($state !== 'available') {
            $memberId = $members[array_rand($members)];
            if ($state === 'borrowed') {
                // Random date from -14 to +14 days
                $days = rand(-14, 14);
                $returnDate = date('Y-m-d', strtotime("$days days"));
            }
        }
        
        $stmt = $db->prepare("UPDATE books SET status = ?, member_id = ?, return_date = ? WHERE id = ?");
        $stmt->execute([$state, $memberId, $returnDate, $bookId]);
    }
}
?>
