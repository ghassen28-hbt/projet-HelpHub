<?php
session_start();
if (!isset($_SESSION['id_donateur'])) {
    header('Location: donateur_login.php');
    exit;
}

try {
    // 1) Connexion PDO
    $conn = new PDO(
        "mysql:host=localhost;dbname=helphub;charset=utf8mb4",
        "root", ""
    );
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // 2) Récupération et validation
        $projectId = intval($_POST['id_projet'] ?? 0);
        $amount    = floatval($_POST['montant'] ?? 0);

        // Vérifier que l'ID et le montant sont valides
        if ($projectId <= 0 || $amount <= 0) {
            throw new Exception("Données invalides.");
        }

        // Vérifier le montant restant
        $stmtChk = $conn->prepare("
            SELECT montant_total_a_collecter - montant_total_collecte AS restant
              FROM projet
             WHERE id_projet = :id
        ");
        $stmtChk->execute([':id' => $projectId]);
        $row = $stmtChk->fetch(PDO::FETCH_ASSOC);
        if (!$row || $amount > $row['restant']) {
            throw new Exception("Montant invalide ou supérieur au restant à collecter.");
        }

        // 3) Démarrer transaction
        $conn->beginTransaction();

        // 4) Insérer la participation
        $sqlInsert = "
            INSERT INTO donateur_projet
                (id_projet, id_donateur, montant_participation, date_participation)
            VALUES
                (:pid, :did, :amt, NOW())
        ";
        $stmt = $conn->prepare($sqlInsert);
        $stmt->execute([
            ':pid' => $projectId,
            ':did' => $_SESSION['id_donateur'],
            ':amt' => $amount,
        ]);

        // 5) Mettre à jour le projet
        $sqlUpdate = "
            UPDATE projet
               SET montant_total_collecte = montant_total_collecte + :amt
             WHERE id_projet = :pid
        ";
        $stmt2 = $conn->prepare($sqlUpdate);
        $stmt2->execute([
            ':amt' => $amount,
            ':pid' => $projectId,
        ]);

        // 6) Valider et rediriger
        $conn->commit();
        header("Location: project_detail.php?id={$projectId}&success=1");
        exit;
    }
} catch (Exception $e) {
    // Annuler transaction si nécessaire
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }
    // Afficher l’erreur
    echo "<div class='alert alert-danger'>❌ Erreur : "
         . htmlspecialchars($e->getMessage()) . "</div>";
}
