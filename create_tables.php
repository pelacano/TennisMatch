<?php
$pdo = new PDO('mysql:host=localhost;dbname=tennis_matchmaking', 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
]);

$pdo->exec("CREATE TABLE IF NOT EXISTS `mensajes_partido` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `partido_id` INT NOT NULL,
    `usuario_id` INT NOT NULL,
    `mensaje` TEXT NOT NULL,
    `creado_en` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`partido_id`) REFERENCES `partidos`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`usuario_id`) REFERENCES `usuarios`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB");
echo "mensajes_partido OK\n";

$pdo->exec("CREATE TABLE IF NOT EXISTS `actividad` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `usuario_id` INT NOT NULL,
    `tipo` ENUM('partido_creado', 'partido_unido', 'resultado_subido', 'torneo_inscrito') NOT NULL,
    `referencia_id` INT DEFAULT NULL,
    `datos_extra` JSON DEFAULT NULL,
    `creado_en` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`usuario_id`) REFERENCES `usuarios`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB");
echo "actividad OK\n";
