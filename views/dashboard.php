<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

require_once '../config.php';

/* ======================
   STATISTIQUES DASHBOARD
====================== */

$vehicules_total = $pdo->query(
    "SELECT COUNT(*) FROM vehicules"
)->fetchColumn();

$vehicules_disponibles = $pdo->query(
    "SELECT COUNT(*) FROM vehicules WHERE statut = 'disponible'"
)->fetchColumn();

$vehicules_loues = $pdo->query(
    "SELECT COUNT(*) FROM vehicules WHERE statut = 'loue'"
)->fetchColumn();

$clients_total = $pdo->query(
    "SELECT COUNT(*) FROM clients"
)->fetchColumn();

$locations_total = $pdo->query(
    "SELECT COUNT(*) FROM locations"
)->fetchColumn();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard administrateur</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="admin-container">
    <h1>Bienvenue <?= htmlspecialchars($_SESSION['admin_nom']) ?></h1>
    <p>Tableau de bord – synthèse de l’activité</p>

    <div class="admin-menu">
        <div class="card">
            <h3>🚗 Véhicules</h3>
            <p>Total : <strong><?= $vehicules_total ?></strong></p>
            <p>Disponibles : <?= $vehicules_disponibles ?></p>
            <p>Loués : <?= $vehicules_loues ?></p>
        </div>

        <div class="card">
            <h3>👤 Clients</h3>
            <p>Total : <strong><?= $clients_total ?></strong></p>
        </div>

        <div class="card">
            <h3>📄 Locations</h3>
            <p>Total : <strong><?= $locations_total ?></strong></p>
        </div>
    </div>

    <div class="admin-menu" style="margin-top:30px;">
        <a href="vehicules.php">Gérer les véhicules</a>
        <a href="clients.php">Gérer les clients</a>
        <a href="locations.php">Gérer les locations</a>
    </div>

    <div class="logout">
        <a href="logout.php">Déconnexion</a>
    </div>
</div>

</body>
</html>
