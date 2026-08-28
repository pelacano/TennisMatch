<?php
namespace App\Controllers;

use App\Core\Controller;

class TournamentController extends Controller {

    public function index() {
        $tournamentModel = $this->model('Tournament');
        $userId = $_SESSION['user_id'] ?? null;
        $tournaments = $tournamentModel->getAll($userId);
        $this->jsonResponse(['success' => true, 'data' => $tournaments]);
    }

    public function get($id) {
        $tournamentModel = $this->model('Tournament');
        $tournament = $tournamentModel->findById($id);

        if (!$tournament) {
            $this->jsonResponse(['success' => false, 'message' => 'Torneo no encontrado.'], 404);
        }

        $bracket = $tournamentModel->getBracket($id);
        $isRegistered = false;
        if (isset($_SESSION['user_id'])) {
            $inscritos = $tournamentModel->getInscritos($id);
            foreach ($inscritos as $ins) {
                if ($ins['id'] == $_SESSION['user_id']) {
                    $isRegistered = true;
                    break;
                }
            }
        }

        $this->jsonResponse([
            'success' => true, 
            'data' => [
                'tournament' => $tournament,
                'bracket' => $bracket,
                'isRegistered' => $isRegistered
            ]
        ]);
    }

    public function register() {
        error_log("Tournament register called");
        $this->requireAuth();
        $this->validateCSRF();

        $tournamentId = intval($_POST['tournament_id'] ?? 0);
        error_log("Registering for tournament ID: " . $tournamentId);
        
        if (!$tournamentId) {
            error_log("Invalid tournament ID");
            $this->jsonResponse(['success' => false, 'message' => 'ID de torneo inválido.'], 400);
        }

        $tournamentModel = $this->model('Tournament');
        $tournament = $tournamentModel->findById($tournamentId);
        
        if (!$tournament || $tournament['estado'] !== 'registro') {
            error_log("Tournament not found or not in registration state");
            $this->jsonResponse(['success' => false, 'message' => 'El registro para este torneo está cerrado.'], 400);
        }

        $userModel = $this->model('User');
        $user = $userModel->findById($_SESSION['user_id']);
        error_log("User level: " . $user['nivel'] . ", Tournament levels: " . $tournament['nivel_min'] . "-" . $tournament['nivel_max']);

        if ($user['nivel'] < $tournament['nivel_min'] || $user['nivel'] > $tournament['nivel_max']) {
            error_log("User level mismatch");
            $this->jsonResponse(['success' => false, 'message' => 'Tu nivel no cumple los requisitos del torneo.'], 403);
        }

        try {
            if ($tournamentModel->registerUser($tournamentId, $_SESSION['user_id'])) {
                error_log("Registration successful");
                // Registrar en el feed de actividad
                $activityModel = $this->model('Activity');
                $activityModel->log(
                    $_SESSION['user_id'], 
                    'torneo_inscrito', 
                    $tournamentId, 
                    ['torneo_nombre' => $tournament['nombre']]
                );

                $this->jsonResponse(['success' => true, 'message' => 'Inscripción realizada con éxito.']);
            } else {
                error_log("Registration failed (already registered)");
                $this->jsonResponse(['success' => false, 'message' => 'Ya estás inscrito en este torneo.'], 400);
            }
        } catch (\Exception $e) {
            error_log("Database error during tournament registration: " . $e->getMessage());
            $this->jsonResponse(['success' => false, 'message' => 'Error en el servidor al procesar la inscripción.'], 500);
        }
    }
}
