<?php
//afficher les erreurs pour le développement
session_start(); // Démarre la session pour récupérer les informations de l'utilisateur connecté
include_once "../includes/conf.php"; // Connexion à la base de données
include_once "../includes/fonction.php"; // Fonctions réutilisables si besoin

// Vérifie si l'utilisateur est bien un agent
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'agent') {
    header("Location: ../public/connexion.php"); // Redirige vers login si non autorisé
    exit();
}

// Initialisation des variables pour messages
$message = "";

// Vérifie si le formulaire de transaction est soumis
if (isset($_POST['submit'])) {
    // Récupération des données du formulaire
    $type = $_POST['type']; // 'depot' ou 'retrait'
    $plateforme_id = $_POST['plateforme']; // ID de la plateforme choisie
    $montant = $_POST['montant']; // Montant de l'opération 
    $numero_client = $_POST['numero_client']; // Numéro du client
    $agent_id = $_SESSION['user_id']; // ID de l'agent connecté

    // Vérifie que tous les champs sont remplis
    if (!empty($type) && !empty($plateforme_id) && !empty($montant) && !empty($numero_client)) {
        // Prépare la requête pour insérer la transaction dans la table
        $stmt = $pdo->prepare("
            INSERT INTO transactions (utilisateur_id, plateforme_id, type, montant, numero_client, date_operation)
            VALUES (:agent_id, :plateforme_id, :type, :montant, :numero_client, NOW())
        ");

        // Exécute la requête avec les valeurs réelles
        $stmt->execute([
            'agent_id' => $agent_id,
            'plateforme_id' => $plateforme_id,
            'type' => $type,
            'montant' => $montant,
            'numero_client' => $numero_client
        ]);

        $message = "Transaction enregistrée avec succès !";
    } else {
        $message = "Veuillez remplir tous les champs.";
    }
}

// Récupère la liste des plateformes pour le formulaire
$plateformes = $pdo->query("SELECT * FROM plateformes ORDER BY nom ASC")->fetchAll(PDO::FETCH_ASSOC);

// Récupère les transactions récentes de l'agent
$stmt = $pdo->prepare("SELECT * FROM transactions WHERE utilisateur_id = :uid ORDER BY date_operation DESC");
$stmt->execute(['uid' => $_SESSION['user_id']]);
$transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Transactions Agent</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
</head>
<body>
    <?php include_once "../includes/header.php"; ?>
    <?php include_once "../includes/sidebar.php"; ?>
<div class="container mt-5">
    <h2>Bonjour, <?= $_SESSION['nom'] ?> !</h2>
    <p>Enregistrez ici vos dépôts et retraits :</p>

    <!-- Affichage du message -->
    <?php if($message != ""): ?>
        <div class="alert alert-info"><?= $message ?></div>
    <?php endif; ?>

    <!-- Formulaire de transaction -->
    <form method="POST" action="">
        <div class="mb-3">
            <label>Type d'opération</label>
            <select name="type" class="form-select" required>
                <option value="">--Choisir--</option>
                <option value="depot">Dépôt</option>
                <option value="retrait">Retrait</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Plateforme</label>
            <select name="plateforme" class="form-select" required>
                <option value="">--Choisir--</option>
                <?php foreach($plateformes as $p): ?>
                    <option value="<?= $p['id'] ?>"><?= $p['nom'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label>Montant (F)</label>
            <input type="number" name="montant" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Numéro du client</label>
            <input type="text" name="numero_client" class="form-control" required>
        </div>
        <button type="submit" name="submit" class="btn btn-primary">Enregistrer</button>
    </form>

    <hr>

    <!-- Tableau des transactions récentes -->
    <h4>Transactions récentes</h4>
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
            // Récupère le nom de la plateforme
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
</div>
</body>
</html>
