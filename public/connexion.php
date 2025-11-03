<?php
session_start();
include_once "../includes/conf.php"; // Connexion à la base
include_once "../includes/fonction.php"; // Fonctions si nécessaire

$message = "";

// Vérification du formulaire
if (isset($_POST['submit'])) {
    $email = trim($_POST['email']);
    $mot_de_passe = trim($_POST['mot_de_passe']);

    if (!empty($email) && !empty($mot_de_passe)) {
        // Requête pour vérifier l'utilisateur
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email AND mot_de_passe = MD5(:mot_de_passe)");
        $stmt->execute(['email' => $email, 'mot_de_passe' => $mot_de_passe]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            // Stocker les informations dans la session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nom'] = $user['nom'];
            $_SESSION['role'] = $user['role'];

            // Redirection selon le rôle
            if ($user['role'] == 'admin') {
                header("Location: ../admin/dashboard.php");
                exit();
            } else {
                header("Location: ../agents/dashboard.php");
                exit();
            }
        } else {
            $message = "Email ou mot de passe incorrect.";
        }
    } else {
        $message = "Veuillez remplir tous les champs.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion - Multiservice</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header text-center">
                    <h4>Connexion</h4>
                </div>
                <div class="card-body">
                    <?php if($message != ""): ?>
                        <div class="alert alert-danger"><?= $message ?></div>
                    <?php endif; ?>
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Mot de passe</label>
                            <input type="password" name="mot_de_passe" class="form-control" required>
                        </div>
                        <button type="submit" name="submit" class="btn btn-primary w-100">Se connecter</button>
                        <a href="register.php" class="btn btn-link">Créer un compte</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
