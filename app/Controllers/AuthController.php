<?php
namespace App\Controllers;

use App\Core\Controller;

class AuthController extends Controller {
    
    public function register() {
        $this->validateCSRF();
        
        $nombre = $this->sanitizeString($_POST['nombre'] ?? '');
        $email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
        $password = $_POST['password'] ?? '';
        $ciudad = $this->sanitizeString($_POST['ciudad'] ?? '');
        $nivel = floatval($_POST['nivel'] ?? 1.0);

        if (empty($nombre) || empty($email) || empty($password) || empty($ciudad)) {
            $this->jsonResponse(['success' => false, 'message' => 'Todos los campos son obligatorios.'], 400);
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->jsonResponse(['success' => false, 'message' => 'Email no válido.'], 400);
        }

        $userModel = $this->model('User');
        
        if ($userModel->findByEmail($email)) {
            $this->jsonResponse(['success' => false, 'message' => 'El email ya está registrado.'], 400);
        }

        if ($userModel->create($nombre, $email, $password, $ciudad, $nivel)) {
            $user = $userModel->findByEmail($email);
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['nombre'];
            $_SESSION['user_role'] = $user['rol'];
            
            $this->jsonResponse(['success' => true, 'message' => 'Registro completado. Sesión iniciada.']);
        } else {
            $this->jsonResponse(['success' => false, 'message' => 'Error al registrar.'], 500);
        }
    }

    public function login() {
        $this->validateCSRF();

        $email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            $this->jsonResponse(['success' => false, 'message' => 'Email y contraseña obligatorios.'], 400);
        }

        $userModel = $this->model('User');
        $user = $userModel->findByEmail($email);

        if ($user && password_verify($password, $user['password'])) {
            // Regenerar ID de sesión por seguridad
            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['nombre'];
            $_SESSION['user_role'] = $user['rol'];

            $this->jsonResponse([
                'success' => true, 
                'message' => 'Login exitoso',
                'user' => [
                    'id' => $user['id'],
                    'nombre' => $user['nombre'],
                    'rol' => $user['rol']
                ]
            ]);
        } else {
            $this->jsonResponse(['success' => false, 'message' => 'Credenciales inválidas.'], 401);
        }
    }

    public function logout() {
        $this->validateCSRF();
        
        $_SESSION = array();
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        session_destroy();
        
        $this->jsonResponse(['success' => true, 'message' => 'Sesión cerrada.']);
    }
}
