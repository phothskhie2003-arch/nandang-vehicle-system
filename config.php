<?php
// Database configuration for Vehicle Rental Information System
$dbHost = '127.0.0.1';
$dbName = 'nandang2450443';
$dbUser = 'nandang2450443';
$dbPass = 'nandang2450443';

try {
    $pdo = new PDO(
        "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4",
        $dbUser,
        $dbPass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    exit('Database connection failed. Please verify config.php and MySQL.');
}
