<?php
namespace App\Controllers;

use App\Core\Controller;

class PlayerController extends Controller {

    /**
     * GET /api/player/{id} — Obtener perfil público de un jugador con stats
     */
    public function getProfile($id) {
        $id = intval($id);

        $userModel = $this->model('User');
        $user = $userModel->findById($id);

        if (!$user) {
            $this->jsonResponse(['success' => false, 'message' => 'Jugador no encontrado.'], 404);
        }

        // Obtener historial de resultados
        $resultModel = $this->model('Result');
        $history = $resultModel->getUserHistory($id);

        // Calcular estadísticas
        $wins = 0;
        $losses = 0;
        foreach ($history as $match) {
            if ($match['ganador_id'] == $id) {
                $wins++;
            } else {
                $losses++;
            }
        }

        $totalPlayed = $wins + $losses;
        $winRate = $totalPlayed > 0 ? round(($wins / $totalPlayed) * 100) : 0;

        // Racha actual
        $streak = 0;
        $streakType = null;
        foreach ($history as $match) {
            $isWin = $match['ganador_id'] == $id;
            if ($streakType === null) {
                $streakType = $isWin ? 'win' : 'loss';
                $streak = 1;
            } elseif (($isWin && $streakType === 'win') || (!$isWin && $streakType === 'loss')) {
                $streak++;
            } else {
                break;
            }
        }

        $this->jsonResponse([
            'success' => true,
            'data' => [
                'player' => $user,
                'stats' => [
                    'victorias' => $wins,
                    'derrotas' => $losses,
                    'partidos_jugados' => $totalPlayed,
                    'win_rate' => $winRate,
                    'racha' => $streak,
                    'racha_tipo' => $streakType ?? 'none'
                ],
                'history' => $history
            ]
        ]);
    }

    /**
     * GET /api/ranking — Obtener el ranking global
     */
    public function ranking() {
        $userModel = $this->model('User');
        $ranking = $userModel->getRanking();

        $this->jsonResponse(['success' => true, 'data' => $ranking]);
    }
}
