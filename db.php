<?php
// db.php
require_once 'db_config.php';

try {
    if (USE_SQLITE) {
        $dsn = "sqlite:" . SQLITE_PATH;
        $pdo = new PDO($dsn);
    } else {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }
} catch (PDOException $e) {
    header('Content-Type: application/json');
    // For security, do not show detailed errors in production
    error_log("Database connection failed: " . $e->getMessage()); 
    die(json_encode(['success' => false, 'message' => "Database connection error. Please try again later."]));
}
?>
