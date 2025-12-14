<?php
// db.php - Database connection only
$dbPath = __DIR__ . '/lms.db';
$db = new PDO('sqlite:' . $dbPath);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
?>
