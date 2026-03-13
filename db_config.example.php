<?php
// db_config.example.php
// Copy this file to db_config.php and fill in your actual credentials

define('USE_SQLITE', true); 

// MySQL Settings
define('DB_HOST', 'localhost');
define('DB_NAME', 'rolling_paper');
define('DB_USER', 'your_username');
define('DB_PASS', 'your_password');

// SQLite Settings
define('SQLITE_PATH', __DIR__ . '/data/rolling_paper.sq3');
?>
