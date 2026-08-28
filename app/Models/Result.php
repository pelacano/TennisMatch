<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class Result {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function create($data) {
        $stmt = $this->db->prepare("INSERT INTO resultados 
            (partido_id, set1_local, set1_visitante, set2_local, set2_visitante, set3_local, set3_visitante, ganador_id) 
            VALUES 
            (:partido_id, :s1_l, :s1_v, :s2_l, :s2_v, :s3_l, :s3_v, :ganador_id)");
            
        return $stmt->execute([
            'partido_id' => $data['partido_id'],
            's1_l' => $data['set1_local'],
            's1_v' => $data['set1_visitante'],
            's2_l' => $data['set2_local'],
            's2_v' => $data['set2_visitante'],
            's3_l' => $data['set3_local'] ?? null,
            's3_v' => $data['set3_visitante'] ?? null,
            'ganador_id' => $data['ganador_id']
        ]);
    }

    public function findByMatch($partido_id) {
        $stmt = $this->db->prepare("SELECT * FROM resultados WHERE partido_id = :partido_id LIMIT 1");
        $stmt->execute(['partido_id' => $partido_id]);
        return $stmt->fetch();
    }
    
    public function validate($resultado_id) {
        $stmt = $this->db->prepare("UPDATE resultados SET validado = TRUE WHERE id = :id");
        return $stmt->execute(['id' => $resultado_id]);
    }

    public function getUserHistory($userId) {
        $stmt = $this->db->prepare("SELECT r.*, p.fecha, p.hora, p.creador_id, pi.nombre as ubicacion_nombre,
                                   (SELECT u.nombre FROM inscripciones i JOIN usuarios u ON i.usuario_id = u.id WHERE i.partido_id = p.id AND i.usuario_id != :uid1 LIMIT 1) as oponente_nombre,
                                   (SELECT u.id FROM inscripciones i JOIN usuarios u ON i.usuario_id = u.id WHERE i.partido_id = p.id AND i.usuario_id != :uid2 LIMIT 1) as oponente_id
                                   FROM resultados r
                                   JOIN partidos p ON r.partido_id = p.id
                                   JOIN pistas pi ON p.ubicacion_id = pi.id
                                   JOIN inscripciones i ON p.id = i.partido_id
                                   WHERE i.usuario_id = :uid3
                                   ORDER BY p.fecha DESC, p.hora DESC");
        $stmt->execute([
            'uid1' => $userId,
            'uid2' => $userId,
            'uid3' => $userId
        ]);
        return $stmt->fetchAll();
    }
}
