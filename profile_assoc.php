<?php
session_start();
if (!isset($_SESSION['id_responsable'])) {
    header('Location: association_login.php');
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

// Récupération du profil
$stmt = $conn->prepare("SELECT id_responsable AS id, nom, prenom, cin, email, nom_assoc, adr_assoc, matricule_fiscale, pseudo  FROM responsable_assoc WHERE id_responsable = :id LIMIT 1");
$stmt->bindParam(':id', $_SESSION['id_responsable'], PDO::PARAM_INT);
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);


/* Récupération des projets de l'association
$stmt = $conn->prepare("SELECT id_projet, titre, description, montant_cible, date_limite
                         FROM projet
                         WHERE id_responsable = :id_respo");
$stmt->bindParam(':id_respo', $_SESSION['id_responsable'], PDO::PARAM_INT);
$stmt->execute();
$projects = $stmt->fetchAll(PDO::FETCH_ASSOC);*/

/* Pour chaque projet, récupérer dons
$donations = [];
foreach ($projects as $proj) {
    $stmt2 = $conn->prepare("SELECT d.nom, d.prenom, dp.montant
                             FROM dons dp
                             JOIN donateur d ON dp.id_donateur = d.id_donateur
                             WHERE dp.id_projet = :pid");
    $stmt2->bindParam(':pid', $proj['id_projet'], PDO::PARAM_INT);
    $stmt2->execute();
    $donations[$proj['id_projet']] = $stmt2->fetchAll(PDO::FETCH_ASSOC);
}*/



?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Association – HelpHub</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
    <div class="container">
      <a class="navbar-brand" href="#">HelpHub</a>
      <a href="donateur_logout.php" class="btn btn-outline-light btn-sm">Déconnexion</a>
    </div>
  </nav>

  <div class="container">
    <ul class="nav nav-pills mb-4" id="dashboardTabs">
      <li class="nav-item"><a class="nav-link active" data-bs-toggle="pill" href="#tabProfile">Mon Profil</a></li>
      <li class="nav-item"><a class="nav-link" data-bs-toggle="pill" href="#tabAdd">Ajouter Projet</a></li>
      <li class="nav-item"><a class="nav-link"  href="mesprojet.php" >Mes Projets</a></li>
    </ul>

    <div class="tab-content">
      <!-- Profil -->
      <div id="tabProfile" class="tab-pane fade show active">
        <div class="card mb-4 shadow-sm">
          <div class="card-body">
            <h4 class="card-title">Profil de <?= htmlspecialchars($user['prenom'].' '.$user['nom']) ?></h4>
            <p><strong>Association :</strong> <?= htmlspecialchars($user['nom_assoc']) ?></p>
            <p><strong>Email :</strong> <?= htmlspecialchars($user['email']) ?></p>
            <p><strong>CIN :</strong> <?= htmlspecialchars($user['cin']) ?></p>
            <p><strong>Adresse :</strong> <?= htmlspecialchars($user['adr_assoc']) ?></p>
            <p><strong>Matricule fiscale :</strong> <?= htmlspecialchars($user['matricule_fiscale']) ?></p>
            <button class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#editProfileModal" onclick="window.location.href='edit_profile.php';" >Modifier mon profil</button>
          </div>
        </div>
      </div>

      <!-- Ajouter Projet -->
      <div id="tabAdd" class="tab-pane fade">
        <div class="card mb-4 shadow-sm">
          <div class="card-body">
            <h5 class="card-title">Ajouter un nouveau projet</h5>
            <form action="add_project.php" method="post">
              <div class="mb-3">
                <label class="form-label">Titre du projet</label>
                <input type="text" id="title" name="titre" class="form-control" required>
              </div>
              <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea id="description" name="description" class="form-control" rows="4" required></textarea>
              </div>
              <div class="mb-3">
                <label class="form-label">Montant à collecter (&euro;)</label>
                <input type="number" id="amount" name="amount" class="form-control" required>
              </div>
              <div class="mb-3">
                <label class="form-label">Date limite</label>
                <input type="date" id="date" name="date_limite" class="form-control" required>
              </div>
              <button type="submit" class="btn btn-primary" onclick="verifform_project()">Ajouter</button>
            </form>
          </div>
        </div>
      </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="script.js"></script>
</body>
</html>
