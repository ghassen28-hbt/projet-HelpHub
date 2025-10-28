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

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['vnom'])) {
      try {
          $conn->beginTransaction();

          $sqlDon = "
              INSERT INTO donateur
              (nom, prenom, email, CIN, pseudo, pwrd)
              VALUES
              (:nom, :prenom, :email, :cin, :pseudo, :pwrd)
          ";

          $stmtDon = $conn->prepare($sqlDon);
          $stmtDon->bindParam(':nom',    $_POST['vnom'],     PDO::PARAM_STR);
          $stmtDon->bindParam(':prenom', $_POST['vprenom'],  PDO::PARAM_STR);
          $stmtDon->bindParam(':email',  $_POST['vemail'],   PDO::PARAM_STR);
          $stmtDon->bindParam(':cin',    $_POST['vcin'],     PDO::PARAM_STR);
          $stmtDon->bindParam(':pseudo', $_POST['pseudo-don'],  PDO::PARAM_STR);
          $hashedPwDon = password_hash($_POST['pswd1-don'], PASSWORD_DEFAULT);
          $stmtDon->bindParam(':pwrd',       $hashedPwDon,              PDO::PARAM_STR);
          $stmtDon->execute();
          $conn->commit();

          echo "<p style='color:green;'> Inscription de donateur réussie !</p>";
      } catch (PDOException $e) {
          $conn->rollBack();
          echo "❌ Échec insertion donateur : " . $e->getMessage() . "<br>";
      }
  }



  // 2) Vérification de l'existence du pseudo (Donateur)
if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['pseudo-donateur'])
    && isset($_POST['pswd1-donateur'])
) {
    try {
        $sqlex = "
            SELECT 
                id_donateur   AS id,
                nom,
                prenom,
                email,
                cin,
                pseudo,
                pwrd
            FROM donateur
            WHERE pseudo = :pseudo
            LIMIT 1
        ";
        $stmt = $conn->prepare($sqlex);
        $stmt->bindParam(':pseudo', $_POST['pseudo-don'], PDO::PARAM_STR);
        $stmt->execute();

        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($user) {
            // Vérification du mot de passe
            if (password_verify($_POST['pswd1-don'], $user['pwrd'])) {
                // OK, on stocke l’ID en session et on redirige
                $_SESSION['id_donateur'] = $user['id'];
                header('Location: profile_donateur.php');
                exit;
            } else {
                echo "<p style='color:red;'>❌ Mot de passe incorrect.</p>";
            }
        } else {
            echo "<p style='color:red;'>❌ Aucun compte ne correspond au pseudo fourni.</p>";
        }

    } catch (PDOException $e) {
        echo "<p style='color:red;'>❌ Erreur lors de la vérification : "
            . htmlspecialchars($e->getMessage()) . "</p>";
    }
}


// 2) Vérification de l'existence du pseudo (Donateur)
if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['pseudo-donateur'])
    && isset($_POST['pswd1-donateur'])
) {
    try {
        $sqlex = "
            SELECT 
                id_donateur   AS id,
                nom,
                prenom,
                email,
                cin,
                pseudo,
                pwrd
            FROM donateur
            WHERE pseudo = :pseudo
            LIMIT 1
        ";
        $stmt = $conn->prepare($sqlex);
        $stmt->bindParam(':pseudo', $_POST['pseudo-donateur'], PDO::PARAM_STR);
        $stmt->execute();

        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($user) {
            // Vérification du mot de passe
            if (password_verify($_POST['pswd1-donateur'], $user['pwrd'])) {
                // OK, on stocke l’ID en session et on redirige
                $_SESSION['id_donateur'] = $user['id'];
                header('Location: profile_donateur.php');
                exit;
            } else {
                echo "<p style='color:red;'>❌ Mot de passe incorrect.</p>";
            }
        } else {
            echo "<p style='color:red;'>❌ Aucun compte ne correspond au pseudo fourni.</p>";
        }

    } catch (PDOException $e) {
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
    rel="stylesheet"
  >
  <link rel="stylesheet" href="index.css">

</head>
<body id="body-don" class="bg-light">
  <div class="card card-login w-100" style="max-width: 400px;">
    <div class="card-body p-4">
      <h1 class="welcome-text text-center">Je suis Donateur</h1>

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
        <div 
          class="tab-pane fade show active" 
          id="login" 
          role="tabpanel"
        >
          <form action="" method="post" class="px-2">
            <div class="mb-3">
              <label for="pseudo-donateur" class="form-label visually-hidden">Pseudo</label>
              <input 
                type="text" 
                class="form-control" 
                id="pseudo-donateur" 
                name="pseudo-donateur" 
                placeholder="Pseudo" 
                required
              >
            </div>
            <div class="mb-4">
              <label for="pswd1" class="form-label visually-hidden">Mot de passe</label>
              <input 
                type="password" 
                class="form-control" 
                id="pswd1-donateur" 
                name="pswd1-donateur" 
                placeholder="Mot de passe" 
                required
              >
            </div>
            <div class="d-grid">
              <button type="submit" class="btn btn-primary" onclick="check_account_donateur()">
                Connexion
              </button>
            </div>
          </form>
        </div>

        <!-- Formulaire Sign in -->
        <div 
          class="tab-pane fade" 
          id="signin" 
          role="tabpanel" style="width: 300px;">
        <form action="" method="post" class="px-2">
          <div class="mb-3">
                <label for="vnom" class="form-label visually-hidden">Votre Nom</label>
                <input type="text" class="form-control" id="vnom" name="vnom" placeholder="votre nom" required>
          </div>
          <div class="mb-3">
                <label for="vprenom" class="form-label visually-hidden">Votre prenom</label>
                <input type="text" class="form-control" id="vprenom" name="vprenom" placeholder="Votre prenom" required>
          </div>
          <div class="mb-3">
                <label for="vcin" class="form-label visually-hidden">votre N°cin</label>
                <input type="text" class="form-control" id="vcin" name="vcin" placeholder="N°CIN" required>
          </div>
          <div class="mb-3">
              <label for="vemail" class="form-label visually-hidden">Email</label>
              <input type="email" class="form-control" id="vemail" name="vemail" placeholder="Votre email" require>
            </div>
          <div class="mb-3">
              <label for="pseudo-don" class="form-label visually-hidden">Pseudo</label>
              <input type="text" class="form-control" id="pseudo-don" name="pseudo-don" placeholder="Choisissez un pseudo" require>
            </div>
            <div class="mb-3">
              <label for="pswd1-don" class="form-label visually-hidden">Mot de passe</label>
              <input type="password" class="form-control" id="pswd1-don"name="pswd1-don" placeholder="Mot de passe" require>
            </div>
            <div class="mb-3">
              <label for="pswd2-don" class="form-label visually-hidden">Confirmé votre Mot de passe</label>
              <input type="password" class="form-control" id="pswd2-don" name="pswd2-don" placeholder=" confirmé votre Mot de passe" require>
            </div>

            <div class="d-grid">
              <button type="submit" class="btn btn-primary" onclick=" verifform_insc_donateur()">Créer un compte</button>
            </div>
          </form>
        </div>
      </div>

    </div>
  </div>
<script src="script.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>