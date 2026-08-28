<?php
require_once 'config/config.php';
require_once 'app/Core/Database.php';
require_once 'app/Models/Activity.php';

use App\Models\Activity;

try {
    $activityModel = new Activity();
    $id = $activityModel->log(7, 'partido_creado', 100, [
        'fecha' => '2026-06-01',
        'hora' => '10:00',
        'ubicacion' => 'Pista de Test'
    ]);
    echo "Log successful, ID: $id\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
