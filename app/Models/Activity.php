<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class Activity {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Registrar un nuevo evento de actividad
     */
    public function log($usuarioId, $tipo, $referenciaId = null, $datosExtra = null) {
        $stmt = $this->db->prepare(
            "INSERT INTO actividad (usuario_id, tipo, referencia_id, datos_extra) 
             VALUES (:usuario_id, :tipo, :referencia_id, :datos_extra)"
        );
        $stmt->execute([
            'usuario_id' => $usuarioId,
            'tipo' => $tipo,
            'referencia_id' => $referenciaId,
            'datos_extra' => $datosExtra ? json_encode($datosExtra) : null
        ]);
        return $this->db->lastInsertId();
    }

    /**
     * Obtener el feed de actividad con datos del usuario
     */
    public function getFeed($limit = 30, $offset = 0) {
        $stmt = $this->db->prepare(
            "SELECT a.*, u.nombre as usuario_nombre, u.foto_perfil
             FROM actividad a
             JOIN usuarios u ON a.usuario_id = u.id
             ORDER BY a.creado_en DESC
             LIMIT :lim OFFSET :off"
        );
        $stmt->bindValue(':lim', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':off', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
