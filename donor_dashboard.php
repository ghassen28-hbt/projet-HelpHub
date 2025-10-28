<?php
session_start();
if (!isset($_SESSION['id_donateur'])) {
    header('Location: donateur_login.php');
    exit;
}

// Connexion à la base de données
try {
    $conn = new PDO(
        "mysql:host=localhost;dbname=helphub;charset=utf8mb4",
        "root", ""
    );
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    exit("Erreur de connexion : " . $e->getMessage());
}

// Récupérer les projets valides
$stmt = $conn->prepare("
    SELECT *
    FROM projet
    WHERE date_limite >= CURDATE()
      AND montant_total_collecte < montant_total_a_collecter
    ORDER BY date_limite ASC
");
$stmt->execute();
$projets = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Projets Disponibles – HelpHub</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-success mb-4">
  <div class="container">
    <a class="navbar-brand" href="#">HelpHub</a>
    <a href="donateur_logout.php" class="btn btn-outline-light btn-sm">Déconnexion</a>
  </div>
</nav>

<div class="container">
  <h1 class="mb-4"> Projets d'aide disponibles</h1>
  
  <div class="row">
    <?php if (count($projets) > 0): ?>
      <?php foreach ($projets as $projet): ?>
        <div class="col-md-6 col-lg-4 mb-4">
          <div class="card h-100 shadow-sm">
            <div class="card-body d-flex flex-column">
              <h5 class="card-title"><?= htmlspecialchars($projet['titre']) ?></h5>
              <p class="card-text"><?= nl2br(htmlspecialchars(substr($projet['description'], 0, 100))) ?>...</p>
              <ul class="list-group list-group-flush">
                <li class="list-group-item">
                  Montant à collecter : <strong><?= number_format($projet['montant_total_a_collecter'], 2) ?> (€)</strong>
                </li>
                <li class="list-group-item">
                  Collecté : <strong><?= number_format($projet['montant_total_collecte'], 2) ?> (€)</strong>
                </li>
                <li class="list-group-item">
                  Date limite : <strong><?= htmlspecialchars($projet['date_limite']) ?></strong>
                </li>
              </ul>
              <div class="mt-auto text-center">
                <a href="project_detail.php?id=<?= $projet['id_projet'] ?>" class="btn btn-primary mt-3">Voir Détails</a>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <div class="col-12">
        <div class="alert alert-info text-center">
          Aucun projet disponible pour le moment.
        </div>
      </div>
    <?php endif; ?>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
