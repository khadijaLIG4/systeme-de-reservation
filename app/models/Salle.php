<?php

require_once __DIR__ . '/../../core/Model.php';

class Salle extends Model {
    public function findAll($filters = []) {
        $sql = "SELECT * FROM salles WHERE 1=1";
        $params = [];

        if (!empty($filters['search'])) {
            $sql .= " AND (nom LIKE ? OR description LIKE ? OR equipements LIKE ?)";
            $search = "%{$filters['search']}%";
            $params = array_merge($params, [$search, $search, $search]);
        }

        if (!empty($filters['type'])) {
            $sql .= " AND type_salle = ?";
            $params[] = $filters['type'];
        }

        $sql .= " ORDER BY nom";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function findById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM salles WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($data) {
        $stmt = $this->pdo->prepare("INSERT INTO salles (nom, description, capacite, type_salle, equipements) VALUES (?, ?, ?, ?, ?)");
        return $stmt->execute([
            $data['nom'],
            $data['description'],
            $data['capacite'],
            $data['type_salle'],
            $data['equipements']
        ]);
    }

    public function update($id, $data) {
        $stmt = $this->pdo->prepare("UPDATE salles SET nom = ?, description = ?, capacite = ?, type_salle = ?, equipements = ? WHERE id = ?");
        return $stmt->execute([
            $data['nom'],
            $data['description'],
            $data['capacite'],
            $data['type_salle'],
            $data['equipements'],
            $id
        ]);
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM salles WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function countReservations($id) {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) as count FROM reservations WHERE salle_id = ?");
        $stmt->execute([$id]);
        $result = $stmt->fetch();
        return $result['count'];
    }

    public function getTypes() {
        $stmt = $this->pdo->query("SELECT DISTINCT type_salle FROM salles ORDER BY type_salle");
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    public function existsByName($nom, $excludeId = null) {
        $sql = "SELECT COUNT(*) as count FROM salles WHERE nom = ?";
        $params = [$nom];

        if ($excludeId) {
            $sql .= " AND id != ?";
            $params[] = $excludeId;
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        $result = $stmt->fetch();
        return $result['count'] > 0;
    }
}
