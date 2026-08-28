<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../app/Core/Database.php';

use App\Core\Database;

try {
    $db = Database::getInstance()->getConnection();
    
    // First, let's see the schema
    $stmt = $db->query("DESCRIBE usuarios");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "Columns in usuarios:\n";
    foreach ($columns as $col) {
        echo $col['Field'] . " - " . $col['Type'] . "\n";
    }

    // Now, update the user
    $email = 'pelayocanome@gmail.com';
    $stmt = $db->prepare("UPDATE usuarios SET rol = 'admin' WHERE email = :email");
    $stmt->execute(['email' => $email]);
    echo "\nRows updated: " . $stmt->rowCount() . "\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
