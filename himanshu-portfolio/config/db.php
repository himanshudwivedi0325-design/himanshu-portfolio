<?php
/**
 * Database Connection Configuration (config/db.php)
 * Uses PDO for secure database interactions and prevention of SQL Injection.
 */

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'himanshu_portfolio');

try {
    // Establish PDO connection with UTF-8 charset
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Throw exceptions on SQL errors
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,        // Fetch results as objects
        PDO::ATTR_EMULATE_PREPARES   => false,                  // Disable emulation for true prepared statements
    ];
    
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    
} catch (PDOException $e) {
    // In production, log the error and show a generic message. For local dev, we show details.
    die("Database connection failed: " . $e->getMessage());
}
?>
