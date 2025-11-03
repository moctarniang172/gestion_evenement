<?php
// Affichage des erreurs pour le développement
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();

// Inclusion des fichiers de configuration et fonctions
require_once("../includes/conf.php"); // Connexion à la base
require_once("../includes/fonction.php"); // Fonctions utiles si nécessaires

$message = "";

if (isset($_POST['submit'])) {
    // Récupération et nettoyage des champs
    $nom = trim($_POST['nom']);
    $email = trim($_POST['email']);
    $mot_de_passe = trim($_POST['mot_de_passe']);
    $role = $_POST['role'];

    // Gestion du fichier photo (facultatif)
    $photo = null; // Valeur par défaut

    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        // Vérifier le type de fichier (jpg, png, jpeg)
        $extensionsAutorisees = ['jpg', 'jpeg', 'png'];
        $extension = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));

        if (in_array($extension, $extensionsAutorisees)) {
            // Créer un nom unique pour éviter les conflits
            $photo = uniqid() . "." . $extension;

            // Dossier où les photos seront enregistrées
            $dossier = "../uploads/";

            // S'assurer que le dossier existe
            if (!is_dir($dossier)) {
                mkdir($dossier, 0777, true);
            }

            // Déplacer la photo depuis le dossier temporaire vers le dossier final
            move_uploaded_file($_FILES['photo']['tmp_name'], $dossier . $photo);
        } else {
            $message = "Format de photo non valide. (JPG, JPEG ou PNG uniquement)";
        }
    }

    // Vérification des champs obligatoires
    if (!empty($nom) && !empty($email) && !empty($mot_de_passe)) {
        // Vérifier si l'email existe déjà
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->execute(['email' => $email]);
        if ($stmt->rowCount() > 0) {
            $message = "Cet email est déjà utilisé.";
        } else {
            // Insertion du nouvel utilisateur
            $stmt = $pdo->prepare("
                INSERT INTO users (nom, email, mot_de_passe, role, photos)
                VALUES (:nom, :email, MD5(:mot_de_passe), :role, :photo)
            ");
            $stmt->execute([
                'nom' => $nom,
                'email' => $email,
                'mot_de_passe' => $mot_de_passe,
                'role' => $role,
                'photo' => $photo
            ]);
            $message = "Inscription réussie ! Vous pouvez maintenant vous connecter.";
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
    <title>Inscription - Multiservice</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-header text-center">
                    <h4>Inscription</h4>
                </div>
                <div class="card-body">
                    <?php if($message != ""): ?>
                        <div class="alert alert-info"><?= $message ?></div>
                    <?php endif; ?>
                    <form method="POST" action="" enctype="multipart/form-data">
                        <!-- enctype obligatoire pour l'upload -->
                        <div class="mb-3">
                            <label>Nom complet</label>
                            <input type="text" name="nom" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Mot de passe</label>
                            <input type="password" name="mot_de_passe" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Photo de profil</label>
                            <input type="file" name="photo" accept="image/*" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label>Rôle</label>
                            <select name="role" class="form-select" required>
                                <option value="agent">Agent</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>
                        <button type="submit" name="submit" class="btn btn-success w-100">S’inscrire</button>
                    </form>
                    <p class="mt-3 text-center">
                        Déjà inscrit ? <a href="connexion.php">Se connecter</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
