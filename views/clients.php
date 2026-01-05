<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

require_once '../config.php';
require_once '../models/Client.php';

$clientModel = new Client($pdo);

/* AJOUT */
if (isset($_POST['action']) && $_POST['action'] === 'ajouter') {
    $clientModel->ajouter($_POST);
}

/* MODIFICATION */
if (isset($_POST['action']) && $_POST['action'] === 'modifier') {
    $clientModel->modifier($_POST['id'], $_POST);
}

/* SUPPRESSION */
if (isset($_GET['delete'])) {
    $clientModel->supprimer($_GET['delete']);
}

/* EDIT */
$clientEdit = null;
if (isset($_GET['edit'])) {
    $clientEdit = $clientModel->getById($_GET['edit']);
}

/* LISTE */
$clients = $clientModel->getAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des clients</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="admin-container">
    <h1>Gestion des clients</h1>

    <h3><?= $clientEdit ? 'Modifier un client' : 'Ajouter un client' ?></h3>

    <form method="post" class="form-admin">
        <input type="hidden" name="action" value="<?= $clientEdit ? 'modifier' : 'ajouter' ?>">
        <?php if ($clientEdit): ?>
            <input type="hidden" name="id" value="<?= $clientEdit['id'] ?>">
        <?php endif; ?>

        <input type="text" name="nom" placeholder="Nom"
               value="<?= $clientEdit['nom'] ?? '' ?>" required>

        <input type="text" name="prenom" placeholder="Prénom"
               value="<?= $clientEdit['prenom'] ?? '' ?>" required>

        <input type="text" name="telephone" placeholder="Téléphone"
               value="<?= $clientEdit['telephone'] ?? '' ?>">

        <input type="email" name="email" placeholder="Email"
               value="<?= $clientEdit['email'] ?? '' ?>">

        <button type="submit">
            <?= $clientEdit ? 'Modifier' : 'Ajouter' ?>
        </button>
    </form>

    <h3>Liste des clients</h3>

    <table class="admin-table">
        <tr>
            <th>Nom</th>
            <th>Téléphone</th>
            <th>Email</th>
            <th>Actions</th>
        </tr>

        <?php foreach ($clients as $c): ?>
        <tr>
            <td><?= htmlspecialchars($c['nom']) ?> <?= htmlspecialchars($c['prenom']) ?></td>
            <td><?= htmlspecialchars($c['telephone']) ?></td>
            <td><?= htmlspecialchars($c['email']) ?></td>
            <td>
                <a href="?edit=<?= $c['id'] ?>">✏️ Modifier</a> |
                <a href="?delete=<?= $c['id'] ?>"
                   onclick="return confirm('Supprimer ce client ?')">❌ Supprimer</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

    <br>
    <a href="dashboard.php">← Retour au dashboard</a>
</div>

</body>
</html>
