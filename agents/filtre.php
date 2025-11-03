<?php
// ==========================================
// 🔹 CONFIGURATION ET SÉCURITÉ
// ==========================================
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();

// Connexion à la base de données
require_once("../includes/conf.php");

// Vérifier que l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header("Location: ../public/connexion.php");
    exit();
}

// ==========================================
// 🔹 RÉCUPÉRATION DES FILTRES
// ==========================================
$tel_client = trim($_GET['tel_client'] ?? '');       // numéro de téléphone
$date_operation = $_GET['date_operation'] ?? '';     // date de l'opération

// ==========================================
// 🔹 RÉCUPÉRATION DU RÔLE DE L'UTILISATEUR
// ==========================================
$stmt = $pdo->prepare("SELECT role FROM users WHERE id = :id");
$stmt->execute(['id' => $_SESSION['user_id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
$role = $user['role'] ?? 'agent';

// ==========================================
// 🔹 CONSTRUCTION DE LA REQUÊTE AVEC RESTRICTION
// ==========================================
$query = "SELECT t.*, u.nom AS agent_nom 
          FROM transactions t 
          LEFT JOIN users u ON t.utilisateur_id = u.id
          WHERE 1";

$params = [];

// Si l'utilisateur est un agent, il ne voit que ses transactions
if ($role === 'agent') {
    $query .= " AND t.utilisateur_id = :uid";
    $params['uid'] = $_SESSION['user_id'];
}

// Filtre par numéro de téléphone si renseigné
if (!empty($tel_client)) {
    $query .= " AND t.numero_client LIKE :numero_client";
    $params['numero_client'] = "%$tel_client%";
}

// Filtre par date si renseignée
if (!empty($date_operation)) {
    $query .= " AND DATE(t.date_operation) = :date_operation";
    $params['date_operation'] = $date_operation;
}

// ==========================================
// 🔹 EXÉCUTION DE LA REQUÊTE
// ==========================================
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Filtrer les transactions</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<?php include_once "../includes/header.php"; ?>
<?php include_once "../includes/sidebar.php"; ?>

<div class="container mt-4">
    <h3 class="text-center mb-4">🔎 Filtrer les Transactions</h3>

    <!-- Formulaire de filtrage -->
    <form method="GET" class="row g-3 mb-4 justify-content-center">
        <!-- Numéro de téléphone -->
        <div class="col-md-4">
            <label for="tel_client" class="form-label">Numéro de téléphone :</label>
            <input type="text" name="tel_client" id="tel_client" class="form-control" 
                   value="<?= htmlspecialchars($tel_client) ?>" placeholder="Ex: 77xxxxxxx">
        </div>

        <!-- Date -->
        <div class="col-md-3">
            <label for="date_operation" class="form-label">Date :</label>
            <input type="date" name="date_operation" id="date_operation" class="form-control" 
                   value="<?= htmlspecialchars($date_operation) ?>">
        </div>

        <!-- Boutons -->
        <div class="col-md-2 d-flex align-items-end">
            <button type="submit" class="btn btn-primary w-100">Filtrer</button>
        </div>
        <div class="col-md-2 d-flex align-items-end">
            <a href="transactions.php" class="btn btn-secondary w-100">Réinitialiser</a>
        </div>
    </form>

    <!-- Tableau des transactions -->
    <div class="card shadow-sm">
        <div class="card-body">
            <?php if (count($transactions) > 0): ?>
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>Date</th>
                            <th>Téléphone</th>
                            <th>Montant</th>
                            <th>Type</th>
                            <th>Agent</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($transactions as $t): ?>
                            <tr>
                                <td><?= htmlspecialchars($t['date_operation']) ?></td>
                                <td><?= htmlspecialchars($t['numero_client'] ?? '---') ?></td>
                                <td><?= number_format($t['montant'], 0, ',', ' ') ?> FCFA</td>
                                <td><?= htmlspecialchars($t['type'] ?? '---') ?></td>
                                <td><?= htmlspecialchars($t['agent_nom'] ?? '---') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="alert alert-warning text-center">
                    Aucune transaction trouvée.
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

</body>
</html>
