<?php
/**
 * CATUC CA System — database connection (TEMPLATE)
 *
 * SETUP: copy this file to db.php  (same folder)
 *   copy db.example.php db.php
 *
 * db.php is gitignored — real credentials are never committed.
 * Local XAMPP defaults are below. On free hosting, edit db.php THERE
 * after upload — and do NOT commit that change.
 */

$DB_HOST = 'localhost';
$DB_NAME = 'catuc_ca';
$DB_USER = 'root';
$DB_PASS = '';

try {
    $pdo = new PDO(
        "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    // Never show database errors to users in production
    http_response_code(500);
    exit('Database connection failed. Check includes/db.php');
}
