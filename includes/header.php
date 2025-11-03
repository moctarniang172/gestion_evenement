<?php
if(!isset($_SESSION)) session_start();

if(!isset($_SESSION['user_id'])) {
    header("Location: ../public/connexion.php");
    exit();
}

// Connexion à la base
require_once("conf.php");

// Récupération de l'utilisateur connecté
$stmt = $pdo->prepare("SELECT nom, role, photos FROM users WHERE id = :id");
$stmt->execute(['id' => $_SESSION['user_id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

$role = $user['role'] ?? '';
$photoPath = empty($user['photos']) ? "../assets/img/default.png" : "../uploads/" . $user['photos'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tableau de bord</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Style personnalisé -->
    <link href="../assets/style.css" rel="stylesheet">
</head>
<body>

<!-- Bouton menu mobile -->
<button id="toggleSidebar" class="btn btn-outline-secondary m-2 d-lg-none">
    <i class="bi bi-list fs-4"></i>
</button>
<!-- Le reste du contenu de la page -->
</body>
</html>