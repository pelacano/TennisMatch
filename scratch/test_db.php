<?php
try {
    $pdo = new PDO('mysql:host=127.0.0.1;dbname=tennis_matchmaking;charset=utf8mb4', 'root', '');
    echo "Connected\n";
    $stmt = $pdo->prepare("UPDATE usuarios SET rol = 'admin' WHERE email = 'pelayocanome@gmail.com'");
    $stmt->execute();
    echo "Updated " . $stmt->rowCount() . " rows\n";
} catch(Exception $e) {
    echo $e->getMessage();
}
