<?php
namespace App\Controllers;

use App\Core\Controller;

class MatchController extends Controller {

    public function index() {
        $matchModel = $this->model('MatchModel');
        $filters = [];
        
        if (isset($_GET['estado'])) {
            $filters['estado'] = $this->sanitizeString($_GET['estado']);
        }

        if (isset($_GET['comunidad']) && $_GET['comunidad'] !== '') {
            $filters['comunidad'] = $this->sanitizeString($_GET['comunidad']);
        }

        if (isset($_GET['ciudad']) && $_GET['ciudad'] !== '') {
            $filters['ciudad'] = $this->sanitizeString($_GET['ciudad']);
        }
        
        $userId = $_SESSION['user_id'] ?? null;
        $matches = $matchModel->getAll($filters, $userId);
        
        // Obtener pistas activas para el formulario de creación
        $courtModel = $this->model('Court');
        $courts = $courtModel->getAllActive();
        $communities = $courtModel->getCommunities();
        $cities = $courtModel->getCities($filters['comunidad'] ?? null);

        $this->jsonResponse(['success' => true, 'data' => ['matches' => $matches, 'courts' => $courts, 'communities' => $communities, 'cities' => $cities]]);
    }

    public function get($id) {
        $matchModel = $this->model('MatchModel');
        $match = $matchModel->findById($id);

        if (!$match) {
            $this->jsonResponse(['success' => false, 'message' => 'Partido no encontrado.'], 404);
        }

        $enrollmentModel = $this->model('Enrollment');
        $inscritos = $enrollmentModel->getByMatch($id);
        
        $isJoined = false;
        if (isset($_SESSION['user_id'])) {
            $isJoined = $enrollmentModel->isJoined($id, $_SESSION['user_id']);
        }

        $this->jsonResponse([
            'success' => true, 
            'data' => [
                'match' => $match, 
                'inscritos' => $inscritos,
                'isJoined' => $isJoined
            ]
        ]);
    }

    public function create() {
        $this->requireAuth();
        $this->validateCSRF();

        $fecha = $_POST['fecha'] ?? '';
        $hora = $_POST['hora'] ?? '';
        $ubicacion_id = intval($_POST['ubicacion_id'] ?? 0);
        $nivel_min = floatval($_POST['nivel_min'] ?? 1.0);
        $nivel_max = floatval($_POST['nivel_max'] ?? 10.0);

        if (empty($fecha) || empty($hora) || !$ubicacion_id) {
            $this->jsonResponse(['success' => false, 'message' => 'Faltan datos obligatorios.'], 400);
        }

        $matchModel = $this->model('MatchModel');
        $matchId = $matchModel->create($_SESSION['user_id'], $fecha, $hora, $ubicacion_id, $nivel_min, $nivel_max);

        if ($matchId) {
            // Inscribir automáticamente al creador
            $enrollmentModel = $this->model('Enrollment');
            $enrollmentModel->join($matchId, $_SESSION['user_id']);

            // Registrar actividad
            $courtModel = $this->model('Court');
            $court = $courtModel->findById($ubicacion_id);
            $courtName = $court ? $court['nombre'] : 'Pista';

            $activityModel = $this->model('Activity');
            $activityModel->log($_SESSION['user_id'], 'partido_creado', $matchId, [
                'fecha' => $fecha,
                'hora' => $hora,
                'ubicacion' => $courtName
            ]);

            $this->jsonResponse(['success' => true, 'message' => 'Partido creado.', 'match_id' => $matchId]);
        } else {
            $this->jsonResponse(['success' => false, 'message' => 'Error al crear el partido.'], 500);
        }
    }

    public function join() {
        $this->requireAuth();
        $this->validateCSRF();

        $partido_id = intval($_POST['partido_id'] ?? 0);

        if (!$partido_id) {
            $this->jsonResponse(['success' => false, 'message' => 'ID de partido no válido.'], 400);
        }

        $matchModel = $this->model('MatchModel');
        $match = $matchModel->findById($partido_id);

        if (!$match || $match['estado'] !== 'abierto') {
            $this->jsonResponse(['success' => false, 'message' => 'El partido no está disponible.'], 400);
        }

        $userModel = $this->model('User');
        $user = $userModel->findById($_SESSION['user_id']);

        if ($user['nivel'] < $match['nivel_min'] || $user['nivel'] > $match['nivel_max']) {
            $this->jsonResponse(['success' => false, 'message' => 'No cumples los requisitos de nivel para este partido.'], 403);
        }

        $enrollmentModel = $this->model('Enrollment');
        
        if ($enrollmentModel->isJoined($partido_id, $_SESSION['user_id'])) {
            $this->jsonResponse(['success' => false, 'message' => 'Ya estás inscrito en este partido.'], 400);
        }

        if ($enrollmentModel->join($partido_id, $_SESSION['user_id'])) {
            // Si hay 2 inscritos, marcar como cerrado
            $numInscritos = count($enrollmentModel->getByMatch($partido_id));
            if ($numInscritos >= 2) {
                $matchModel->updateStatus($partido_id, 'cerrado');
            }

            // Registrar actividad
            $activityModel = $this->model('Activity');
            $activityModel->log($_SESSION['user_id'], 'partido_unido', $partido_id, [
                'fecha' => $match['fecha'],
                'hora' => $match['hora'],
                'ubicacion' => $match['ubicacion_nombre'] ?? ''
            ]);

            $this->jsonResponse(['success' => true, 'message' => 'Te has inscrito en el partido.']);
        } else {
            $this->jsonResponse(['success' => false, 'message' => 'Error al procesar la inscripción.'], 500);
        }
    }
    public function pendingResults() {
        $this->requireAuth();
        $matchModel = $this->model('MatchModel');
        $matches = $matchModel->getUserMatchesForResults($_SESSION['user_id']);
        $this->jsonResponse(['success' => true, 'data' => $matches]);
    }
}
