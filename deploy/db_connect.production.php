<?php
// ==============================================================
// PRODUCTION DB CONFIG  (template)
// --------------------------------------------------------------
// 1. In hPanel create a MySQL database:  hPanel → Databases →
//    MySQL Databases → "Create New Database". Hostinger prepends
//    your account username (e.g. u123456789) to the DB name.
// 2. Copy this file over public_html/includes/db_connect.php
//    (and optionally Website/db_connect.php) and fill in the
//    real credentials from hPanel.
// ==============================================================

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
