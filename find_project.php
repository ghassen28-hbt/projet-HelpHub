<?php
session_start();
if (!isset($_SESSION['id_donateur'])) {
    header('Location: donateur_login.php');
    exit;
}

// Connexion BDD
try {
    $conn = new PDO(
        "mysql:host=localhost;dbname=helphub;charset=utf8mb4",
        "root", ""
    );
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    exit("Erreur DB : " . $e->getMessage());
}

// Récupération du mot-clé
$keyword = trim($_GET['q'] ?? '');
$projects = [];
if ($keyword !== '') {
    $sql = "
        SELECT id_projet, titre, description,
              montant_total_a_collecter AS target,
              montant_total_collecte    AS collected,
              date_limite
          FROM projet
        WHERE date_limite >= CURDATE()
          AND montant_total_collecte < montant_total_a_collecter
          AND description LIKE :kw
    ";
    $stmt = $conn->prepare($sql);
    $stmt->bindValue(':kw', "%{$keyword}%", PDO::PARAM_STR);
    $stmt->execute();
    $projects = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Recherche de Projets – HelpHub</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .card-hover:hover { transform: translateY(-5px); box-shadow:0 4px 12px rgba(0,0,0,0.15); transition:0.3s; }
  </style>
</head>
<body class="bg-light py-5">
  <div class="container">
    <h2 class="mb-4">Rechercher un projet</h2>
    <form method="get" class="mb-5">
      <div class="input-group">
        <input type="text" name="q" value="<?= htmlspecialchars($keyword) ?>" class="form-control" placeholder="Mot-clé dans la description" required>
        <button class="btn btn-primary">Rechercher</button>
      </div>
    </form>

    <?php if ($keyword !== ''): ?>
      <?php if (count($projects) > 0): ?>
        <div class="row g-4">
          <?php foreach ($projects as $p): 
            $remaining = $p['target'] - $p['collected'];
          ?>
            <div class="col-md-4">
              <div class="card card-hover h-100">
                <div class="card-body d-flex flex-column">
                  <h5 class="card-title"><?= htmlspecialchars($p['titre']) ?></h5>
                  <p class="card-text flex-grow-1"><?= htmlspecialchars(mb_strimwidth($p['description'], 0, 100, '...')) ?></p>
                  <p class="mb-1"><strong>Restant :</strong> <?= number_format($remaining,2) ?>€</p>
                  <p class="text-muted small mb-3">Limite: <?= htmlspecialchars($p['date_limite']) ?></p>
                  <a href="project_detail.php?id=<?= $p['id_projet'] ?>" class="mt-auto btn btn-outline-success">Voir détails</a>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php else: ?>
        <div class="alert alert-warning">Aucun projet ne correspond à « <?= htmlspecialchars($keyword) ?> ».</div>
      <?php endif; ?>
    <?php else: ?>
      <p class="text-muted">Entrez un mot-clé pour lancer la recherche.</p>
    <?php endif; ?>

  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
