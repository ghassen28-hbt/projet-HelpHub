<?php
session_start();
if (!isset($_SESSION['id_responsable'])) {
    header('Location: association_login.php');
    exit;
}

// Connexion à la base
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
    "SELECT nom, prenom, cin, email, nom_assoc, adr_assoc, matricule_fiscale
    FROM responsable_assoc
    WHERE id_responsable = :id LIMIT 1"
);
$stmt->bindParam(':id', $_SESSION['id_responsable'], PDO::PARAM_INT);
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
    $nom               = trim($_POST['nom'] ?? '');
    $prenom            = trim($_POST['prenom'] ?? '');
    $cin               = trim($_POST['cin'] ?? '');
    $email             = trim($_POST['email'] ?? '');
    $nom_assoc         = trim($_POST['nom_assoc'] ?? '');
    $adr_assoc         = trim($_POST['adr_assoc'] ?? '');
    $matricule_fiscale = trim($_POST['matricule_fiscale'] ?? '');

    if ($nom && $prenom && $cin && $email && $nom_assoc && $adr_assoc && $matricule_fiscale) {
        try {
            $conn->beginTransaction();
            $sql = 
                "UPDATE responsable_assoc SET
                    nom = :nom,
                    prenom = :prenom,
                    cin = :cin,
                    email = :email,
                    nom_assoc = :nom_assoc,
                    adr_assoc = :adr_assoc,
                    matricule_fiscale = :matricule_fiscale
                WHERE id_responsable = :id";
            $stmt2 = $conn->prepare($sql);
            $stmt2->bindParam(':nom', $nom, PDO::PARAM_STR);
            $stmt2->bindParam(':prenom', $prenom, PDO::PARAM_STR);
            $stmt2->bindParam(':cin', $cin, PDO::PARAM_STR);
            $stmt2->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt2->bindParam(':nom_assoc', $nom_assoc, PDO::PARAM_STR);
            $stmt2->bindParam(':adr_assoc', $adr_assoc, PDO::PARAM_STR);
            $stmt2->bindParam(':matricule_fiscale', $matricule_fiscale, PDO::PARAM_STR);
            $stmt2->bindParam(':id', $_SESSION['id_responsable'], PDO::PARAM_INT);
            $stmt2->execute();
            $conn->commit();
            $success = 'Profil mis à jour avec succès.';
            // Rafraîchir les données
            $user = [
                'nom'               => $nom,
                'prenom'            => $prenom,
                'cin'               => $cin,
                'email'             => $email,
                'nom_assoc'         => $nom_assoc,
                'adr_assoc'         => $adr_assoc,
                'matricule_fiscale' => $matricule_fiscale,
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
  <title>Modifier Profil – HelpHub</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light py-5">
  <div class="container">
    <div class="card shadow-sm">
      <div class="card-header bg-primary text-white" style="display: flex;">
        <h4 class="mb-0">Modifier mon profil</h4>
        <a href="donateur_logout.php" class="btn btn-outline-light btn-sm" style="margin-left: 900px;">Déconnexion</a>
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
              <input type="text" id="vnoma" name="nom" value="<?= htmlspecialchars($user['nom']) ?>" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Prénom</label>
              <input type="text" id="vprenoma" name="prenom" value="<?= htmlspecialchars($user['prenom']) ?>" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">CIN</label>
              <input type="text" id="vcina" name="cin" value="<?= htmlspecialchars($user['cin']) ?>" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Email</label>
              <input type="email" id="vemaila" name="email" value="<?= htmlspecialchars($user['email']) ?>" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Nom de l'association</label>
              <input type="text" id="nom-assoc" name="nom_assoc" value="<?= htmlspecialchars($user['nom_assoc']) ?>" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Adresse</label>
              <input type="text" id="adr-assoc" name="adr_assoc" value="<?= htmlspecialchars($user['adr_assoc']) ?>" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Matricule fiscale</label>
              <input type="text" id="idf" name="matricule_fiscale" value="<?= htmlspecialchars($user['matricule_fiscale']) ?>" class="form-control" required>
            </div>
          </div>
          <div class="mt-4 text-end">
            <button class="btn btn-success" onclick="verifform_insc_assoc()">Enregistrer</button>
            <a href="dashboard_assoc.php" class="btn btn-outline-secondary">Annuler</a>
          </div>
        </form>
      </div>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="script.js"></script>
</body>
</html>
