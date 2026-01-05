<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

require_once '../config.php';
require_once '../models/Vehicule.php';

$vehiculeModel = new Vehicule($pdo);

/* AJOUT */
if (isset($_POST['action']) && $_POST['action'] === 'ajouter') {
    $vehiculeModel->ajouter($_POST);
}

/* MODIFICATION */
if (isset($_POST['action']) && $_POST['action'] === 'modifier') {
    $vehiculeModel->modifier($_POST['id'], $_POST);
}

/* SUPPRESSION */
if (isset($_GET['delete'])) {
    $vehiculeModel->supprimer($_GET['delete']);
}

/* EDIT */
$vehiculeEdit = null;
if (isset($_GET['edit'])) {
    $vehiculeEdit = $vehiculeModel->getById($_GET['edit']);

    
}

/* LISTE */

/* LISTE AVEC FILTRE */
if (!empty($_GET['marque']) || !empty($_GET['type'])) {
    $vehicules = $vehiculeModel->filtrer(
        $_GET['marque'] ?? null,
        $_GET['type'] ?? null
    );
} else {
    $vehicules = $vehiculeModel->getAll();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des véhicules</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <h3>Filtrer les véhicules</h3>

<form method="get" class="form-admin">
    <input type="text" name="marque" placeholder="Marque"
           value="<?= $_GET['marque'] ?? '' ?>">

    <input type="text" name="type" placeholder="Type"
           value="<?= $_GET['type'] ?? '' ?>">

    <button type="submit">Filtrer</button>
</form>


<div class="admin-container">
    <h1>Gestion des véhicules</h1>

    <h3><?= $vehiculeEdit ? 'Modifier un véhicule' : 'Ajouter un véhicule' ?></h3>

    <form method="post" class="form-admin">
        <input type="hidden" name="action" value="<?= $vehiculeEdit ? 'modifier' : 'ajouter' ?>">
        <?php if ($vehiculeEdit): ?>
            <input type="hidden" name="id" value="<?= $vehiculeEdit['id'] ?>">
        <?php endif; ?>

        <input type="text" name="immatriculation" placeholder="Immatriculation"
               value="<?= $vehiculeEdit['immatriculation'] ?? '' ?>" required>

        <input type="text" name="marque" placeholder="Marque"
               value="<?= $vehiculeEdit['marque'] ?? '' ?>" required>

        <input type="text" name="modele" placeholder="Modèle"
               value="<?= $vehiculeEdit['modele'] ?? '' ?>" required>

        <input type="number" name="annee" placeholder="Année"
               value="<?= $vehiculeEdit['annee'] ?? '' ?>" required>

        <input type="text" name="type" placeholder="Type"
               value="<?= $vehiculeEdit['type'] ?? '' ?>" required>

        <input type="number" name="prix_jour" placeholder="Prix / jour"
               value="<?= $vehiculeEdit['prix_jour'] ?? '' ?>" required>

        <input type="text" name="image" placeholder="Nom image"
               value="<?= $vehiculeEdit['image'] ?? '' ?>">

        <button type="submit">
            <?= $vehiculeEdit ? 'Modifier' : 'Ajouter' ?>
        </button>
    </form>

    <h3>Liste des véhicules</h3>

    <table class="admin-table">
        <tr>
            <th>Image</th>
            <th>Véhicule</th>
            <th>Prix</th>
            <th>Actions</th>
        </tr>

        <?php foreach ($vehicules as $v): ?>
        <tr>
            <td><img src="../image/<?= htmlspecialchars($v['image']) ?>" width="70"></td>
            <td><?= $v['marque'] ?> <?= $v['modele'] ?> (<?= $v['annee'] ?>)</td>
            <td><?= number_format($v['prix_jour'], 0, ',', ' ') ?> FCFA</td>
            <td>
                <a href="?edit=<?= $v['id'] ?>">✏️ Modifier</a> |
                <a href="?delete=<?= $v['id'] ?>"
                   onclick="return confirm('Supprimer ce véhicule ?')">❌ Supprimer</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

    <br>
    <a href="dashboard.php">← Retour au dashboard</a>
</div>

</body>
</html>
