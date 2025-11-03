<?php
session_start();
//afficher les erreurs pour le développement
include_once "../includes/conf.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'agent') {
    header("Location: ../public/connexion.php");
    exit();
}

// On peut récupérer les transactions de cet agent
$stmt = $pdo->prepare("SELECT * FROM transactions WHERE utilisateur_id = :uid ORDER BY date_operation DESC");
$stmt->execute(['uid' => $_SESSION['user_id']]);
$transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Agent</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
</head>
<body>
    <?php include_once "../includes/header.php"; ?>
    <?php include_once "../includes/sidebar.php"; ?>
<div class="container mt-5">
    <h2>Bienvenue, <?= $_SESSION['nom'] ?> (Agent)</h2>
    <p>Voici vos transactions récentes :</p>

    <table class="table table-bordered">
        <thead>
        <tr>
            <th>ID</th>
            <th>Plateforme</th>
            <th>Type</th>
            <th>Montant</th>
            <th>Numéro Client</th>
            <th>Date</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach($transactions as $t): ?>
            <?php
            // Récupérer le nom de la plateforme
            $stmtP = $pdo->prepare("SELECT nom FROM plateformes WHERE id = :pid");
            $stmtP->execute(['pid' => $t['plateforme_id']]);
            $plateforme = $stmtP->fetchColumn();
            ?>
            <tr>
                <td><?= $t['id'] ?></td>
                <td><?= $plateforme ?></td>
                <td><?= ucfirst($t['type']) ?></td>
                <td><?= number_format($t['montant'], 2, ',', ' ') ?> F</td>
                <td><?= $t['numero_client'] ?></td>
                <td><?= $t['date_operation'] ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <a href="../public/logout.php" class="btn btn-danger">Se déconnecter</a>
    <a href="transaction.php" class="btn btn-primary">Nouvelle Transaction</a>
    <a href="bilan.php" class="btn btn-info">Bilan Journalier</a>
</div>
</body>
</html>
