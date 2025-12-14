**Lab Report**

**Submitted to:**  
Wahida Ferdose Urmi  
Department of CSE  
University of Liberal Arts Bangladesh

**Submitted By:**  
Name: Md. As-Adur Rahman Sajid  
ID: 233014037

Course Title: Web Programming  
Section: 03

**Date of Submission: 14.12.2025**

---

# **Library Management System**

## **1. Introduction**

This project is a web-based Library Management System built using HTML, CSS, JavaScript, and PHP. The system allows users to manage books by adding, viewing, updating, and deleting book records. It also handles book issuing, returning, and request management.

The main goals of this project are:
- Create a simple system to manage library books and members
- Use PHP to process form data and store it in a database
- Use HTML forms with validation
- Display books in tables with options to update or delete
- Add an admin login page to restrict access

---

## **2. System Features**

The Library Management System has these main features:

**For Admin:**
- Add, edit, remove, and search books
- Add, edit, remove, and search members
- Issue books directly to members
- Approve or deny book requests
- Return borrowed books
- View statistics (total books, available books, members, pending requests)

**For Users:**
- Browse all available books
- Search books by title or author
- Filter books by author, category, or year
- Request to borrow a book
- Cancel book requests

---

## **3. Database Design**

We use SQLite database with two main tables:

### Users Table
Stores admin and member information.
```sql
CREATE TABLE users (
    id INTEGER PRIMARY KEY,
    userid TEXT UNIQUE,
    name TEXT,
    password TEXT,
    role TEXT,      -- 'admin' or 'user'
    dept TEXT
);
```

### Books Table
Stores all book information and their current status.
```sql
CREATE TABLE books (
    id INTEGER PRIMARY KEY,
    title TEXT,
    author TEXT,
    category TEXT,
    genres TEXT,
    year INTEGER,
    status TEXT,        -- 'available', 'requested', or 'borrowed'
    member_id INTEGER,
    return_date TEXT
);
```

### Book Status Flow
Books can be in three states:
- **Available** - Book is in library, anyone can request it
- **Requested** - Someone asked for the book, waiting for admin approval
- **Borrowed** - Book is with a member

---

## **4. Project Structure**

The project is organized into folders for easy understanding:

```
lms/
├── index.php              # Entry point - redirects to login
├── style.css              # All CSS styles
├── auth/                  # Login and session files
│   ├── login.php
│   ├── process.php
│   └── session.php
├── database/              # Database connection
│   ├── db.php
│   └── setup.php
├── utils/                 # Helper functions
│   ├── ui.php
│   ├── book.php
│   └── member.php
├── admin/                 # Admin pages
│   ├── dashboard.php
│   ├── books/
│   ├── members/
│   └── issue/
└── user/                  # User pages
    ├── home.php
    └── book.php
```

---

## **5. Implementation**

### 5.1 Database Connection

We connect to SQLite database using PDO (PHP Data Objects):

```php
<?php
// db.php - Database connection
$dbPath = __DIR__ . '/lms.db';
$db = new PDO('sqlite:' . $dbPath);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
?>
```

### 5.2 Login Page

The login page has a simple form that asks for username and password. PHP checks if the user exists in database and redirects them to the correct page.

```php
<?php
// Check login credentials
if (isLoggedIn()) {
    if (isAdmin()) {
        header('Location: /admin/dashboard.php');
    } else {
        header('Location: /user/home.php');
    }
}
?>
```

### 5.3 User Home Page

Users can browse books with search and filter options. Books are displayed in a grid with availability status.

```php
<?php
// Get filter params from URL
$search = $_GET['search'] ?? '';
$filterAuthor = $_GET['author'] ?? '';
$filterCategory = $_GET['category'] ?? '';
$filterYear = $_GET['year'] ?? '';

// Build search conditions
$where = [];
$params = [];

if ($search) {
    $where[] = "(title LIKE ? OR author LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

// Get books from database
$books = getGroupedBooks($db, $where, $params);
?>
```

IMAGE HERE = Home

### 5.4 Search and Filter Results

When user searches or filters, the page shows matching books:

```html
<!-- Search Form -->
<form method="GET" class="filter-form">
    <input type="text" name="search" placeholder="Search by title or author...">
    <select name="author">
        <option value="">All Authors</option>
        <!-- Author options from database -->
    </select>
    <select name="category">
        <option value="">All Categories</option>
        <!-- Category options from database -->
    </select>
    <button type="submit" class="btn">Search</button>
</form>
```

IMAGE HERE = Search Result

### 5.5 Admin Dashboard

Admin sees a dashboard with statistics and quick links to manage books, members, and issues.

```php
<?php
// Get statistics for dashboard
$totalBooks = $db->query("SELECT COUNT(*) FROM books")->fetchColumn();
$availableBooks = $db->query("SELECT COUNT(*) FROM books WHERE status = 'available'")->fetchColumn();
$totalMembers = $db->query("SELECT COUNT(*) FROM users WHERE role = 'user'")->fetchColumn();
$pendingRequests = $db->query("SELECT COUNT(*) FROM books WHERE status = 'requested'")->fetchColumn();
?>
```

IMAGE HERE = Admin Home

### 5.6 Manage Books and Members

Admin can add, edit, or delete books and members. Here is how adding a book works:

```php
<?php
// Handle form submit for adding book
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $year = trim($_POST['year'] ?? '');
    
    // Validation - check required fields
    if ($title && $author) {
        addBook($db, $title, $author, $category, $genres, $year);
        $message = "Book added successfully!";
    } else {
        $error = "Title and Author are required.";
    }
}
?>
```

The book table shows all books with their status:

```html
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Author</th>
            <th>Category</th>
            <th>Year</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <!-- Books from database -->
    </tbody>
</table>
```

IMAGE HERE = Manage Books + Members

### 5.7 Issue Books

Admin can issue books to members, approve requests, or return books.

**Direct Issue:** Give a book directly to a member
```php
function issueBook($db, $bookId, $memberId, $returnDays = 14) {
    $returnDate = date('Y-m-d', strtotime("+$returnDays days"));
    $stmt = $db->prepare("UPDATE books SET status = 'borrowed', member_id = ?, return_date = ? WHERE id = ?");
    return $stmt->execute([$memberId, $returnDate, $bookId]);
}
```

**Approve Request:** Approve a member's request
```php
function approveRequest($db, $bookId, $returnDays = 14) {
    $returnDate = date('Y-m-d', strtotime("+$returnDays days"));
    $stmt = $db->prepare("UPDATE books SET status = 'borrowed', return_date = ? WHERE id = ?");
    return $stmt->execute([$returnDate, $bookId]);
}
```

**Return Book:** Mark book as returned
```php
function returnBook($db, $bookId) {
    $stmt = $db->prepare("UPDATE books SET status = 'available', member_id = NULL, return_date = NULL WHERE id = ?");
    return $stmt->execute([$bookId]);
}
```

IMAGE HERE = Issue Books

---

## **6. Key SQL Queries**

Here are the main SQL queries used in the system:

```sql
-- Get all books
SELECT * FROM books ORDER BY id DESC;

-- Search books by title or author
SELECT * FROM books WHERE title LIKE '%search%' OR author LIKE '%search%';

-- Get available books
SELECT * FROM books WHERE status = 'available';

-- Issue book to member
UPDATE books SET status = 'borrowed', member_id = ?, return_date = ? WHERE id = ?;

-- Return book
UPDATE books SET status = 'available', member_id = NULL, return_date = NULL WHERE id = ?;

-- Get statistics
SELECT COUNT(*) FROM books;                           -- Total books
SELECT COUNT(*) FROM books WHERE status = 'available'; -- Available
SELECT COUNT(*) FROM books WHERE status = 'requested'; -- Pending
SELECT COUNT(*) FROM users WHERE role = 'user';        -- Members
```

---

## **7. Form Validation**

Forms use both HTML validation and PHP validation:

**HTML Validation:**
```html
<input type="text" name="title" required>
<input type="number" name="year" min="1000" max="2030">
```

**PHP Validation:**
```php
if ($title && $author) {
    // Add book to database
} else {
    $error = "Title and Author are required.";
}
```

---

## **8. How to Run**

1. Make sure PHP is installed
2. Open terminal in the `lms` folder
3. Run the PHP server:
```bash
php -S localhost:8000
```
4. Open browser and go to: http://localhost:8000

**Default Login:**
- Admin: admin / admin
- User: user / user

---

## **9. Conclusion**

This project successfully demonstrates:
- Building a web application using HTML, CSS, PHP
- Using a database to store and retrieve data
- Creating forms with validation
- Managing user sessions and authentication
- Implementing CRUD operations (Create, Read, Update, Delete)

The Library Management System allows admins to manage books and members easily. Users can browse and request books. The system properly tracks book status from available to borrowed and back.

**Limitations:**
- Simple design without advanced features
- No password encryption (for simplicity)
- Uses SQLite instead of MySQL

**Future Improvements:**
- Add book cover images
- Add due date reminders
- Add book reservation queue
- Use MySQL for better performance

---

## **10. References**

- PHP Documentation: https://www.php.net/docs.php
- SQLite Documentation: https://www.sqlite.org/docs.html
- W3Schools HTML/CSS/PHP Tutorials
