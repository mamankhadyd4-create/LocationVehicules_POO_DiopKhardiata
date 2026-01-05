<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}


require_once '../config.php';
require_once '../models/Location.php';

$locationModel = new Location($pdo);

/* LOUER */
$message = '';
if (isset($_POST['action']) && $_POST['action'] === 'louer') {
    if (!$locationModel->louer($_POST)) {
        $message = "Erreur : véhicule indisponible ou dates invalides";
    }
}

/* RENDRE */
if (isset($_GET['rendre'])) {
    $locationModel->rendre($_GET['rendre']);
}

/* DONNÉES POUR FORM */
$vehicules = $pdo->query(
    "SELECT * FROM vehicules WHERE statut = 'disponible'"
)->fetchAll(PDO::FETCH_ASSOC);

$clients = $pdo->query(
    "SELECT * FROM clients ORDER BY nom"
)->fetchAll(PDO::FETCH_ASSOC);

/* LISTE */
$locations = $locationModel->getAll($_GET['client_id'] ?? null);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des locations</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="admin-container">
    <h1>Gestion des locations</h1>

    <?php if ($message): ?>
        <p class="error"><?= $message ?></p>
    <?php endif; ?>

    <!-- LOUER -->
    <h3>Louer un véhicule</h3>

    <form method="post" class="form-admin">
        <input type="hidden" name="action" value="louer">

        <select name="vehicule_id" required>
            <option value="">-- Véhicule --</option>
            <?php foreach ($vehicules as $v): ?>
                <option value="<?= $v['id'] ?>">
                    <?= $v['marque'] ?> <?= $v['modele'] ?>
                </option>
            <?php endforeach; ?>
        </select>

        <select name="client_id" required>
            <option value="">-- Client --</option>
            <?php foreach ($clients as $c): ?>
                <option value="<?= $c['id'] ?>">
                    <?= $c['nom'] ?> <?= $c['prenom'] ?>
                </option>
            <?php endforeach; ?>
        </select>

        <input type="date" name="date_debut" required>
        <input type="date" name="date_fin" required>

        <button type="submit">Louer</button>
    </form>

    <!-- LISTE -->
     <h3>Filtrer par client</h3>

<form method="get" class="form-admin">
    <select name="client_id">
        <option value="">-- Tous les clients --</option>
        <?php foreach ($clients as $c): ?>
            <option value="<?= $c['id'] ?>"
                <?= (isset($_GET['client_id']) && $_GET['client_id'] == $c['id']) ? 'selected' : '' ?>>
                <?= $c['nom'] ?> <?= $c['prenom'] ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit">Filtrer</button>
</form>

    <h3>Historique des locations</h3>

    <table class="admin-table">
        <tr>
            <th>Véhicule</th>
            <th>Client</th>
            <th>Dates</th>
            <th>Montant</th>
            <th>Statut</th>
            <th>Action</th>
        </tr>

        <?php foreach ($locations as $l): ?>
        <tr>
            <td><?= $l['marque'] ?> <?= $l['modele'] ?></td>
            <td><?= $l['nom'] ?> <?= $l['prenom'] ?></td>
            <td><?= $l['date_debut'] ?> → <?= $l['date_fin'] ?></td>
            <td><?= number_format($l['montant_total'], 0, ',', ' ') ?> FCFA</td>
            <td><?= $l['statut'] ?></td>
            <td>
                <?php if ($l['statut'] === 'en_cours'): ?>
                    <a href="?rendre=<?= $l['id'] ?>">🔁 Rendre</a>
                <?php else: ?>
                    —
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

    <br>
    <a href="dashboard.php">← Retour au dashboard</a>
</div>

</body>
</html>
