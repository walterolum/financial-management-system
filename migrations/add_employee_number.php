<?php
require_once dirname(__DIR__) . '/config/database.php';

spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    $baseDir = PROJECT_ROOT . '/app/';

    if (str_starts_with($class, $prefix)) {
        $relativeClass = substr($class, strlen($prefix));
        $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

        if (file_exists($file)) {
            require $file;
        }
    }
});

$db = \App\Core\Database::getInstance();
$db->query("ALTER TABLE `users` ADD COLUMN `employee_number` VARCHAR(30) NULL DEFAULT NULL AFTER `phone`");
echo "Migration completed: employee_number column added.\n";
