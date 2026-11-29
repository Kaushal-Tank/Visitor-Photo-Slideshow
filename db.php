<?php
// =====================================================================
// Reusable PDO database connection - Visitor Photo Slideshow
//
// STATUS: DISABLED. The connection code below is inside a block comment,
// so including this file does nothing yet.
//
// HOW TO ACTIVATE (no code needs to be rewritten):
//   1. Delete the line marked "ACTIVATE STEP 1" together with the line
//      right under it, which contains only the comment-opening marker.
//   2. Delete the line marked "ACTIVATE STEP 2" together with the line
//      right above it, which contains only the comment-closing marker.
//
// USAGE in other files:
//   require_once __DIR__ . '/config/db.php';
//   $stmt = $pdo->prepare('...');
// =====================================================================



// ---- Database settings (local XAMPP defaults) ----
$dbHost    = 'localhost';
$dbName    = 'visitor_slideshow';
$dbUser    = 'root';
$dbPass    = '';          // empty by default in XAMPP
$dbCharset = 'utf8mb4';

// Create the connection only once, even if this file is included several times
if (!isset($pdo) || !($pdo instanceof PDO)) {
    $dsn = "mysql:host=$dbHost;dbname=$dbName;charset=$dbCharset";

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,   // throw exceptions on errors
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,         // rows as associative arrays
        PDO::ATTR_EMULATE_PREPARES   => false,                    // use real prepared statements
    ];

    try {
        $pdo = new PDO($dsn, $dbUser, $dbPass, $options);
    } catch (PDOException $e) {
        // Log the real reason privately; show visitors only a generic message
        error_log('Database connection failed: ' . $e->getMessage());
        http_response_code(500);
        exit('Database connection failed. Please try again later.');
    }
}

