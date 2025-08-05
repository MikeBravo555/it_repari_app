<?php
// db_test.php
$host = '127.0.0.1';
$db   = 'it_repair_db';
$user = 'root';
$pass = '';            // default XAMPP MySQL root has no password
$dsn  = "mysql:host=$host;dbname=$db;charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
    echo "✅ Connected to it_repair_db successfully!";
} catch (PDOException $e) {
    exit("❌ Connection failed: " . $e->getMessage());
}
