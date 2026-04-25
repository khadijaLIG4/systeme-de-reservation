<?php

require_once __DIR__ . '/../../core/Model.php';

class User extends Model {
    public function findByLogin($login) {
        $stmt = $this->pdo->prepare("SELECT * FROM utilisateurs WHERE login = ?");
        $stmt->execute([$login]);
        return $stmt->fetch();
    }

    public function findByEmail($email) {
        $stmt = $this->pdo->prepare("SELECT * FROM utilisateurs WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    public function create($data) {
        $stmt = $this->pdo->prepare("INSERT INTO utilisateurs (nom, email, login, mot_de_passe, role) VALUES (?, ?, ?, ?, ?)");
        return $stmt->execute([
            $data['nom'],
            $data['email'],
            $data['login'],
            $data['mot_de_passe'],
            $data['role']
        ]);
    }

    public function findAll() {
        $stmt = $this->pdo->query("SELECT * FROM utilisateurs ORDER BY nom");
        return $stmt->fetchAll();
    }

    public function findById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM utilisateurs WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function update($id, $data) {
        $fields = [];
        $values = [];
        
        foreach ($data as $key => $value) {
            $fields[] = "$key = ?";
            $values[] = $value;
        }
        $values[] = $id;
        
        $stmt = $this->pdo->prepare("UPDATE utilisateurs SET " . implode(', ', $fields) . " WHERE id = ?");
        return $stmt->execute($values);
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM utilisateurs WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function getEmployees() {
        $stmt = $this->pdo->query("
            SELECT u.*, e.departement 
            FROM utilisateurs u 
            LEFT JOIN employes e ON u.id = e.utilisateur_id 
            WHERE u.role = 'employe' 
            ORDER BY u.nom
        ");
        return $stmt->fetchAll();
    }

    public function getEmployeeDetails($id) {
        $stmt = $this->pdo->prepare("
            SELECT u.*, e.departement 
            FROM utilisateurs u 
            LEFT JOIN employes e ON u.id = e.utilisateur_id 
            WHERE u.id = ? AND u.role = 'employe'
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

  public function saveEmployeeDetails($userId, $departement)
    {
        $stmt = $this->pdo->prepare("INSERT INTO employes (utilisateur_id, departement) VALUES (?, ?)");
        return $stmt->execute([$userId, $departement]);
    }

    public function updateEmployeeDetails($userId, $departement)
    {
        $stmt = $this->pdo->prepare("UPDATE employes SET departement = ? WHERE utilisateur_id = ?");
        return $stmt->execute([$departement, $userId]);
    }

    public function deleteEmployeeDetails($userId)
    {
        $stmt = $this->pdo->prepare("DELETE FROM employes WHERE utilisateur_id = ?");
        return $stmt->execute([$userId]);
    }
}

