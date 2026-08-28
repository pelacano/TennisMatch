<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class MatchModel { // 'Match' es una palabra reservada en PHP 8
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll($filters = [], $currentUserId = null) {
        $sql = "SELECT p.*, u.nombre as creador_nombre, pi.nombre as ubicacion_nombre, pi.imagen as ubicacion_imagen, 
                (SELECT COUNT(*) FROM inscripciones i WHERE i.partido_id = p.id) as num_inscritos";
        
        $params = [];
        
        if ($currentUserId) {
            $sql .= ", (SELECT COUNT(*) FROM inscripciones i WHERE i.partido_id = p.id AND i.usuario_id = :current_user_id) as is_joined";
            $params['current_user_id'] = $currentUserId;
        } else {
            $sql .= ", 0 as is_joined";
        }

        $sql .= " FROM partidos p 
                JOIN usuarios u ON p.creador_id = u.id 
                JOIN pistas pi ON p.ubicacion_id = pi.id 
                WHERE 1=1";

        if (isset($filters['estado'])) {
            $sql .= " AND p.estado = :estado";
            $params['estado'] = $filters['estado'];
        }

        if (isset($filters['comunidad'])) {
            $sql .= " AND pi.comunidad = :comunidad";
            $params['comunidad'] = $filters['comunidad'];
        }

        if (isset($filters['ciudad'])) {
            $sql .= " AND pi.ciudad = :ciudad";
            $params['ciudad'] = $filters['ciudad'];
        }

        if (isset($filters['fecha_desde'])) {
            $sql .= " AND p.fecha >= :fecha_desde";
            $params['fecha_desde'] = $filters['fecha_desde'];
        }

        $sql .= " ORDER BY p.fecha ASC, p.hora ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function findById($id) {
        $stmt = $this->db->prepare("SELECT p.*, u.nombre as creador_nombre, pi.nombre as ubicacion_nombre, pi.direccion, pi.imagen as ubicacion_imagen 
                                  FROM partidos p 
                                  JOIN usuarios u ON p.creador_id = u.id 
                                  JOIN pistas pi ON p.ubicacion_id = pi.id 
                                  WHERE p.id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function create($creador_id, $fecha, $hora, $ubicacion_id, $nivel_min, $nivel_max) {
        $stmt = $this->db->prepare("INSERT INTO partidos (creador_id, fecha, hora, ubicacion_id, nivel_min, nivel_max) 
                                  VALUES (:creador_id, :fecha, :hora, :ubicacion_id, :nivel_min, :nivel_max)");
        $stmt->execute([
            'creador_id' => $creador_id,
            'fecha' => $fecha,
            'hora' => $hora,
            'ubicacion_id' => $ubicacion_id,
            'nivel_min' => $nivel_min,
            'nivel_max' => $nivel_max
        ]);
        
        return $this->db->lastInsertId();
    }

    public function updateStatus($id, $estado) {
        $stmt = $this->db->prepare("UPDATE partidos SET estado = :estado WHERE id = :id");
        return $stmt->execute([
            'id' => $id,
            'estado' => $estado
        ]);
    }
    public function getUserMatchesForResults($userId) {
        $stmt = $this->db->prepare("SELECT p.*, pi.nombre as ubicacion_nombre, 
                                  (SELECT COUNT(*) FROM inscripciones i WHERE i.partido_id = p.id) as num_inscritos,
                                  (SELECT u.nombre FROM inscripciones i JOIN usuarios u ON i.usuario_id = u.id WHERE i.partido_id = p.id AND i.usuario_id != p.creador_id LIMIT 1) as oponente_nombre,
                                  (SELECT u.id FROM inscripciones i JOIN usuarios u ON i.usuario_id = u.id WHERE i.partido_id = p.id AND i.usuario_id != p.creador_id LIMIT 1) as oponente_id
                                  FROM partidos p 
                                  JOIN pistas pi ON p.ubicacion_id = pi.id 
                                  LEFT JOIN resultados r ON p.id = r.partido_id
                                  WHERE p.creador_id = :userId 
                                  AND p.estado IN ('abierto', 'cerrado')
                                  AND r.id IS NULL
                                  ORDER BY p.fecha DESC, p.hora DESC");
        $stmt->execute(['userId' => $userId]);
        return $stmt->fetchAll();
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM partidos WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}
