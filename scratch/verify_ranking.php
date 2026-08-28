<?php
require_once 'config/config.php';
require_once 'app/Core/Database.php';
require_once 'app/Models/User.php';

$userModel = new \App\Models\User();
$ranking = $userModel->getRanking();

echo "Top 10 ranking:\n";
foreach (array_slice($ranking, 0, 10) as $i => $row) {
    echo ($i+1) . ". " . $row['nombre'] . " (" . $row['email'] . ") - " . $row['rol'] . "\n";
}

$found = false;
foreach ($ranking as $row) {
    if ($row['email'] === 'pelayocanome@gmail.com') {
        echo "\nPelayo found in ranking!\n";
        print_r($row);
        $found = true;
        break;
    }
}

if (!$found) {
    echo "\nPelayo NOT found in ranking.\n";
}
