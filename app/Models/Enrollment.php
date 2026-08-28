<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class Enrollment {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function join($partido_id, $usuario_id) {
        try {
            $stmt = $this->db->prepare("INSERT INTO inscripciones (partido_id, usuario_id) VALUES (:partido_id, :usuario_id)");
            return $stmt->execute([
                'partido_id' => $partido_id,
                'usuario_id' => $usuario_id
            ]);
        } catch (\PDOException $e) {
            // Manejar error de clave única (ya inscrito)
            if ($e->getCode() == 23000) {
                return false;
            }
            throw $e;
        }
    }

    public function leave($partido_id, $usuario_id) {
        $stmt = $this->db->prepare("DELETE FROM inscripciones WHERE partido_id = :partido_id AND usuario_id = :usuario_id");
        return $stmt->execute([
            'partido_id' => $partido_id,
            'usuario_id' => $usuario_id
        ]);
    }

    public function isJoined($partido_id, $usuario_id) {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM inscripciones WHERE partido_id = :partido_id AND usuario_id = :usuario_id");
        $stmt->execute([
            'partido_id' => $partido_id,
            'usuario_id' => $usuario_id
        ]);
        return $stmt->fetchColumn() > 0;
    }

    public function getByMatch($partido_id) {
        $stmt = $this->db->prepare("SELECT i.*, u.nombre, u.nivel 
                                  FROM inscripciones i 
                                  JOIN usuarios u ON i.usuario_id = u.id 
                                  WHERE i.partido_id = :partido_id");
        $stmt->execute(['partido_id' => $partido_id]);
        return $stmt->fetchAll();
    }
}
