<?php
// includes/db_connect.php
// 🔴 INFINITYFREE: Replace these credentials with your InfinityFree MySQL details
//    Get them from: InfinityFree Control Panel → MySQL Databases
//    IMPORTANT: The database must be created first in the control panel!

$host     = 'localhost';
$dbname   = 'u552958037_gmail_website';
$username = 'u552958037_root';
$password = 'Asdf#6464';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>