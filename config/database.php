<?php
// Database Configuration
// UPDATE these values after uploading to your hosting
define('DB_HOST', 'localhost');
define('DB_NAME', 'CHANGE_ME');       // Your MySQL database name from cPanel
define('DB_USER', 'CHANGE_ME');       // Your MySQL username from cPanel
define('DB_PASS', 'CHANGE_ME');       // Your MySQL password from cPanel
define('DB_CHARSET', 'utf8mb4');
define('BASE_URL', 'https://CHANGE_ME.infinityfree.com'); // Your live domain (no trailing slash)
define('APP_NAME', 'LOMAM-MOT AIFMS');
define('APP_VERSION', '1.0.0');
if (!defined('PROJECT_ROOT')) {
    define('PROJECT_ROOT', dirname(__DIR__));
}
define('APP_ROOT', PROJECT_ROOT);
define('UPLOAD_DIR', PROJECT_ROOT . '/public/uploads/');
define('BACKUP_DIR', PROJECT_ROOT . '/storage/backups/');
define('LOG_DIR', PROJECT_ROOT . '/storage/logs/');
