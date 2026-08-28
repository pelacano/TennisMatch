<?php
/**
 * Archivo de configuración global
 */

define('DB_HOST', 'localhost');
define('DB_USER', 'root'); // Cambiar según configuración local
define('DB_PASS', '');     // Cambiar según configuración local
define('DB_NAME', 'tennis_matchmaking');
define('DB_CHARSET', 'utf8mb4');

// Rutas de la aplicación
define('APP_ROOT', dirname(dirname(__FILE__)) . '/app');
define('URL_ROOT', 'http://localhost:8000'); // URL base para entorno de desarrollo local
define('SITE_NAME', 'TennisMatch');

// Configuración de sesión
session_start([
    'cookie_httponly' => true,
    // 'cookie_secure' => true, // Activar en producción con HTTPS
    'use_strict_mode' => true,
]);

// Helper para tokens CSRF
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Mostrar errores en desarrollo
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
