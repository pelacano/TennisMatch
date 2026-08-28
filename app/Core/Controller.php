<?php
namespace App\Core;

class Controller {
    // Cargar modelo
    protected function model($model) {
        require_once '../app/Models/' . $model . '.php';
        $modelClass = '\\App\\Models\\' . $model;
        return new $modelClass();
    }

    // Cargar vista
    protected function view($view, $data = []) {
        if (file_exists('../views/' . $view . '.php')) {
            extract($data);
            require_once '../views/' . $view . '.php';
        } else {
            die('La vista no existe.');
        }
    }

    // Responder en formato JSON para la API
    protected function jsonResponse($data, $statusCode = 200) {
        header('Content-Type: application/json; charset=utf-8');
        http_response_code($statusCode);
        echo json_encode($data);
        exit();
    }

    // Validar token CSRF para peticiones POST/PUT/DELETE
    protected function validateCSRF() {
        $headers = array_change_key_case(getallheaders(), CASE_LOWER);
        $token = null;
        
        if (isset($_POST['csrf_token'])) {
            $token = $_POST['csrf_token'];
        } elseif (isset($headers['x-csrf-token'])) {
            $token = $headers['x-csrf-token'];
        }

        if (!$token || !isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
            $this->jsonResponse(['success' => false, 'message' => 'Token CSRF inválido.'], 403);
        }
    }

    // Comprobar que el usuario está logueado
    protected function requireAuth() {
        if (!isset($_SESSION['user_id'])) {
            $this->jsonResponse(['success' => false, 'message' => 'No autorizado. Por favor inicie sesión.'], 401);
        }
    }

    // Sanitizar entrada
    protected function sanitizeString($input) {
        return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
    }
}
