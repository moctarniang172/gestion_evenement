<?php
//afficher les erreurs pour le développement
session_start();
include_once "../includes/conf.php";

// Vérifie que l'utilisateur est bien un admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../public/connexion.php");
    exit();
}

// Date du jour
$aujourdhui = date('Y-m-d');

// Récupère tous les agents
$stmt_agents = $pdo->query("SELECT * FROM users WHERE role='agent'");
$agents = $stmt_agents->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Bilan journalier - Admin</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
</head>
<body>
    <?php include_once "../includes/header.php"; ?> 
    <?php include_once "../includes/sidebar.php"; ?>
<div class="container mt-5">
    <h2>Bilan journalier - Admin</h2>
    <p>Date : <?= $aujourdhui ?></p>

    <?php foreach($agents as $agent): 
        // Récupère les transactions de l'agent pour aujourd'hui
        $stmt_trans = $pdo->prepare("SELECT * FROM transactions WHERE utilisateur_id = :uid AND DATE(date_operation) = :today ORDER BY date_operation DESC");
        $stmt_trans->execute([
            'uid' => $agent['id'],
            'today' => $aujourdhui
        ]);
        $transactions = $stmt_trans->fetchAll(PDO::FETCH_ASSOC);

        // Calcul des totaux pour chaque agent
        $total_depot = 0;
        $total_retrait = 0;
        foreach($transactions as $t) {
            if($t['type'] == 'depot') $total_depot += $t['montant'];
            if($t['type'] == 'retrait') $total_retrait += $t['montant'];
        }
        $solde = $total_depot - $total_retrait;
    ?>

    <div class="card mb-4">
        <div class="card-header">
            <strong>Agent :</strong> <?= $agent['nom'] ?> (ID: <?= $agent['id'] ?>)
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Plateforme</th>
                        <th>Type</th>
                        <th>Montant</th>
                        <th>Numéro Client</th>
                        <th>Heure</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach($transactions as $t): 
                    // Récupération du nom de la plateforme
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
                        <td><?= date('H:i:s', strtotime($t['date_operation'])) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>

            <div class="alert alert-info">
                <p>Total dépôts : <?= number_format($total_depot, 2, ',', ' ') ?> F</p>
                <p>Total retraits : <?= number_format($total_retrait, 2, ',', ' ') ?> F</p>
                <p>Solde de l'agent : <?= number_format($solde, 2, ',', ' ') ?> F</p>
            </div>
        </div>
    </div>

    <?php endforeach; ?>

    <a href="dashboard.php" class="btn btn-secondary">Retour au Dashboard</a>
</div>
</body>
</html>
