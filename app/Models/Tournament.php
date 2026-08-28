<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class Tournament {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll($userId = null) {
        $sql = "SELECT t.*, p.nombre as pista_nombre, p.ciudad, p.comunidad,
                (SELECT COUNT(*) FROM torneo_inscripciones WHERE torneo_id = t.id) as inscritos";
        
        $params = [];
        if ($userId) {
            $sql .= ", (SELECT COUNT(*) FROM torneo_inscripciones WHERE torneo_id = t.id AND usuario_id = :uid) as is_registered";
            $params['uid'] = $userId;
        } else {
            $sql .= ", 0 as is_registered";
        }

        $sql .= " FROM torneos t
                  JOIN pistas p ON t.pista_id = p.id
                  ORDER BY t.fecha_inicio ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function findById($id) {
        $stmt = $this->db->prepare("SELECT t.*, p.nombre as pista_nombre, p.ciudad, p.comunidad 
                                  FROM torneos t 
                                  JOIN pistas p ON t.pista_id = p.id 
                                  WHERE t.id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function registerUser($tournamentId, $userId) {
        // Verificar si ya está inscrito
        $stmt = $this->db->prepare("SELECT id FROM torneo_inscripciones WHERE torneo_id = :tid AND usuario_id = :uid");
        $stmt->execute(['tid' => $tournamentId, 'uid' => $userId]);
        if ($stmt->fetch()) return false;

        // Inscribir
        $stmt = $this->db->prepare("INSERT INTO torneo_inscripciones (torneo_id, usuario_id) VALUES (:tid, :uid)");
        $result = $stmt->execute(['tid' => $tournamentId, 'uid' => $userId]);

        // Verificar si llegamos a 16 para generar el cuadro
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM torneo_inscripciones WHERE torneo_id = :tid");
        $stmt->execute(['tid' => $tournamentId]);
        $count = $stmt->fetchColumn();

        if ($count == 16) {
            $this->generateBracket($tournamentId);
        }

        return $result;
    }

    public function getInscritos($tournamentId) {
        $stmt = $this->db->prepare("SELECT u.nombre, u.id FROM torneo_inscripciones i 
                                  JOIN usuarios u ON i.usuario_id = u.id 
                                  WHERE i.torneo_id = :tid");
        $stmt->execute(['tid' => $tournamentId]);
        return $stmt->fetchAll();
    }

    private function generateBracket($tournamentId) {
        $inscritos = $this->getInscritos($tournamentId);
        shuffle($inscritos); // Aleatorizar enfrentamientos

        // Ronda de 16 (8 enfrentamientos)
        for ($i = 0; $i < 8; $i++) {
            $p1 = $inscritos[$i*2];
            $p2 = $inscritos[$i*2 + 1];
            
            $stmt = $this->db->prepare("INSERT INTO torneo_cuadros (torneo_id, ronda, posicion, jugador1_id, jugador2_id) 
                                      VALUES (:tid, 16, :pos, :p1, :p2)");
            $stmt->execute([
                'tid' => $tournamentId,
                'pos' => $i + 1,
                'p1' => $p1['id'],
                'p2' => $p2['id']
            ]);
        }

        // Crear huecos para las siguientes rondas
        // Octavos (8 huecos) -> Cuartos (4 huecos) -> Semis (2 huecos) -> Final (1 hueco)
        // En este caso 16 -> 8 -> 4 -> 2 -> 1
        $rondas = [8, 4, 2];
        foreach ($rondas as $ronda) {
            for ($i = 0; $i < $ronda; $i++) {
                $stmt = $this->db->prepare("INSERT INTO torneo_cuadros (torneo_id, ronda, posicion) VALUES (:tid, :ronda, :pos)");
                $stmt->execute(['tid' => $tournamentId, 'ronda' => $ronda, 'pos' => $i + 1]);
            }
        }

        // Actualizar estado del torneo
        $stmt = $this->db->prepare("UPDATE torneos SET estado = 'en_curso' WHERE id = :tid");
        $stmt->execute(['tid' => $tournamentId]);
    }

    public function getBracket($tournamentId) {
        $stmt = $this->db->prepare("SELECT c.*, 
                                  u1.nombre as jugador1_nombre, 
                                  u2.nombre as jugador2_nombre,
                                  ug.nombre as ganador_nombre
                                  FROM torneo_cuadros c
                                  LEFT JOIN usuarios u1 ON c.jugador1_id = u1.id
                                  LEFT JOIN usuarios u2 ON c.jugador2_id = u2.id
                                  LEFT JOIN usuarios ug ON c.ganador_id = ug.id
                                  WHERE c.torneo_id = :tid
                                  ORDER BY c.ronda DESC, c.posicion ASC");
        $stmt->execute(['tid' => $tournamentId]);
        return $stmt->fetchAll();
    }

    public function create($data) {
        $stmt = $this->db->prepare("INSERT INTO torneos (nombre, nivel_min, nivel_max, pista_id, fecha_inicio, estado) 
                                    VALUES (:nombre, :nivel_min, :nivel_max, :pista_id, :fecha_inicio, 'registro')");
        return $stmt->execute([
            'nombre' => $data['nombre'],
            'nivel_min' => $data['nivel_min'],
            'nivel_max' => $data['nivel_max'],
            'pista_id' => $data['pista_id'],
            'fecha_inicio' => $data['fecha_inicio']
        ]);
    }
}
