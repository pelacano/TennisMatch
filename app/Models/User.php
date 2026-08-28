<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class User {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function findByEmail($email) {
        $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE email = :email LIMIT 1");
        $stmt->execute(['email' => $email]);
        return $stmt->fetch();
    }

    public function findById($id) {
        $stmt = $this->db->prepare("SELECT id, nombre, email, nivel, ciudad, rol, foto_perfil, stat_forehand, stat_backhand, stat_dropshot, stat_volley, stat_smash, fecha_registro FROM usuarios WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function getPasswordHash($id) {
        $stmt = $this->db->prepare("SELECT password FROM usuarios WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        $user = $stmt->fetch();
        return $user ? $user['password'] : null;
    }

    public function updatePassword($id, $newPasswordHash) {
        $stmt = $this->db->prepare("UPDATE usuarios SET password = :password WHERE id = :id");
        return $stmt->execute([
            'id' => $id,
            'password' => $newPasswordHash
        ]);
    }

    public function updateProfilePicture($id, $fileName) {
        $stmt = $this->db->prepare("UPDATE usuarios SET foto_perfil = :foto_perfil WHERE id = :id");
        return $stmt->execute([
            'id' => $id,
            'foto_perfil' => $fileName
        ]);
    }

    public function create($nombre, $email, $password, $ciudad, $nivel = 1.0) {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        
        $stmt = $this->db->prepare("INSERT INTO usuarios (nombre, email, password, ciudad, nivel) VALUES (:nombre, :email, :password, :ciudad, :nivel)");
        return $stmt->execute([
            'nombre' => $nombre,
            'email' => $email,
            'password' => $hash,
            'ciudad' => $ciudad,
            'nivel' => $nivel
        ]);
    }

    public function updateProfile($id, $nombre, $ciudad) {
        $stmt = $this->db->prepare("UPDATE usuarios SET nombre = :nombre, ciudad = :ciudad WHERE id = :id");
        return $stmt->execute([
            'id' => $id,
            'nombre' => $nombre,
            'ciudad' => $ciudad
        ]);
    }

    public function updateNivel($id, $nuevoNivel) {
        $stmt = $this->db->prepare("UPDATE usuarios SET nivel = :nivel WHERE id = :id");
        return $stmt->execute([
            'id' => $id,
            'nivel' => $nuevoNivel
        ]);
    }
    public function updateStats($id, $stats) {
        $stmt = $this->db->prepare("UPDATE usuarios SET 
            stat_forehand = :forehand, 
            stat_backhand = :backhand, 
            stat_dropshot = :dropshot, 
            stat_volley = :volley, 
            stat_smash = :smash 
            WHERE id = :id");
        
        return $stmt->execute([
            'id' => $id,
            'forehand' => $stats['forehand'],
            'backhand' => $stats['backhand'],
            'dropshot' => $stats['dropshot'],
            'volley' => $stats['volley'],
            'smash' => $stats['smash']
        ]);
    }

    /**
     * Obtener el ranking global de jugadores con estadísticas calculadas
     */
    public function getRanking() {
        $stmt = $this->db->prepare(
            "SELECT u.id, u.nombre, u.nivel, u.ciudad, u.foto_perfil, u.fecha_registro,
                    COALESCE(wins.total, 0) as victorias,
                    COALESCE(losses.total, 0) as derrotas,
                    COALESCE(played.total, 0) as partidos_jugados
             FROM usuarios u
             LEFT JOIN (
                 SELECT r.ganador_id, COUNT(*) as total 
                 FROM resultados r 
                 GROUP BY r.ganador_id
             ) wins ON wins.ganador_id = u.id
             LEFT JOIN (
                 SELECT i.usuario_id, COUNT(*) as total
                 FROM inscripciones i
                 JOIN resultados r ON i.partido_id = r.partido_id
                 WHERE i.usuario_id != r.ganador_id
                 GROUP BY i.usuario_id
             ) losses ON losses.usuario_id = u.id
             LEFT JOIN (
                 SELECT i.usuario_id, COUNT(*) as total
                 FROM inscripciones i
                 JOIN resultados r ON i.partido_id = r.partido_id
                 GROUP BY i.usuario_id
             ) played ON played.usuario_id = u.id
             ORDER BY victorias DESC, u.nivel DESC, u.nombre ASC"
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getAll() {
        $stmt = $this->db->prepare("SELECT id, nombre, email, nivel, ciudad, rol, fecha_registro FROM usuarios ORDER BY id DESC");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function delete($id) {
        // Manually handle tournament entries that don't have CASCADE
        $this->db->prepare("UPDATE torneo_cuadros SET jugador1_id = NULL WHERE jugador1_id = :id")->execute(['id' => $id]);
        $this->db->prepare("UPDATE torneo_cuadros SET jugador2_id = NULL WHERE jugador2_id = :id")->execute(['id' => $id]);
        $this->db->prepare("UPDATE torneo_cuadros SET ganador_id = NULL WHERE ganador_id = :id")->execute(['id' => $id]);
        
        $stmt = $this->db->prepare("DELETE FROM usuarios WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}
