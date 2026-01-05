<?php
require_once 'Model.php';
require_once 'Gestionnable.php';

class Vehicule extends Model implements Gestionnable {

    public function getAll() {
        return $this->pdo->query("SELECT * FROM vehicules")
                         ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getDisponibles() {
        return $this->pdo->query(
            "SELECT * FROM vehicules WHERE statut = 'disponible'"
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    public function filtrer($marque = null, $type = null) {
        $sql = "SELECT * FROM vehicules WHERE 1=1";
        $params = [];

        if ($marque) {
            $sql .= " AND marque LIKE ?";
            $params[] = "%$marque%";
        }

        if ($type) {
            $sql .= " AND type LIKE ?";
            $params[] = "%$type%";
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM vehicules WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function ajouter($data) {
        $sql = "INSERT INTO vehicules 
        (immatriculation, marque, modele, annee, type, prix_jour, image, statut)
        VALUES (?, ?, ?, ?, ?, ?, ?, 'disponible')";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            $data['immatriculation'],
            $data['marque'],
            $data['modele'],
            $data['annee'],
            $data['type'],
            $data['prix_jour'],
            $data['image']
        ]);
    }

    public function modifier($id, $data) {
        $sql = "UPDATE vehicules SET
            immatriculation = ?,
            marque = ?,
            modele = ?,
            annee = ?,
            type = ?,
            prix_jour = ?,
            image = ?
        WHERE id = ?";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            $data['immatriculation'],
            $data['marque'],
            $data['modele'],
            $data['annee'],
            $data['type'],
            $data['prix_jour'],
            $data['image'],
            $id
        ]);
    }

    public function supprimer($id) {
        $stmt = $this->pdo->prepare("DELETE FROM vehicules WHERE id = ?");
        $stmt->execute([$id]);
    }
}
