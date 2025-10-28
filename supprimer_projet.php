<?php
session_start();
if (!isset($_SESSION['id_responsable'])) {
    header('Location: association_login.php');
    exit;
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    exit('ID projet non valide.');
}

$id_projet = (int) $_GET['id'];

try {
    $conn = new PDO("mysql:host=localhost;dbname=helphub;charset=utf8mb4", "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Vérifier que le projet appartient bien à l'association connectée
    $stmt = $conn->prepare("SELECT date_limite FROM projet WHERE id_projet = :id_projet AND id_responsable_association = :id_assoc");
    $stmt->execute([
        ':id_projet' => $id_projet,
        ':id_assoc' => $_SESSION['id_responsable']
    ]);
    $projet = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$projet) {
        exit('Projet non trouvé ou vous n\'avez pas le droit de le supprimer.');
    }

    // Vérifier s'il y a des dons liés à ce projet
    $stmt2 = $conn->prepare("SELECT COUNT(*) FROM donateur_projet WHERE id_projet = :id_projet");
    $stmt2->execute([':id_projet' => $id_projet]);
    $nombre_dons = $stmt2->fetchColumn();

    // Vérifier si la date limite est dépassée
    $date_actuelle = date('Y-m-d');
    $date_limite = $projet['date_limite'];

    if ($nombre_dons > 0 && $date_limite >= $date_actuelle) {
        // S'il y a des dons et que la date limite n'est pas encore passée
        exit('Impossible de supprimer : des dons ont été effectués et la date limite n\'est pas dépassée.');
    }

    // Sinon, on peut supprimer le projet
    $stmt3 = $conn->prepare("DELETE FROM projet WHERE id_projet = :id_projet");
    $stmt3->execute([':id_projet' => $id_projet]);

    // Redirection
    $success = "Projet supprimé avec succès";

} catch (PDOException $e) {
    $error = "Erreur : " . $e->getMessage();
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Suppression de projet – HelpHub</title>
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
    rel="stylesheet"
  >
</head>
<body class="bg-light py-5">
  <div class="container">
      <?php if (isset($success)): ?>
        <div class="alert alert-success shadow">
          <h4 class="alert-heading">✅ Succès</h4>
          <p><?= $success ?></p>
          <hr>
          <a href="mes_projets.php" class="btn btn-outline-success">Retour à ma liste de projets</a>
        </div>
      <?php else: ?>
        <div class="alert alert-danger shadow">
          <h4 class="alert-heading">❌ Échec</h4>
          <p><?= htmlspecialchars($error) ?></p>
          <hr>
          <a href="mes_projet.php" class="btn btn-outline-danger">Retour à ma liste de projets</a>
        </div>
      <?php endif; ?>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>