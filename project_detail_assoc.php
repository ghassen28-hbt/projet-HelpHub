<?php
session_start();
if (!isset($_SESSION['id_responsable'])) {
    header('Location: donateur_login.php'); exit;
}

// Connexion PDO
try {
    $conn = new PDO(
        "mysql:host=localhost;dbname=helphub;charset=utf8mb4",
        "root", ""
    );
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    exit("Erreur DB : " . $e->getMessage());
}

// Récupérer l'ID du projet
$projectId = isset($_GET['id']) ? intval($_GET['id']) : 0;
if (!$projectId) exit('<div class="alert alert-danger">Projet introuvable.</div>');

// Récupérer les infos du projet
$stmt = $conn->prepare(
    "SELECT titre, description,
            montant_total_a_collecter AS target,
            montant_total_collecte      AS collected,
            date_limite
     FROM projet
     WHERE id_projet = :id LIMIT 1"
);
$stmt->execute([':id' => $projectId]);
$proj = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$proj) exit('<div class="alert alert-danger">Projet introuvable.</div>');

// Récupérer les participations depuis donateur_projet
$stmt2 = $conn->prepare(
    "SELECT d.nom, d.prenom,
            dp.montant_participation AS montant,
            DATE_FORMAT(dp.date_participation, '%d/%m/%Y') AS date_don
     FROM donateur_projet dp
     JOIN donateur d ON dp.id_donateur = d.id_donateur
     WHERE dp.id_projet = :id
     ORDER BY dp.date_participation DESC"
);
$stmt2->execute([':id' => $projectId]);
$donors = $stmt2->fetchAll(PDO::FETCH_ASSOC);

// Calculs
$total     = $proj['collected'];
$target    = $proj['target'];
$remaining = max(0, $target - $total);
$percent   = $target > 0 ? min(100, round($total/$target*100)) : 0;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Détails projet – <?= htmlspecialchars($proj['titre']) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .header-banner {
      background: linear-gradient(135deg, #20c997, #198754);
      color: #fff; padding: 50px; border-radius: .5rem;
      text-align: center;
    }
    .info-card { border-radius: .75rem; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
    .progress { height: 1.5rem; }
    .donor-list { max-height: 250px; overflow-y: auto; }
  </style>
</head>
<body class="bg-light py-5">
  <div class="container">
    <div class="header-banner mb-4">
      <h1><?= htmlspecialchars($proj['titre']) ?></h1>
      <p class="lead">Date limite : <?= htmlspecialchars($proj['date_limite']) ?></p>
    </div>

    <div class="row g-4">
      <!-- Description & Stats -->
      <div class="col-lg-8">
        <div class="card info-card mb-4">
          <div class="card-body">
            <h5>Description</h5>
            <p><?= nl2br(htmlspecialchars($proj['description'])) ?></p>
            <div class="progress mb-3">
              <div class="progress-bar bg-success" role="progressbar" style="width: <?= $percent ?>%">
                <?= $percent ?>%
              </div>
            </div>
            <div class="d-flex justify-content-between">
              <span><strong>Collecté :</strong> <?= number_format($total,2) ?>€</span>
              <span><strong>Cible :</strong> <?= number_format($target,2) ?>€</span>
              <span><strong>Restant :</strong> <?= number_format($remaining,2) ?>€</span>
            </div>
          </div>
        </div>

        <div class="card info-card">
          <div class="card-body">
            <h5>Donateurs</h5>
            <ul class="list-group donor-list">
              <?php if (empty($donors)): ?>
                <li class="list-group-item text-center text-muted">Pas encore de participations</li>
              <?php else: foreach($donors as $d): ?>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                  <div>
                    <?= htmlspecialchars($d['prenom'].' '.$d['nom']) ?><br>
                    <small class="text-muted">Le <?= $d['date_don'] ?></small>
                  </div>
                  <span class="badge bg-primary rounded-pill"><?= number_format($d['montant'],2) ?>€</span>
                </li>
              <?php endforeach; endif; ?>
            </ul>
          </div>
        </div>
      </div>

      <!-- Formulaire don -->
      <div class="col-lg-4">
        <div class="card info-card">
        <div class="card-body">
            <h5>Participer</h5>
            <form action="donate.php" method="post">
  <input type="hidden" name="id_projet" value="<?= $projectId ?>">
  <div class="mb-3">
    <label class="form-label">Montant (€)</label>
    <input type="number" step="0.01" name="montant" max="<?= $remaining ?>" min="1" class="form-control" required>
  </div>
  <button class="btn btn-success w-100" <?= $remaining<=0?'disabled':'' ?>>Donner</button>
</form>
        </div>
        </div>
      </div>

      

    </div>
  </div>
</body>
</html>
