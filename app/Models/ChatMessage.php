<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class ChatMessage {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Obtener mensajes de un partido, ordenados cronológicamente
     */
    public function getByMatch($partidoId, $sinceId = 0) {
        $sql = "SELECT m.*, u.nombre as usuario_nombre, u.foto_perfil 
                FROM mensajes_partido m 
                JOIN usuarios u ON m.usuario_id = u.id 
                WHERE m.partido_id = :partido_id";
        $params = ['partido_id' => $partidoId];

        if ($sinceId > 0) {
            $sql .= " AND m.id > :since_id";
            $params['since_id'] = $sinceId;
        }

        $sql .= " ORDER BY m.creado_en ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Enviar un nuevo mensaje
     */
    public function create($partidoId, $usuarioId, $mensaje) {
        $stmt = $this->db->prepare(
            "INSERT INTO mensajes_partido (partido_id, usuario_id, mensaje) VALUES (:partido_id, :usuario_id, :mensaje)"
        );
        $stmt->execute([
            'partido_id' => $partidoId,
            'usuario_id' => $usuarioId,
            'mensaje' => $mensaje
        ]);
        return $this->db->lastInsertId();
    }
}
