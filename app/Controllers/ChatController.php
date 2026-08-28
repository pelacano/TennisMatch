<?php
namespace App\Controllers;

use App\Core\Controller;

class ChatController extends Controller {

    /**
     * GET /api/matches/{id}/chat — Obtener mensajes del chat de un partido
     */
    public function getMessages($matchId) {
        $this->requireAuth();

        $matchId = intval($matchId);

        // Verificar que el usuario está inscrito en este partido
        $enrollmentModel = $this->model('Enrollment');
        if (!$enrollmentModel->isJoined($matchId, $_SESSION['user_id'])) {
            $this->jsonResponse(['success' => false, 'message' => 'No estás inscrito en este partido.'], 403);
        }

        $sinceId = intval($_GET['since'] ?? 0);
        $chatModel = $this->model('ChatMessage');
        $messages = $chatModel->getByMatch($matchId, $sinceId);

        $this->jsonResponse(['success' => true, 'data' => $messages]);
    }

    /**
     * POST /api/matches/{id}/chat — Enviar un mensaje al chat de un partido
     */
    public function sendMessage($matchId) {
        $this->requireAuth();
        $this->validateCSRF();

        $matchId = intval($matchId);

        // Verificar que el usuario está inscrito
        $enrollmentModel = $this->model('Enrollment');
        if (!$enrollmentModel->isJoined($matchId, $_SESSION['user_id'])) {
            $this->jsonResponse(['success' => false, 'message' => 'No estás inscrito en este partido.'], 403);
        }

        $mensaje = trim($_POST['mensaje'] ?? '');
        if (empty($mensaje)) {
            $this->jsonResponse(['success' => false, 'message' => 'El mensaje no puede estar vacío.'], 400);
        }

        // Sanitizar pero permitir longitud razonable
        $mensaje = $this->sanitizeString(mb_substr($mensaje, 0, 500));

        $chatModel = $this->model('ChatMessage');
        $msgId = $chatModel->create($matchId, $_SESSION['user_id'], $mensaje);

        if ($msgId) {
            $this->jsonResponse(['success' => true, 'message' => 'Mensaje enviado.', 'id' => $msgId]);
        } else {
            $this->jsonResponse(['success' => false, 'message' => 'Error al enviar el mensaje.'], 500);
        }
    }
}
