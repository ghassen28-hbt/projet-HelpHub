<?php
    session_start();
// 1) Connexion à la base de données
    $servername = 'localhost';
    $username   = 'root';
    $password   = '';

    try {
        $conn = new PDO(
            "mysql:host=$servername;dbname=helphub;charset=utf8mb4",
            $username,
            $password
        );
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
        exit("Erreur de connexion : " . $e->getMessage());
    }



    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['vnoma'])) {
        try {
            $conn->beginTransaction();

            $sqlAssoc = "
                INSERT INTO responsable_assoc
                (nom, prenom, CIN, email,
                nom_assoc, adr_assoc,
                matricule_fiscale,  pseudo, pwrd)
                VALUES
                (:vnom, :vprenom, :vcin, :vemail,
                :nom_assoc, :adr_assoc,
                :idf,  :pseudo, :pswd)
            ";
            $stmtAssoc = $conn->prepare($sqlAssoc);
            $stmtAssoc->bindParam(':vnom',       $_POST['vnoma'],       PDO::PARAM_STR);
            $stmtAssoc->bindParam(':vprenom',    $_POST['vprenoma'],    PDO::PARAM_STR);
            $stmtAssoc->bindParam(':vcin',       $_POST['vcina'],       PDO::PARAM_STR);
            $stmtAssoc->bindParam(':vemail',     $_POST['vemaila'],     PDO::PARAM_STR);
            $stmtAssoc->bindParam(':nom_assoc',  $_POST['nom-assoc'],   PDO::PARAM_STR);
            $stmtAssoc->bindParam(':adr_assoc',  $_POST['adr-assoc'],   PDO::PARAM_STR);
            $stmtAssoc->bindParam(':idf',        $_POST['idf'],         PDO::PARAM_STR);
            $stmtAssoc->bindParam(':pseudo',     $_POST['pseudo-assoc'], PDO::PARAM_STR);
            $hashedPwAssoc = password_hash($_POST['pswd1-assoc'], PASSWORD_DEFAULT);
            $stmtAssoc->bindParam(':pswd',       $hashedPwAssoc,              PDO::PARAM_STR);

            $stmtAssoc->execute();
            $conn->commit();
            echo "<p style='color:green;'>✅ Inscription de l'association réussie !</p>";
        } catch (PDOException $e) {
            $conn->rollBack();
            echo "<p style='color:red;'>❌ Erreur lors de l'inscription : "
                . htmlspecialchars($e->getMessage()) . "</p>";
        }
    }
    // 2) Vérification de l'existence du pseudo
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pseudo-assoc-log']) && isset($_POST['pswd-assoc-log'])) {
    try {
        $sqlex = "
        SELECT  id_responsable   AS id, nom, prenom, email, pseudo, pwrd
        FROM responsable_assoc
        WHERE pseudo = :pseudo
        LIMIT 1
    ";
        $stmt = $conn->prepare($sqlex);
        $stmt->bindParam(':pseudo', $_POST['pseudo-assoc-log'], PDO::PARAM_STR);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($user) {
            // 5) Vérification du mot de passe
            if (password_verify($_POST['pswd-assoc-log'], $user['pwrd'])) {
                 // OK, on stocke l'ID en session et on redirige
                $_SESSION['id_responsable'] = $user['id'];
                header('Location: profile_assoc.php');
                exit;
            } else {
                // Mauvais mot de passe
                echo "<p style='color:red;'>❌ Mot de passe incorrect.</p>";
            }
        } else {
            // Aucun utilisateur trouvé
            echo "<p style='color:red;'>❌ Aucun compte ne correspond au pseudo fourni.</p>";
        }

    } catch (PDOException $e) {
        // En cas d’erreur SQL
        echo "<p style='color:red;'>❌ Erreur lors de la vérification : "
            . htmlspecialchars($e->getMessage()) . "</p>";
    }
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion Donateur – HelpHub</title>
    <!-- Bootstrap 5 CDN -->
    <link 
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" 
        rel="stylesheet">
    <link rel="stylesheet" href="index.css">

</head>
<body id="body-don" class="bg-light">
<div class="card card-login w-100" style="max-width: 400px;">
    <div class="card-body p-4">
        <h1 class="welcome-text text-center">Je suis Association </h1>

        <!-- Onglets Login / Sign in -->
        <ul class="nav nav-tabs mb-3 justify-content-center" id="authTabs" role="tablist">
            <li class="nav-item" role="presentation">
            <button 
                class="nav-link active" 
                id="login-tab" 
                data-bs-toggle="tab" 
                data-bs-target="#login" 
                type="button" 
                role="tab"
            >
                Login
            </button>
            </li>
            <li class="nav-item" role="presentation">
            <button 
                class="nav-link" 
                id="signin-tab" 
                data-bs-toggle="tab" 
                data-bs-target="#signin" 
                type="button" 
                role="tab"
            >
                Sign in
            </button>
            </li>
        </ul>

    <div class="tab-content" id="authTabsContent">
        <!-- Formulaire Login -->
        <div class="tab-pane fade show active" id="login" role="tabpanel">
        <form action="" method="post" class="px-2">
            <div class="mb-3">
                <label for="pseudo-assoc-log" class="form-label visually-hidden">Pseudo</label>
                <input type="text" class="form-control" id="pseudo-assoc-log" name="pseudo-assoc-log" placeholder="Pseudo" required>
            </div>
            <div class="mb-4">
                <label for="pswd1-assoc-log" class="form-label visually-hidden">Mot de passe</label>
                <input type="password" class="form-control" id="pswd-assoc-log" name="pswd-assoc-log" placeholder="Mot de passe" required>
            </div>
            <div class="d-grid">
                <button type="submit" class="btn btn-primary" onclick="check_account_assoc()">Connexion</button>
                <div class="text-center">
                    <a href="#" class="text-muted small">Déjà inscrit? Se connecter</a>
                </div>
            </div>
        </form>
        </div>
        <!-- Formulaire Sign in -->
        <div class="tab-pane fade" id="signin" role="tabpanel">
        <form action="" method="post" enctype="multipart/form-data" class="px-2" style="max-width: 400px;">
            <!-- Personal Information -->
            <div class="mb-3">
                <label for="vnoma" class="form-label">Nom complet</label>
                <input type="text" class="form-control" id="vnoma" name="vnoma" placeholder="Votre nom complet" required>
            </div>
            <div class="mb-3">
                <label for="vnoma" class="form-label">prenom  </label>
                <input type="text" class="form-control" id="vprenoma" name="vprenoma" placeholder="Votre prenom " required>
            </div>

            <div class="mb-3">
                <label for="vcina" class="form-label">Numéro CIN</label>
                <input type="text" class="form-control" id="vcina" name="vcina" placeholder="Numéro CIN" required>
            </div>

            <div class="mb-3">
                <label for="vemail" class="form-label">Adresse email</label>
                <input type="email" class="form-control" id="vemaila" name="vemaila" placeholder="exemple@email.com" required>
            </div>

            <!-- Association Information -->
            <div class="mb-3">
                <label for="nom-assoc" class="form-label">Nom de l'association</label>
                <input type="text" class="form-control" id="nom-assoc" name="nom-assoc" placeholder="Nom officiel de l'association" required>
            </div>

            <div class="mb-3">
                <label for="adr-assoc" class="form-label">Adresse</label>
                <input type="text" class="form-control" id="adr-assoc" name="adr-assoc" placeholder="Adresse complète de l'association" required>
            </div>

            <div class="mb-3">
                <label for="idf" class="form-label">Identifiant fiscal</label>
                <input type="text" class="form-control" id="idf" name="idf" placeholder="Ex: ABC123"  required>
            </div>

            <div class="mb-3">
                <label for="logo" class="form-label">Logo</label>
                <input type="file" class="form-control" id="logo" name="logo" accept=".png,.jpg,.jpeg" required>
                <div class="form-text">Formats acceptés: PNG, JPG, JPEG (max. 5MB)</div>
            </div>

            <!-- Account Credentials -->
            <div class="mb-3">
                <label for="pseudo-assoc" class="form-label">pseudo d'utilisateur</label>
                <input type="text" class="form-control" id="pseudo-assoc" name="pseudo-assoc" placeholder="Choisissez un pseudonyme" required>
            </div>

            <div class="mb-3">
                <label for="pswd1-assoc" class="form-label">Mot de passe</label>
                <input type="password" class="form-control" id="pswd1-assoc" name="pswd1-assoc" placeholder="Minimum 8 caractères" minlength="8" required>
            </div>

            <div class="mb-4">
                <label for="pswd2-assoc" class="form-label">Confirmation</label>
                <input type="password" class="form-control" id="pswd2-assoc" name="pswd2-assoc" placeholder="Confirmez votre mot de passe" required>
            </div>

            <div class="d-grid gap-3">
                <button type="submit" class="btn btn-primary"  onclick="verifform_insc_assoc()">Créer un compte</button>
                <div class="text-center">
                <a href="#login" class="text-muted small">Déjà inscrit? Se connecter</a>
                </div>
            </div>
            </form>
        </div>
        


    </div>
</div>
<script src="script.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>