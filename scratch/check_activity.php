<?php
require_once 'config/config.php';
require_once 'app/Core/Database.php';

use App\Core\Database;

try {
    $db = Database::getInstance()->getConnection();
    $stmt = $db->query("SELECT * FROM actividad ORDER BY creado_en DESC LIMIT 10");
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "Recent activity records:\n";
    foreach ($rows as $row) {
        echo "ID: {$row['id']}, User: {$row['usuario_id']}, Type: {$row['tipo']}, Data: {$row['datos_extra']}\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
