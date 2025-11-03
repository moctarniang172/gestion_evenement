<?php
//afficher les erreurs pour le développement
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();
include_once "../includes/conf.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../public/connexion.php");
    exit();
}

// On peut récupérer le nombre d'agents et de transactions pour l'affichage
$total_agents = $pdo->query("SELECT COUNT(*) FROM users WHERE role='agent'")->fetchColumn();
$total_transactions = $pdo->query("SELECT COUNT(*) FROM transactions")->fetchColumn();
$total_plateformes = $pdo->query("SELECT COUNT(*) FROM plateformes")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
</head>
<body>
    <?php include_once "../includes/header.php"; ?>
    <?php include_once "../includes/sidebar.php"; ?>
<div class="container mt-5">
    <h2>Bienvenue, <?= $_SESSION['nom'] ?></h2>
    <p>Voici un résumé du système :</p>
    <div class="row">
        <div class="col-md-4">
            <div class="card text-center bg-light mb-3">
                <div class="card-body">
                    <h5>Total Agents</h5>
                    <p class="display-6"><?= $total_agents ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center bg-light mb-3">
                <div class="card-body">
                    <h5>Total Transactions</h5>
                    <p class="display-6"><?= $total_transactions ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center bg-light mb-3">
                <div class="card-body">
                    <h5>Total Plateformes</h5>
                    <p class="display-6"><?= $total_plateformes ?></p>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
