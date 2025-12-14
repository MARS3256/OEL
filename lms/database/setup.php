<?php
// setup.php - Reset database with simple passwords and import books

$dbPath = __DIR__ . '/lms.db';

// Create/connect database
$db = new PDO('sqlite:' . $dbPath);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Drop existing tables
$db->exec("DROP TABLE IF EXISTS books");
$db->exec("DROP TABLE IF EXISTS users");

// Create users table
$db->exec("CREATE TABLE users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    userid TEXT UNIQUE NOT NULL,
    name TEXT NOT NULL,
    password TEXT NOT NULL,
    role TEXT NOT NULL DEFAULT 'user',
    dept TEXT
)");
echo "Users table created.\n";

// Add admin with simple password
$db->exec("INSERT INTO users (userid, name, password, role) VALUES ('admin', 'Administrator', '123456', 'admin')");
echo "Admin created: admin / 123456\n";

// Add members with 6-digit random passwords
$members = [
    ['sajid', 'Sajid', 'CSE'],
    ['jeem', 'Jeem', 'CSE'],
    ['ranjinee', 'Ranjinee', 'CSE'],
    ['sami', 'Sami', 'CSE'],
    ['fatima', 'Fatima', 'BBA'],
    ['hassan', 'Hassan', 'BBA'],
    ['aisha', 'Aisha', 'BBA'],
    ['ibrahim', 'Ibrahim', 'BBA'],
    ['rafi', 'Rafi', 'BBA'],
    ['omar', 'Omar', 'EEE'],
    ['khadija', 'Khadija', 'EEE'],
    ['monem', 'Monem', 'EEE'],
    ['maryam', 'Maryam', 'EEE'],
    ['yusuf', 'Yusuf', 'EEE'],
    ['amina', 'Amina', 'MSJ'],
    ['hamza', 'Hamza', 'MSJ'],
    ['safiya', 'Safiya', 'MSJ'],
    ['tariq', 'Tariq', 'MSJ'],
    ['nadia', 'Nadia', 'MSJ'],
    ['rizwan', 'Rizwan', 'CSE']
];

echo "\nMembers created:\n";
$stmt = $db->prepare("INSERT INTO users (userid, name, password, role, dept) VALUES (?, ?, ?, 'user', ?)");
foreach ($members as $m) {
    $password = str_pad(rand(100000, 999999), 6, '0', STR_PAD_LEFT);
    $stmt->execute([$m[0], $m[1], $password, $m[2]]);
    echo "  {$m[0]} / {$password}\n";
}

// Import books from SQL file
$sql = file_get_contents(__DIR__ . '/books.sql');
$db->exec($sql);
echo "\nBooks imported from books.sql\n";

// Count books
$count = $db->query("SELECT COUNT(*) FROM books")->fetchColumn();
echo "Total books: {$count}\n";

echo "\nSetup completed!\n";
?>
