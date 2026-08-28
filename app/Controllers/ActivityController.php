<?php
namespace App\Controllers;

use App\Core\Controller;

class ActivityController extends Controller {

    /**
     * GET /api/activity — Obtener el feed de actividad
     */
    public function feed() {
        $limit = intval($_GET['limit'] ?? 30);
        $offset = intval($_GET['offset'] ?? 0);

        // Limitar para evitar abusos
        $limit = min($limit, 50);

        $activityModel = $this->model('Activity');
        $feed = $activityModel->getFeed($limit, $offset);

        $this->jsonResponse(['success' => true, 'data' => $feed]);
    }
}
