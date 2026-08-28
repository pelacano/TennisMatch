<?php
require_once __DIR__ . '/config/config.php';

try {
    $pdo = new PDO('mysql:host=localhost;dbname=tennis_matchmaking', 'root', '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);

    echo "Conectado a la base de datos...\n";

    // Actualizar imágenes según la superficie
    $updates = [
        "UPDATE pistas SET imagen = '/images/courts/clay.png' WHERE tipo_superficie = 'tierra batida'",
        "UPDATE pistas SET imagen = '/images/courts/hard.png' WHERE tipo_superficie = 'dura' OR tipo_superficie = 'indoor'",
        "UPDATE pistas SET imagen = '/images/courts/grass.png' WHERE tipo_superficie = 'hierba' OR tipo_superficie = 'cesped artificial'"
    ];

    $totalUpdated = 0;
    foreach ($updates as $sql) {
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        $totalUpdated += $stmt->rowCount();
    }

    echo "Imágenes de pistas actualizadas correctamente. Filas afectadas: $totalUpdated\n";

} catch (PDOException $e) {
    die("Error: " . $e->getMessage() . "\n");
}
