<?php
session_start();
if (!isset($_SESSION['id_donateur'])) {
    header('Location: donateur_login.php');
    exit;
}

// Connexion à la BDD
try {
    $conn = new PDO(
        "mysql:host=localhost;dbname=helphub;charset=utf8mb4",
        "root", ""
    );
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    exit("Erreur de connexion DB : " . $e->getMessage());
}

// Récupération des données existantes
$stmt = $conn->prepare(
    "SELECT nom, prenom, cin, email, pseudo
     FROM donateur
     WHERE id_donateur = :id LIMIT 1"
);
$stmt->bindParam(':id', $_SESSION['id_donateur'], PDO::PARAM_INT);
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$user) {
    exit('Profil introuvable.');
}

$success = '';
$error   = '';

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validation basique
    $nom    = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $cin    = trim($_POST['cin'] ?? '');
    $email  = trim($_POST['email'] ?? '');
    $pseudo = trim($_POST['pseudo'] ?? '');

    if ($nom && $prenom && $cin && $email && $pseudo) {
        try {
            $conn->beginTransaction();
            $sql = 
                "UPDATE donateur SET
                    nom    = :nom,
                    prenom = :prenom,
                    cin    = :cin,
                    email  = :email,
                    pseudo = :pseudo
                 WHERE id_donateur = :id";
            $stmt2 = $conn->prepare($sql);
            $stmt2->bindParam(':nom',    $nom,    PDO::PARAM_STR);
            $stmt2->bindParam(':prenom', $prenom, PDO::PARAM_STR);
            $stmt2->bindParam(':cin',    $cin,    PDO::PARAM_STR);
            $stmt2->bindParam(':email',  $email,  PDO::PARAM_STR);
            $stmt2->bindParam(':pseudo', $pseudo, PDO::PARAM_STR);
            $stmt2->bindParam(':id',     $_SESSION['id_donateur'], PDO::PARAM_INT);
            $stmt2->execute();
            $conn->commit();
            $success = 'Profil mis à jour avec succès.';
            // Rafraîchir les données
            $user = [
                'nom'    => $nom,
                'prenom' => $prenom,
                'cin'    => $cin,
                'email'  => $email,
                'pseudo' => $pseudo,
            ];
        } catch (Exception $e) {
            $conn->rollBack();
            $error = 'Erreur lors de la mise à jour : ' . htmlspecialchars($e->getMessage());
        }
    } else {
        $error = 'Tous les champs sont requis.';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Modifier Profil Donateur – HelpHub</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light py-5">
  <div class="container">
    <div class="card shadow-sm">
      <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
        <h4 class="mb-0">Modifier mon profil</h4>
        <a href="donateur_logout.php" class="btn btn-outline-light btn-sm">Déconnexion</a>
      </div>
      <div class="card-body">
        <?php if ($success): ?>
          <div class="alert alert-success"><?= $success ?></div>
        <?php endif ?>
        <?php if ($error): ?>
          <div class="alert alert-danger"><?= $error ?></div>
        <?php endif ?>
        <form method="post">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Nom</label>
              <input type="text" id="vnom" name="nom" value="<?= htmlspecialchars($user['nom']) ?>" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Prénom</label>
              <input type="text" id="vprenom" name="prenom" value="<?= htmlspecialchars($user['prenom']) ?>" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">CIN</label>
              <input type="text" id="vcin" name="cin" value="<?= htmlspecialchars($user['cin']) ?>" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Email</label>
              <input type="email" id="veamil" name="email" value="<?= htmlspecialchars($user['email']) ?>" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Pseudo</label>
              <input type="text" id="pseudo-don" name="pseudo" value="<?= htmlspecialchars($user['pseudo']) ?>" class="form-control" required>
            </div>
          </div>
          <div class="mt-4 text-end">
            <button class="btn btn-success" onclick="verifform_insc_donateur()">Enregistrer</button>
            <a href="profile_donateur.php" class="btn btn-outline-secondary">Retour</a>
          </div>
        </form>
      </div>
    </div>
  </div>
  <script src="script.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>