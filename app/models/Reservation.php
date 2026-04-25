<?php

require_once __DIR__ . '/../../core/Model.php';

class Reservation extends Model {
    public function findAll($filters = []) {
        $sql = "
            SELECT r.*, u.nom as utilisateur_nom, s.nom as salle_nom, c.libelle as creneau_libelle, c.heure_debut, c.heure_fin
            FROM reservations r
            JOIN utilisateurs u ON r.utilisateur_id = u.id
            JOIN salles s ON r.salle_id = s.id
            JOIN creneaux c ON r.creneau_id = c.id
            WHERE 1=1
        ";
        $params = [];

        if (!empty($filters['salle_id'])) {
            $sql .= " AND r.salle_id = ?";
            $params[] = $filters['salle_id'];
        }

        if (!empty($filters['utilisateur_id'])) {
            $sql .= " AND r.utilisateur_id = ?";
            $params[] = $filters['utilisateur_id'];
        }

        if (!empty($filters['date'])) {
            $sql .= " AND r.date_reservation = ?";
            $params[] = $filters['date'];
        }

        if (!empty($filters['statut'])) {
            $sql .= " AND r.statut = ?";
            $params[] = $filters['statut'];
        }

        $order = strtoupper($filters['order'] ?? 'DESC');
        $sql .= " ORDER BY r.date_reservation $order, c.heure_debut";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function findByUser($userId) {
        $stmt = $this->pdo->prepare("
            SELECT r.*, s.nom as salle_nom, c.libelle as creneau_libelle, c.heure_debut, c.heure_fin
            FROM reservations r
            JOIN salles s ON r.salle_id = s.id
            JOIN creneaux c ON r.creneau_id = c.id
            WHERE r.utilisateur_id = ?
            ORDER BY r.date_reservation DESC, c.heure_debut
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function findById($id) {
        $stmt = $this->pdo->prepare("
            SELECT r.*, u.nom as utilisateur_nom, s.nom as salle_nom, c.libelle as creneau_libelle, c.heure_debut, c.heure_fin
            FROM reservations r
            JOIN utilisateurs u ON r.utilisateur_id = u.id
            JOIN salles s ON r.salle_id = s.id
            JOIN creneaux c ON r.creneau_id = c.id
            WHERE r.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($data) {
        $stmt = $this->pdo->prepare("
            INSERT INTO reservations (salle_id, utilisateur_id, date_reservation, creneau_id, statut) 
            VALUES (?, ?, ?, ?, 'confirmee')
        ");
        return $stmt->execute([
            $data['salle_id'],
            $data['utilisateur_id'],
            $data['date_reservation'],
            $data['creneau_id']
        ]);
    }

    public function cancel($id) {
        $stmt = $this->pdo->prepare("UPDATE reservations SET statut = 'annulee' WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function hasUpcoming($userId) {
        $stmt = $this->pdo->prepare("
            SELECT COUNT(*) as count 
            FROM reservations 
            WHERE utilisateur_id = ? 
            AND date_reservation >= CURDATE() 
            AND statut = 'confirmee'
        ");
        $stmt->execute([$userId]);
        $result = $stmt->fetch();
        return $result['count'] > 0;
    }

    public function belongsToUser($reservationId, $userId) {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) as count FROM reservations WHERE id = ? AND utilisateur_id = ?");
        $stmt->execute([$reservationId, $userId]);
        $result = $stmt->fetch();
        return $result['count'] > 0;
    }

    public function canCancel($reservationId, $userId) {
        $stmt = $this->pdo->prepare("
            SELECT date_reservation 
            FROM reservations 
            WHERE id = ? AND utilisateur_id = ? AND statut = 'confirmee'
        ");
        $stmt->execute([$reservationId, $userId]);
        $reservation = $stmt->fetch();

        if (!$reservation) {
            return false;
        }

        $reservationTime = strtotime($reservation['date_reservation']);
        $currentTime = time();
        $hoursDifference = ($reservationTime - $currentTime) / 3600;

        return $hoursDifference >= 24;
    }

    public function getEmployeeReservations($employeeId) {
        $stmt = $this->pdo->prepare("
            SELECT r.*, s.nom as salle_nom, c.libelle as creneau_libelle, c.heure_debut, c.heure_fin
            FROM reservations r
            JOIN salles s ON r.salle_id = s.id
            JOIN creneaux c ON r.creneau_id = c.id
            WHERE r.utilisateur_id = ?
            ORDER BY r.date_reservation DESC, c.heure_debut
        ");
        $stmt->execute([$employeeId]);
        return $stmt->fetchAll();
    }

    public function hasFutureReservations($userId) {
        $stmt = $this->pdo->prepare("
            SELECT COUNT(*) as count 
            FROM reservations 
            WHERE utilisateur_id = ? 
            AND date_reservation >= CURDATE() 
            AND statut = 'confirmee'
        ");
        $stmt->execute([$userId]);
        $result = $stmt->fetch();
        return $result['count'] > 0;
    }
}
