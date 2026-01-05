<?php
require_once 'Model.php';

class Location extends Model {

    public function getAll($client_id = null) {
        $sql = "
        SELECT l.*, 
               v.marque, v.modele, v.prix_jour,
               c.nom, c.prenom
        FROM locations l
        JOIN vehicules v ON l.vehicule_id = v.id
        JOIN clients c ON l.client_id = c.id
        WHERE 1=1
        ";

        $params = [];

        if ($client_id) {
            $sql .= " AND c.id = ?";
            $params[] = $client_id;
        }

        $sql .= " ORDER BY l.id DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function louer($data) {
        // Vérifier disponibilité du véhicule
        $stmt = $this->pdo->prepare(
            "SELECT prix_jour FROM vehicules WHERE id = ? AND statut = 'disponible'"
        );
        $stmt->execute([$data['vehicule_id']]);
        $vehicule = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$vehicule) {
            return false;
        }

        // Calcul du nombre de jours
        $dateDebut = new DateTime($data['date_debut']);
        $dateFin   = new DateTime($data['date_fin']);
        $jours = $dateDebut->diff($dateFin)->days;

        if ($jours <= 0) {
            return false;
        }

        $montant = $jours * $vehicule['prix_jour'];

        // Insérer la location
        $sql = "INSERT INTO locations
            (vehicule_id, client_id, date_debut, date_fin, nombre_jours, montant_total, statut)
            VALUES (?, ?, ?, ?, ?, ?, 'en_cours')";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            $data['vehicule_id'],
            $data['client_id'],
            $data['date_debut'],
            $data['date_fin'],
            $jours,
            $montant
        ]);

        // Mettre le véhicule en loué
        $this->pdo->prepare(
            "UPDATE vehicules SET statut = 'loue' WHERE id = ?"
        )->execute([$data['vehicule_id']]);

        return true;
    }

    public function rendre($id) {
        // Récupérer le véhicule lié à la location
        $stmt = $this->pdo->prepare(
            "SELECT vehicule_id FROM locations WHERE id = ?"
        );
        $stmt->execute([$id]);
        $location = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$location) {
            return;
        }

        // Terminer la location
        $this->pdo->prepare(
            "UPDATE locations SET statut = 'terminee' WHERE id = ?"
        )->execute([$id]);

        // Remettre le véhicule disponible
        $this->pdo->prepare(
            "UPDATE vehicules SET statut = 'disponible' WHERE id = ?"
        )->execute([$location['vehicule_id']]);
    }
}
