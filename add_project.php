<?php
session_start();
if (!isset($_SESSION['id_responsable'])) {
    header('Location: association_login.php');
    exit;
}

$conn = new PDO("mysql:host=localhost;dbname=helphub;charset=utf8mb4","root","");
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['titre'])) {
    try {
        $conn->beginTransaction();

        $sql = "
            INSERT INTO projet
                (titre,
                description,
                montant_total_a_collecter,
                montant_total_collecte,
                date_limite,
                id_responsable_association)
            VALUES
                (:titre,
                :description,
                :target,
                0,
                :deadline,
                :idResp)
        ";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':titre',       $_POST['titre'],                          PDO::PARAM_STR);
        $stmt->bindParam(':description', $_POST['description'],                    PDO::PARAM_STR);
        $stmt->bindParam(':target',      $_POST['amount'],     PDO::PARAM_STR);
        $stmt->bindParam(':deadline',    $_POST['date_limite'],                    PDO::PARAM_STR);
        $stmt->bindParam(':idResp',      $_SESSION['id_responsable'],              PDO::PARAM_INT);

        $stmt->execute();
        $newId = $conn->lastInsertId();
        $conn->commit();

        echo "<p style='color:green;'>✅ Projet #{$newId} ajouté, collecte initiale : 0 €</p>";
    } catch (Exception $e) {
        $conn->rollBack();
        echo "<p style='color:red;'>❌ Erreur : " . htmlspecialchars($e->getMessage()) . "</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Ajouter un Projet – HelpHub</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .project-card { border-radius: 1rem; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
    .bg-gradient { background: linear-gradient(45deg,#007bff,#6610f2); }
  </style>
</head>
<body class="bg-light py-5">
    <div class="container">
        <div class="card success-card mb-4">
            <div class="card-header bg-success-gradient text-white">
            <h3 class="mb-0">✅ Projet ajouté avec succès !</h3>
            </div>
        <div class="card-body">
            <p class="lead">Voici les détails de votre nouveau projet :</p>
            <ul class="list-group list-group-flush mb-4">
                <li class="list-group-item"><strong>Titre :</strong> <?= htmlspecialchars($_POST['titre']) ?></li>
                <li class="list-group-item"><strong>Description :</strong> <?= nl2br(htmlspecialchars($_POST['description'])) ?></li>
                <li class="list-group-item"><strong>Montant cible :</strong><?= number_format($_POST['amount']) ?> &euro;</li>
                <li class="list-group-item"><strong>Montant collecté :</strong> 0  &euro;</li>
                <li class="list-group-item"><strong>Restant à collecter :</strong> <?= number_format($_POST['amount']) ?> &euro;</li>
                <li class="list-group-item"><strong>Date limite :</strong> <?= htmlspecialchars($_POST['date_limite']) ?></li>
            </ul>
            <a href="dashboard_assoc.php" class="btn btn-outline-success">Retour au Dashboard</a>
            </div>
            </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
