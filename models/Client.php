<?php
require_once 'Model.php';
require_once 'Gestionnable.php';

class Client extends Model implements Gestionnable {

    public function getAll() {
        return $this->pdo->query("SELECT * FROM clients ORDER BY id DESC")
                         ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM clients WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function ajouter($data) {
        $sql = "INSERT INTO clients (nom, prenom, telephone, email)
                VALUES (?, ?, ?, ?)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            $data['nom'],
            $data['prenom'],
            $data['telephone'],
            $data['email']
        ]);
    }

    public function modifier($id, $data) {
        $sql = "UPDATE clients SET
                    nom = ?,
                    prenom = ?,
                    telephone = ?,
                    email = ?
                WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            $data['nom'],
            $data['prenom'],
            $data['telephone'],
            $data['email'],
            $id
        ]);
    }

    public function supprimer($id) {
        $stmt = $this->pdo->prepare("DELETE FROM clients WHERE id = ?");
        $stmt->execute([$id]);
    }
}
