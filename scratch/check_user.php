<?php
require_once 'config/config.php';
require_once 'app/Core/Database.php';

$db = \App\Core\Database::getInstance()->getConnection();
$stmt = $db->prepare('SELECT id, nombre, email, rol FROM usuarios WHERE email = :email');
$stmt->execute(['email' => 'pelayocanome@gmail.com']);
$user = $stmt->fetch();

if ($user) {
    echo "User found: " . print_r($user, true) . "\n";
} else {
    echo "User not found\n";
}
