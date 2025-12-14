# Library Management System (LMS)

A simple PHP/SQLite library management system for managing books, members, and book issuance.

## Structure

```
lms/
├── index.php              # Entry redirect to login
├── style.css              # Global styles
├── auth/
│   ├── session.php        # Session handling
│   ├── login.php          # Login page
│   ├── process.php        # Auth processing
│   └── profile.php        # User profile
├── database/
│   ├── db.php             # Database connection
│   ├── setup.php          # DB initialization
│   └── books.sql          # Book data
├── utils/
│   ├── ui.php             # UI functions (renderHead, renderHeader, renderFooter)
│   ├── book.php           # Book functions
│   └── member.php         # Member functions
├── admin/
│   ├── dashboard.php      # Admin home
│   ├── books/
│   │   ├── manage.php     # Book list
│   │   ├── add.php        # Add book
│   │   └── edit.php       # Edit book
│   ├── members/
│   │   ├── manage.php     # Member list
│   │   ├── add.php        # Add member
│   │   └── edit.php       # Edit member
│   └── issue/
│       ├── manage.php     # Issue management (list with actions)
│       └── direct.php     # Direct issue to member
└── user/
    ├── home.php           # Book browsing
    └── book.php           # Book details/request
```

## Database

SQLite database with two tables:

### users
- id, userid, name, password, role, dept

### books
- id, title, author, category, genres, year, status, member_id, return_date

## SQL Queries Reference

### Books

```sql
-- All books
SELECT * FROM books ORDER BY id DESC;

-- Available books
SELECT * FROM books WHERE status = 'available';

-- Requested books
SELECT * FROM books WHERE status = 'requested';

-- Borrowed books
SELECT * FROM books WHERE status = 'borrowed';

-- Books by author
SELECT * FROM books WHERE author = 'Author Name';

-- Books by category
SELECT * FROM books WHERE category = 'Fiction';

-- Books by year
SELECT * FROM books WHERE year = 2020;

-- Search books
SELECT * FROM books WHERE title LIKE '%search%' OR author LIKE '%search%';

-- Grouped books with availability count
SELECT title, author, category, genres, year,
       COUNT(*) as total_count,
       SUM(CASE WHEN status = 'available' THEN 1 ELSE 0 END) as available_count
FROM books GROUP BY title, author ORDER BY title;

-- Filter options
SELECT DISTINCT author FROM books ORDER BY author;
SELECT DISTINCT category FROM books WHERE category != '' ORDER BY category;
SELECT DISTINCT year FROM books ORDER BY year DESC;

-- Check if user has requested/borrowed a book
SELECT id FROM books WHERE title = 'Title' AND member_id = 123 AND status IN ('requested', 'borrowed');

-- Get first available copy
SELECT id FROM books WHERE title = 'Title' AND status = 'available' LIMIT 1;
```

### Members

```sql
-- All members
SELECT * FROM users WHERE role = 'user' ORDER BY id DESC;

-- Search members
SELECT * FROM users WHERE role = 'user' AND (name LIKE '%search%' OR userid LIKE '%search%');

-- Filter by department
SELECT * FROM users WHERE role = 'user' AND dept = 'Computer Science';

-- Get departments
SELECT DISTINCT dept FROM users WHERE role = 'user' AND dept IS NOT NULL AND dept != '' ORDER BY dept;
```

### Issue Operations

```sql
-- Issue book
UPDATE books SET status = 'borrowed', member_id = ?, return_date = ? WHERE id = ?;

-- Approve request
UPDATE books SET status = 'borrowed', return_date = ? WHERE id = ?;

-- Deny request
UPDATE books SET status = 'available', member_id = NULL WHERE id = ?;

-- Return book
UPDATE books SET status = 'available', member_id = NULL, return_date = NULL WHERE id = ?;

-- Request book
UPDATE books SET status = 'requested', member_id = ? WHERE id = ?;

-- Cancel request
UPDATE books SET status = 'available', member_id = NULL WHERE id = ?;
```

### Stats

```sql
SELECT COUNT(*) FROM books;                          -- Total books
SELECT COUNT(*) FROM books WHERE status = 'available';    -- Available
SELECT COUNT(*) FROM books WHERE status = 'requested';    -- Pending requests
SELECT COUNT(*) FROM books WHERE status = 'borrowed';     -- Borrowed
SELECT COUNT(*) FROM users WHERE role = 'user';           -- Total members
```

## Testing Functions

### randomizeBookStates
Located in `utils/book.php` - randomizes book states for testing:
- 70% available
- 15% requested (with random member)
- 15% borrowed (with random member and due date)

```php
require_once 'utils/book.php';
randomizeBookStates($db);
```

## Default Credentials

- Admin: admin / admin
- User: user / user

## Running

```bash
cd lms
php -S localhost:8000
```

Visit: http://localhost:8000
