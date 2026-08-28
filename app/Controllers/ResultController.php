<?php
namespace App\Controllers;

use App\Core\Controller;

class ResultController extends Controller {

    public function submit() {
        $this->requireAuth();
        $this->validateCSRF();

        $partido_id = intval($_POST['partido_id'] ?? 0);
        
        if (!$partido_id) {
            $this->jsonResponse(['success' => false, 'message' => 'ID de partido inválido.'], 400);
        }

        $matchModel = $this->model('MatchModel');
        $match = $matchModel->findById($partido_id);

        // Solo el creador del partido puede subir el resultado
        if ($match['creador_id'] != $_SESSION['user_id']) {
            $this->jsonResponse(['success' => false, 'message' => 'Solo el creador puede subir el resultado.'], 403);
        }

        $data = [
            'partido_id' => $partido_id,
            'set1_local' => intval($_POST['set1_local'] ?? 0),
            'set1_visitante' => intval($_POST['set1_visitante'] ?? 0),
            'set2_local' => intval($_POST['set2_local'] ?? 0),
            'set2_visitante' => intval($_POST['set2_visitante'] ?? 0),
            'set3_local' => isset($_POST['set3_local']) && $_POST['set3_local'] !== '' ? intval($_POST['set3_local']) : null,
            'set3_visitante' => isset($_POST['set3_visitante']) && $_POST['set3_visitante'] !== '' ? intval($_POST['set3_visitante']) : null,
            'ganador_id' => intval($_POST['ganador_id'] ?? 0)
        ];

        $resultModel = $this->model('Result');
        
        if ($resultModel->create($data)) {
            // Actualizar estado del partido a finalizado
            $matchModel->updateStatus($partido_id, 'finalizado');

            // Registrar actividad
            $activityModel = $this->model('Activity');
            $activityModel->log($_SESSION['user_id'], 'resultado_subido', $partido_id, [
                'ubicacion' => $match['ubicacion_nombre'] ?? '',
                'ganador_id' => $data['ganador_id']
            ]);

            $this->jsonResponse(['success' => true, 'message' => 'Resultado registrado con éxito.']);
        } else {
            $this->jsonResponse(['success' => false, 'message' => 'Error al guardar el resultado.'], 500);
        }
    }

    public function history() {
        $this->requireAuth();
        $resultModel = $this->model('Result');
        $history = $resultModel->getUserHistory($_SESSION['user_id']);
        $this->jsonResponse(['success' => true, 'data' => $history]);
    }
}
