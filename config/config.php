<?php
// config/config.php
session_start();

// Database credentials
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'it_repair_db');
define('DB_USER', 'root');
define('DB_PASS', '');

// Base URL (adjust if your folder name changes)
define('BASE_URL', '/it_repair_app/public');

// Autoloader for Controllers and Models
spl_autoload_register(function($class) {
    $paths = [__DIR__ . '/../app/Controllers/', __DIR__ . '/../app/Models/'];
    foreach ($paths as $path) {
        $file = $path . $class . '.php';
        if (file_exists($file)) {
            require $file;
            return;
        }
    }
});

// Create a PDO instance for database operations
try {
    $pdo = new PDO(
        "mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4",
        DB_USER, DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    die("DB connection error: " . $e->getMessage());
}
