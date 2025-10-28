<?php
session_start();
if (!isset($_SESSION['id_donateur'])) {
    header('Location: donateur_login.php');
    exit;
}

// Connexion BDD
try {
    $conn = new PDO("mysql:host=localhost;dbname=helphub;charset=utf8mb4", "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    exit("Erreur DB : " . $e->getMessage());
}

// Récupération du profil
$stmt = $conn->prepare(
    "SELECT id_donateur AS id, nom, prenom, email, cin, pseudo
     FROM donateur
     WHERE id_donateur = :id
     LIMIT 1"
);
$stmt->bindParam(':id', $_SESSION['id_donateur'], PDO::PARAM_INT);
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$user) {
    exit("Profil introuvable.");
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Mon Profil – HelpHub</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .action-card { border-radius: .75rem; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
    .list-actions .list-group-item { cursor: pointer; transition: background .3s; }
    .list-actions .list-group-item:hover { background: #f8f9fa; }
  </style>
</head>
<body class="bg-light py-5">
  <nav class="navbar navbar-dark bg-success">
    <div class="container">
      <a class="navbar-brand" href="#">HelpHub</a>
      <a href="donateur_logout.php" class="btn btn-outline-light btn-sm">Déconnexion</a>
    </div>
  </nav>

  <div class="container mt-4">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="card shadow-lg action-card mb-4">
          <div class="card-body text-center">
            <h1 class="display-4">👤</h1>
            <h4 class="card-title"><?= htmlspecialchars($user['prenom'].' '.$user['nom']) ?></h4>
            <p class="text-muted mb-2">@<?= htmlspecialchars($user['pseudo']) ?></p>
            <ul class="list-group list-group-flush text-start">
              <li class="list-group-item"><strong>ID :</strong> <?= $user['id'] ?></li>
              <li class="list-group-item"><strong>Email :</strong> <?= htmlspecialchars($user['email']) ?></li>
              <li class="list-group-item"><strong>CIN :</strong> <?= htmlspecialchars($user['cin']) ?></li>
            </ul>
          </div>
        </div>

        <!-- Actions Donateur -->
        <div class="card shadow action-card">
          <div class="card-header bg-white">
            <h5 class="mb-0 text-center">Que voulez-vous faire ?</h5>
          </div>
          <ul class="list-group list-group-flush list-actions">
            <li class="list-group-item d-flex justify-content-between align-items-center"
                onclick="window.location.href='donor_dashboard.php'">
              Explorer les projets
              <span class="badge bg-primary rounded-pill">&gt;</span>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center"
                onclick="window.location.href='mesdons.php'">
              Voir mes dons
              <span class="badge bg-primary rounded-pill">&gt;</span>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center"
                onclick="window.location.href='find_project.php'">
              Rechercher un projet
              <span class="badge bg-primary rounded-pill">&gt;</span>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center"
                onclick="window.location.href='edit_profile_donateur.php'">
              Modifier mon profil
              <span class="badge bg-primary rounded-pill" >&gt;</span>
            </li>
          </ul>
        </div>

      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
