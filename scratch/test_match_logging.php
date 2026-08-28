<?php
require_once 'config/config.php';
require_once 'app/Core/Database.php';
require_once 'app/Core/Controller.php';
require_once 'app/Controllers/MatchController.php';

use App\Controllers\MatchController;

// Mock session
session_start();
$_SESSION['user_id'] = 7; // Pelayo, from the screenshot
$_SESSION['csrf_token'] = 'test_token';
$_POST['csrf_token'] = 'test_token';

// Mock request data
$_POST['fecha'] = '2026-06-01';
$_POST['hora'] = '10:00:00';
$_POST['ubicacion_id'] = 1;
$_POST['nivel_min'] = 1.0;
$_POST['nivel_max'] = 10.0;

class TestMatchController extends MatchController {
    public function testCreate() {
        return $this->create();
    }
}

try {
    $controller = new TestMatchController();
    $controller->testCreate();
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
