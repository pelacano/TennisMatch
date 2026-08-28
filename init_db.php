<?php
$host = 'localhost';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create DB
    $pdo->exec("CREATE DATABASE IF NOT EXISTS tennis_matchmaking CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "Database created or already exists.\n";
    
    // Select DB
    $pdo->exec("USE tennis_matchmaking");
    
    // Read schema
    $sql = file_get_contents(__DIR__ . '/database/schema.sql');
    if ($sql) {
        $pdo->exec($sql);
        echo "Schema imported successfully.\n";
    } else {
        echo "Could not read schema.sql\n";
    }
} catch (PDOException $e) {
    die("DB Error: " . $e->getMessage() . "\n");
}
