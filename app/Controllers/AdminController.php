<?php
namespace App\Controllers;

use App\Core\Controller;

class AdminController extends Controller {

    public function __construct() {
        // Enforce admin privileges for all methods in this controller
        if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
            $this->jsonResponse(['success' => false, 'message' => 'No autorizado'], 403);
        }
    }

    public function getUsers() {
        $userModel = $this->model('User');
        $users = $userModel->getAll();
        $this->jsonResponse(['success' => true, 'data' => $users]);
    }

    public function deleteUser($id) {
        $this->validateCSRF();
        
        if ($id == $_SESSION['user_id']) {
            $this->jsonResponse(['success' => false, 'message' => 'No puedes borrar tu propia cuenta'], 400);
        }

        $userModel = $this->model('User');
        if ($userModel->delete($id)) {
            $this->jsonResponse(['success' => true, 'message' => 'Usuario borrado correctamente']);
        } else {
            $this->jsonResponse(['success' => false, 'message' => 'Error al borrar el usuario'], 500);
        }
    }

    public function getTournaments() {
        $tournamentModel = $this->model('Tournament');
        $tournaments = $tournamentModel->getAll();
        $this->jsonResponse(['success' => true, 'data' => $tournaments]);
    }

    public function createTournament() {
        $this->validateCSRF();

        $data = [
            'nombre' => $this->sanitizeString($_POST['nombre'] ?? ''),
            'nivel_min' => floatval($_POST['nivel_min'] ?? 1.0),
            'nivel_max' => floatval($_POST['nivel_max'] ?? 10.0),
            'pista_id' => intval($_POST['pista_id'] ?? 0),
            'fecha_inicio' => $this->sanitizeString($_POST['fecha_inicio'] ?? '')
        ];

        if (empty($data['nombre']) || empty($data['fecha_inicio']) || empty($data['pista_id'])) {
            $this->jsonResponse(['success' => false, 'message' => 'Faltan campos obligatorios'], 400);
        }

        $tournamentModel = $this->model('Tournament');
        if ($tournamentModel->create($data)) {
            $this->jsonResponse(['success' => true, 'message' => 'Torneo creado correctamente']);
        } else {
            $this->jsonResponse(['success' => false, 'message' => 'Error al crear el torneo'], 500);
        }
    }

    public function getMatches() {
        $matchModel = $this->model('MatchModel');
        $matches = $matchModel->getAll();
        $this->jsonResponse(['success' => true, 'data' => $matches]);
    }

    public function deleteMatch($id) {
        $this->validateCSRF();
        
        $matchModel = $this->model('MatchModel');
        if ($matchModel->delete($id)) {
            $this->jsonResponse(['success' => true, 'message' => 'Partido eliminado correctamente']);
        } else {
            $this->jsonResponse(['success' => false, 'message' => 'Error al eliminar el partido'], 500);
        }
    }
}
