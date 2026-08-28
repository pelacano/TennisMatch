<?php
require_once 'config/config.php';
require_once 'app/Core/Database.php';

use App\Core\Database;

try {
    $db = Database::getInstance()->getConnection();
    $stmt = $db->query("SELECT * FROM partidos ORDER BY creado_en DESC LIMIT 10");
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "Recent matches:\n";
    foreach ($rows as $row) {
        echo "ID: {$row['id']}, Creator: {$row['creador_id']}, Date: {$row['fecha']}, Time: {$row['hora']}, Status: {$row['estado']}\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
