<?php
require_once 'config/config.php';
require_once 'app/Core/Database.php';
require_once 'app/Models/User.php';

use App\Models\User;

$userModel = new User();

// Try to delete user 2 (Jugador Uno)
// WARNING: This will actually delete the user if it works. 
// But this is a dev environment.

try {
    $result = $userModel->delete(2);
    if ($result) {
        echo "User 2 deleted successfully\n";
    } else {
        echo "Failed to delete user 2\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
