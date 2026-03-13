<?php
// init_sqlite.php
if (php_sapi_name() !== 'cli') {
    die("This script can only be run from the command line for security reasons.\n");
}
require_once 'db_config.php';

if (!USE_SQLITE) {
    die("Not configured for SQLite.\n");
}

$dir = dirname(SQLITE_PATH);
if (!is_dir($dir)) {
    mkdir($dir, 0777, true);
}

try {
    $pdo = new PDO("sqlite:" . SQLITE_PATH);
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS messages (
            id INTEGER PRIMARY KEY,
            sender TEXT NOT NULL,
            content TEXT NOT NULL,
            color_scheme TEXT DEFAULT 'bg-paper-white',
            font_style TEXT DEFAULT 'font-sans',
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )
    ");
    echo "SQLite database initialized successfully at " . SQLITE_PATH . "\n";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
