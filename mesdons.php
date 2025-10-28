<?php
session_start();
if (!isset($_SESSION['id_donateur'])) {
    header('Location: login_donateur.php');
    exit;
}

try {
    $conn = new PDO("mysql:host=localhost;dbname=helphub;charset=utf8mb4", "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Récupérer les dons du donateur
    $stmt = $conn->prepare("
        SELECT p.titre, dp.montant_participation, dp.date_participation
            FROM donateur_projet dp
            JOIN projet p ON dp.id_projet = p.id_projet
            WHERE dp.id_donateur = :id_donateur
            ORDER BY dp.date_participation DESC

    ");
    
    $stmt->execute([':id_donateur' => $_SESSION['id_donateur']]);
    $donations = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Calculer le total
    $stmtTotal = $conn->prepare("
        SELECT SUM(montant_participation) as total
        FROM donateur_projet
        WHERE id_donateur = :id_donateur
    ");
    $stmtTotal->execute([':id_donateur' => $_SESSION['id_donateur']]);
    $total = $stmtTotal->fetchColumn();

} catch (PDOException $e) {
    die("Erreur de connexion : " . htmlspecialchars($e->getMessage()));
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes Dons – HelpHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light py-5">
<div class="container">
    <div class="card shadow-sm">
        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Mes Dons</h4>
            <a href="profile_donateur.php" class="btn btn-outline-light btn-sm">Retour</a>
        </div>
        <div class="card-body">
            <?php if (count($donations) > 0): ?>
                <table class="table table-striped">
                    <thead class="table-success">
                        <tr>
                            <th>Projet</th>
                            <th>Montant Donné (€)</th>
                            <th>Date du Don</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($donations as $don): ?>
                            <tr>
                                <td><?= htmlspecialchars($don['titre']) ?></td>
                                <td><?= number_format($don['montant_participation'], 2, ',', ' ') ?></td>
                                <td><?= htmlspecialchars(date('d/m/Y', strtotime($don['date_participation']))) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <div class="alert alert-success text-end fs-5">
                    Total donné : <strong><?= number_format($total, 2, ',', ' ') ?> €</strong>
                </div>
            <?php else: ?>
                <div class="alert alert-info text-center">
                    Vous n'avez effectué aucun don pour l'instant.
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
