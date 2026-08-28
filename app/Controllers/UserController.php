<?php
namespace App\Controllers;

use App\Core\Controller;

class UserController extends Controller {
    
    public function profile() {
        $this->requireAuth();
        
        $userModel = $this->model('User');
        $user = $userModel->findById($_SESSION['user_id']);
        
        if ($user) {
            $this->jsonResponse(['success' => true, 'data' => $user]);
        } else {
            $this->jsonResponse(['success' => false, 'message' => 'Usuario no encontrado.'], 404);
        }
    }

    public function updateProfile() {
        $this->requireAuth();
        $this->validateCSRF();
        
        $nombre = $this->sanitizeString($_POST['nombre'] ?? '');
        $ciudad = $this->sanitizeString($_POST['ciudad'] ?? '');

        if (empty($nombre) || empty($ciudad)) {
            $this->jsonResponse(['success' => false, 'message' => 'Todos los campos son obligatorios.'], 400);
        }

        $userModel = $this->model('User');
        if ($userModel->updateProfile($_SESSION['user_id'], $nombre, $ciudad)) {
            $_SESSION['user_name'] = $nombre; // Actualizar sesión
            $this->jsonResponse(['success' => true, 'message' => 'Perfil actualizado correctamente.']);
        } else {
            $this->jsonResponse(['success' => false, 'message' => 'Error al actualizar.'], 500);
        }
    }

    public function uploadPhoto() {
        $this->requireAuth();
        $this->validateCSRF();
        
        if (!isset($_FILES['foto_perfil']) || $_FILES['foto_perfil']['error'] !== UPLOAD_ERR_OK) {
            $this->jsonResponse(['success' => false, 'message' => 'Error al subir la imagen.'], 400);
        }

        $fileTmpPath = $_FILES['foto_perfil']['tmp_name'];
        $fileName = $_FILES['foto_perfil']['name'];
        $fileSize = $_FILES['foto_perfil']['size'];
        $fileType = $_FILES['foto_perfil']['type'];
        
        $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
        if (!in_array($fileType, $allowedTypes)) {
            $this->jsonResponse(['success' => false, 'message' => 'Tipo de archivo no permitido. Solo JPG, PNG o WEBP.'], 400);
        }

        if ($fileSize > 2 * 1024 * 1024) {
            $this->jsonResponse(['success' => false, 'message' => 'El archivo no puede exceder 2MB.'], 400);
        }

        $extension = pathinfo($fileName, PATHINFO_EXTENSION);
        $newFileName = 'profile_' . $_SESSION['user_id'] . '_' . time() . '.' . $extension;
        $destPath = APP_ROOT . '/../public/images/profiles/' . $newFileName;

        if (move_uploaded_file($fileTmpPath, $destPath)) {
            $userModel = $this->model('User');
            $userModel->updateProfilePicture($_SESSION['user_id'], '/images/profiles/' . $newFileName);
            $this->jsonResponse(['success' => true, 'message' => 'Foto de perfil actualizada.', 'foto_perfil' => '/images/profiles/' . $newFileName]);
        } else {
            $this->jsonResponse(['success' => false, 'message' => 'Error al guardar la imagen en el servidor.'], 500);
        }
    }
    public function updateStats() {
        $this->requireAuth();
        $this->validateCSRF();
        
        $stats = [
            'forehand' => intval($_POST['forehand'] ?? 50),
            'backhand' => intval($_POST['backhand'] ?? 50),
            'dropshot' => intval($_POST['dropshot'] ?? 50),
            'volley' => intval($_POST['volley'] ?? 50),
            'smash' => intval($_POST['smash'] ?? 50)
        ];

        // Validar que estén entre 0 y 100
        foreach ($stats as $key => $value) {
            if ($value < 0 || $value > 100) {
                $this->jsonResponse(['success' => false, 'message' => "Valor de $key inválido."], 400);
            }
        }

        $userModel = $this->model('User');
        if ($userModel->updateStats($_SESSION['user_id'], $stats)) {
            $this->jsonResponse(['success' => true, 'message' => 'Estadísticas actualizadas correctamente.']);
        } else {
            $this->jsonResponse(['success' => false, 'message' => 'Error al actualizar las estadísticas.'], 500);
        }
    }

    public function changePassword() {
        $this->requireAuth();
        $this->validateCSRF();
        
        $oldPassword = $_POST['old_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';

        if (empty($oldPassword) || empty($newPassword)) {
            $this->jsonResponse(['success' => false, 'message' => 'Ambos campos son obligatorios.'], 400);
        }

        if (strlen($newPassword) < 6) {
            $this->jsonResponse(['success' => false, 'message' => 'La nueva contraseña debe tener al menos 6 caracteres.'], 400);
        }

        $userModel = $this->model('User');
        $currentHash = $userModel->getPasswordHash($_SESSION['user_id']);

        if (!$currentHash || !password_verify($oldPassword, $currentHash)) {
            $this->jsonResponse(['success' => false, 'message' => 'La contraseña antigua no es correcta.'], 401);
        }

        $newHash = password_hash($newPassword, PASSWORD_BCRYPT);
        if ($userModel->updatePassword($_SESSION['user_id'], $newHash)) {
            $this->jsonResponse(['success' => true, 'message' => 'Contraseña actualizada correctamente.']);
        } else {
            $this->jsonResponse(['success' => false, 'message' => 'Error al actualizar la contraseña.'], 500);
        }
    }
}
