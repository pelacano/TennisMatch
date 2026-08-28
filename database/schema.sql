-- Base de datos para la plataforma de tenis amateur

CREATE DATABASE IF NOT EXISTS `tennis_matchmaking` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `tennis_matchmaking`;

-- 1. Tabla de Usuarios
CREATE TABLE IF NOT EXISTS `usuarios` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `nombre` VARCHAR(100) NOT NULL,
    `email` VARCHAR(150) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `nivel` DECIMAL(3,1) NOT NULL DEFAULT 1.0 CHECK (nivel >= 1.0 AND nivel <= 10.0),
    `ciudad` VARCHAR(100) NOT NULL,
    `rol` ENUM('jugador', 'admin') NOT NULL DEFAULT 'jugador',
    `foto_perfil` VARCHAR(255) DEFAULT NULL,
    `stat_forehand` INT DEFAULT 50,
    `stat_backhand` INT DEFAULT 50,
    `stat_dropshot` INT DEFAULT 50,
    `stat_volley` INT DEFAULT 50,
    `stat_smash` INT DEFAULT 50,
    `fecha_registro` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. Tabla de Pistas / Ubicaciones
CREATE TABLE IF NOT EXISTS `pistas` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `nombre` VARCHAR(150) NOT NULL,
    `direccion` VARCHAR(255) NOT NULL,
    `tipo_superficie` ENUM('tierra batida', 'dura', 'hierba', 'cesped artificial', 'indoor') NOT NULL,
    `precio_hora` DECIMAL(5,2) DEFAULT 0.00,
    `imagen` VARCHAR(255) DEFAULT NULL,
    `activa` BOOLEAN DEFAULT TRUE
) ENGINE=InnoDB;

-- 3. Tabla de Partidos
CREATE TABLE IF NOT EXISTS `partidos` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `creador_id` INT NOT NULL,
    `fecha` DATE NOT NULL,
    `hora` TIME NOT NULL,
    `ubicacion_id` INT NOT NULL,
    `nivel_min` DECIMAL(3,1) NOT NULL DEFAULT 1.0,
    `nivel_max` DECIMAL(3,1) NOT NULL DEFAULT 10.0,
    `estado` ENUM('abierto', 'cerrado', 'finalizado', 'cancelado') NOT NULL DEFAULT 'abierto',
    `creado_en` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`creador_id`) REFERENCES `usuarios`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`ubicacion_id`) REFERENCES `pistas`(`id`) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- 4. Tabla de Inscripciones
CREATE TABLE IF NOT EXISTS `inscripciones` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `partido_id` INT NOT NULL,
    `usuario_id` INT NOT NULL,
    `fecha_inscripcion` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `unica_inscripcion` (`partido_id`, `usuario_id`),
    FOREIGN KEY (`partido_id`) REFERENCES `partidos`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`usuario_id`) REFERENCES `usuarios`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 5. Tabla de Resultados
CREATE TABLE IF NOT EXISTS `resultados` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `partido_id` INT NOT NULL UNIQUE,
    `set1_local` INT DEFAULT NULL,
    `set1_visitante` INT DEFAULT NULL,
    `set2_local` INT DEFAULT NULL,
    `set2_visitante` INT DEFAULT NULL,
    `set3_local` INT DEFAULT NULL,
    `set3_visitante` INT DEFAULT NULL,
    `ganador_id` INT DEFAULT NULL,
    `validado` BOOLEAN DEFAULT FALSE,
    `registrado_en` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`partido_id`) REFERENCES `partidos`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`ganador_id`) REFERENCES `usuarios`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Datos de prueba
INSERT INTO `usuarios` (`nombre`, `email`, `password`, `nivel`, `ciudad`, `rol`) VALUES
('Admin User', 'admin@tennismatch.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 5.0, 'Madrid', 'admin'), -- Password es 'password'
('Jugador Uno', 'jugador1@tennismatch.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 4.5, 'Madrid', 'jugador'),
('Jugador Dos', 'jugador2@tennismatch.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 4.0, 'Madrid', 'jugador');

INSERT INTO `pistas` (`nombre`, `direccion`, `tipo_superficie`, `precio_hora`, `imagen`) VALUES
('Club de Tenis Chamartín', 'Calle Federico Salmón 2', 'tierra batida', 12.00, '/images/courts/clay.png'),
('Caja Mágica', 'Cmo. de Perales, 23', 'dura', 15.50, '/images/courts/hard.png'),
('Polideportivo La Luz', 'Av. de la Luz, 15', 'cesped artificial', 8.00, '/images/courts/grass.png'),
('Ciudad de la Raqueta', 'Calle Monasterio de El Paular, 2', 'dura', 18.00, '/images/courts/hard.png'),
('Club de Tenis Puerta de Hierro', 'Ctra. de El Pardo, km 1', 'tierra batida', 10.50, '/images/courts/clay.png'),
('Canal de Isabel II', 'Av. de Filipinas, 54', 'dura', 14.00, '/images/courts/hard.png'),
('Polideportivo Gallur', 'Calle de Gallur, 2', 'indoor', 11.00, '/images/courts/hard.png'),
('CD Municipal Aluche', 'Av. de Las Águilas, 14', 'tierra batida', 7.50, '/images/courts/clay.png');

INSERT INTO `partidos` (`creador_id`, `fecha`, `hora`, `ubicacion_id`, `nivel_min`, `nivel_max`) VALUES
(2, DATE_ADD(CURDATE(), INTERVAL 2 DAY), '18:00:00', 1, 4.0, 5.0),
(3, DATE_ADD(CURDATE(), INTERVAL 5 DAY), '10:00:00', 2, 3.5, 4.5);

INSERT INTO `inscripciones` (`partido_id`, `usuario_id`) VALUES
(1, 2), -- Creador siempre está inscrito
(2, 3);

-- Tablas de Torneos
CREATE TABLE IF NOT EXISTS `torneos` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `nombre` VARCHAR(100) NOT NULL,
    `nivel_min` DECIMAL(2,1) NOT NULL,
    `nivel_max` DECIMAL(2,1) NOT NULL,
    `pista_id` INT NOT NULL,
    `fecha_inicio` DATE NOT NULL,
    `estado` ENUM('registro', 'en_curso', 'finalizado') DEFAULT 'registro',
    `creado_en` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`pista_id`) REFERENCES `pistas`(`id`)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `torneo_inscripciones` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `torneo_id` INT NOT NULL,
    `usuario_id` INT NOT NULL,
    `fecha_inscripcion` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `unique_registro` (`torneo_id`, `usuario_id`),
    FOREIGN KEY (`torneo_id`) REFERENCES `torneos`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`usuario_id`) REFERENCES `usuarios`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `torneo_cuadros` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `torneo_id` INT NOT NULL,
    `ronda` INT NOT NULL, -- 16, 8, 4, 2
    `posicion` INT NOT NULL,
    `jugador1_id` INT DEFAULT NULL,
    `jugador2_id` INT DEFAULT NULL,
    `ganador_id` INT DEFAULT NULL,
    `set1_local` INT DEFAULT NULL,
    `set1_visitante` INT DEFAULT NULL,
    `set2_local` INT DEFAULT NULL,
    `set2_visitante` INT DEFAULT NULL,
    `set3_local` INT DEFAULT NULL,
    `set3_visitante` INT DEFAULT NULL,
    FOREIGN KEY (`torneo_id`) REFERENCES `torneos`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`jugador1_id`) REFERENCES `usuarios`(`id`),
    FOREIGN KEY (`jugador2_id`) REFERENCES `usuarios`(`id`),
    FOREIGN KEY (`ganador_id`) REFERENCES `usuarios`(`id`)
) ENGINE=InnoDB;

-- Datos de prueba para torneos
INSERT INTO `torneos` (`nombre`, `nivel_min`, `nivel_max`, `pista_id`, `fecha_inicio`) VALUES
('Open Madrid Otoño - Nivel Intermedio', 3.5, 4.5, 2, '2026-10-15'),
('Torneo Master Caja Mágica', 4.5, 6.0, 2, '2026-11-20'),
('Challenge Tierra Batida', 2.0, 3.5, 1, '2026-10-10');

-- 6. Tabla de Mensajes de Chat por Partido
CREATE TABLE IF NOT EXISTS `mensajes_partido` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `partido_id` INT NOT NULL,
    `usuario_id` INT NOT NULL,
    `mensaje` TEXT NOT NULL,
    `creado_en` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`partido_id`) REFERENCES `partidos`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`usuario_id`) REFERENCES `usuarios`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 7. Tabla de Actividad (Feed)
CREATE TABLE IF NOT EXISTS `actividad` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `usuario_id` INT NOT NULL,
    `tipo` ENUM('partido_creado', 'partido_unido', 'resultado_subido', 'torneo_inscrito') NOT NULL,
    `referencia_id` INT DEFAULT NULL,
    `datos_extra` JSON DEFAULT NULL,
    `creado_en` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`usuario_id`) REFERENCES `usuarios`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;
