<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class Court {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAllActive($filters = []) {
        $sql = "SELECT * FROM pistas WHERE activa = TRUE";
        $params = [];

        if (isset($filters['comunidad']) && $filters['comunidad'] !== '') {
            $sql .= " AND comunidad = :comunidad";
            $params['comunidad'] = $filters['comunidad'];
        }

        if (isset($filters['ciudad']) && $filters['ciudad'] !== '') {
            $sql .= " AND ciudad = :ciudad";
            $params['ciudad'] = $filters['ciudad'];
        }

        $sql .= " ORDER BY comunidad ASC, ciudad ASC, nombre ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getCommunities() {
        $stmt = $this->db->query("SELECT DISTINCT comunidad FROM pistas WHERE activa = TRUE ORDER BY comunidad ASC");
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    public function getCities($comunidad = null) {
        if ($comunidad) {
            $stmt = $this->db->prepare("SELECT DISTINCT ciudad FROM pistas WHERE activa = TRUE AND comunidad = :comunidad ORDER BY ciudad ASC");
            $stmt->execute(['comunidad' => $comunidad]);
        } else {
            $stmt = $this->db->query("SELECT DISTINCT ciudad FROM pistas WHERE activa = TRUE ORDER BY ciudad ASC");
        }
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    public function findById($id) {
        $stmt = $this->db->prepare("SELECT * FROM pistas WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }
}
