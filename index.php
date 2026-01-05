<?php
require_once 'config.php';

/* Récupérer les véhicules disponibles */
$sql = "SELECT * FROM vehicules WHERE statut = 'disponible'";
$stmt = $pdo->query($sql);
$vehicules = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Location de véhicules</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- ================= HEADER ================= -->
<header class="header">
    <div class="logo">CarRent</div>

    <nav class="nav">
        <a href="#">Accueil</a>
        <a href="#vehicules">Véhicules</a>
    </nav>

    <div class="contact">
        📞 +221 77 000 00 00
    </div>
</header>

<!-- ================= HERO ================= -->
<section class="hero">
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <h1>Location de véhicules</h1>
        <p>Des voitures fiables et modernes pour tous vos déplacements</p>
        <a href="#vehicules" class="btn">Voir les véhicules</a>
    </div>
</section>

<!-- ================= VEHICULES ================= -->
<section class="section" id="vehicules">
    <h2>Véhicules disponibles</h2>

    <div class="vehicules">
        <?php if (count($vehicules) === 0): ?>
            <p>Aucun véhicule disponible pour le moment.</p>
        <?php else: ?>
            <?php foreach ($vehicules as $v): ?>
                <div class="card">
                    <img src="image/<?= htmlspecialchars($v['image']) ?>" alt="vehicule">

                    <h3><?= htmlspecialchars($v['marque']) ?> <?= htmlspecialchars($v['modele']) ?></h3>
                    <p><?= htmlspecialchars($v['annee']) ?> • <?= htmlspecialchars($v['type']) ?></p>
                    <p class="price">
                        <?= number_format($v['prix_jour'], 0, ',', ' ') ?> FCFA / jour
                    </p>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    
</section>

<!-- ================= FOOTER ================= -->
<footer class="footer">
    <p>© <?= date('Y') ?> CarRent — Location de véhicules</p>
    <a href="views/login.php" class="admin-link">Accès administrateur</a>

</footer>

</body>
</html>
