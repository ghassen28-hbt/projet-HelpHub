<?php
session_start();
if (!isset($_SESSION['id_responsable'])) {
    header('Location: association_login.php');
    exit;
}

// Connexion à la base
try {
    $conn = new PDO("mysql:host=localhost;dbname=helphub;charset=utf8mb4", "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    exit("Erreur de connexion : " . $e->getMessage());
}

// Récupérer les projets déposés par l'association connectée
$stmt = $conn->prepare("
    SELECT id_projet, titre, description, date_limite, montant_total_a_collecter, montant_total_collecte
    FROM projet
    WHERE id_responsable_association = :id_responsable
    ORDER BY date_limite DESC
");
$stmt->bindParam(':id_responsable', $_SESSION['id_responsable'], PDO::PARAM_INT);
$stmt->execute();
$projets = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes Projets – HelpHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-success">
<div class="container">
    <a class="navbar-brand" href="#">HelpHub - Association</a>
    <div class="d-flex">
        <a href="association_logout.php" class="btn btn-outline-light">Déconnexion</a>
    </div>
</div>
</nav>

<div class="container py-5">
    <h2 class="mb-4 text-center">📋 Mes projets déposés</h2>

    <?php if (count($projets) > 0): ?>
    <div class="row row-cols-1 row-cols-md-2 g-4">
        <?php foreach ($projets as $projet): ?>
        <div class="col">
            <div class="card shadow-sm border-success">
                <div class="card-body">
                    <h5 class="card-title text-success"><?= htmlspecialchars($projet['titre']) ?></h5>
                    <p class="card-text"><?= nl2br(htmlspecialchars($projet['description'])) ?></p>
                    <ul class="list-unstyled mb-3">
                        <li><strong>id :</strong> <?= htmlspecialchars($projet['id_projet']) ?></li>
                        <li><strong>Date limite :</strong> <?= htmlspecialchars($projet['date_limite']) ?></li>
                        <li><strong>Montant à collecter :</strong> <?= htmlspecialchars($projet['montant_total_a_collecter']) ?> DT</li>
                        <li><strong>Montant collecté :</strong> <?= htmlspecialchars($projet['montant_total_collecte']) ?> DT</li>
                    </ul>
                    <a href="supprimer_projet.php?id=<?= htmlspecialchars($projet['id_projet']) ?>" 
                        class="btn btn-outline-danger btn-sm"
                        onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce projet ?');">
                        Supprimer
                    </a>
                    <a href="project_detail_assoc.php?id=<?= $projet['id_projet'] ?>"  class="btn btn-outline-danger btn-sm">Voir Détails</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
        <div class="alert alert-warning text-center">Aucun projet déposé pour le moment.</div>
    <?php endif; ?>
</div>

</body>
</html>
