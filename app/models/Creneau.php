<?php

require_once __DIR__ . '/../../core/Model.php';

class Creneau extends Model {
    public function findAll() {
        $stmt = $this->pdo->query("SELECT * FROM creneaux ORDER BY heure_debut");
        return $stmt->fetchAll();
    }

    public function findById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM creneaux WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function findAvailable($salleId, $date) {
        $stmt = $this->pdo->prepare("
            SELECT c.* 
            FROM creneaux c 
            WHERE c.id NOT IN (
                SELECT r.creneau_id 
                FROM reservations r 
                WHERE r.salle_id = ? 
                AND r.date_reservation = ? 
                AND r.statut = 'confirmee'
            )
            ORDER BY c.heure_debut
        ");
        $stmt->execute([$salleId, $date]);
        return $stmt->fetchAll();
    }

    public function create($data) {
        $stmt = $this->pdo->prepare("INSERT INTO creneaux (heure_debut, heure_fin, libelle) VALUES (?, ?, ?)");
        return $stmt->execute([
            $data['heure_debut'],
            $data['heure_fin'],
            $data['libelle']
        ]);
    }

    public function update($id, $data) {
        $stmt = $this->pdo->prepare("UPDATE creneaux SET heure_debut = ?, heure_fin = ?, libelle = ? WHERE id = ?");
        return $stmt->execute([
            $data['heure_debut'],
            $data['heure_fin'],
            $data['libelle'],
            $id
        ]);
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM creneaux WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function isAvailable($salleId, $date, $creneauId) {
        $stmt = $this->pdo->prepare("
            SELECT COUNT(*) as count 
            FROM reservations 
            WHERE salle_id = ? 
            AND date_reservation = ? 
            AND creneau_id = ? 
            AND statut = 'confirmee'
        ");
        $stmt->execute([$salleId, $date, $creneauId]);
        $result = $stmt->fetch();
        return $result['count'] == 0;
    }
}
