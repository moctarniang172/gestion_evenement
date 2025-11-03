<?php
// Démarrage de la session si non déjà fait
if (!isset($_SESSION)) session_start();

// Vérification de la connexion utilisateur
if (!isset($_SESSION['user_id'])) {
    header("Location: ../public/connexion.php");
    exit();
}

// Connexion à la base
require_once("conf.php");

// Récupérer les infos utilisateur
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

    <!-- Bootstrap CSS + Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Ton style -->
    <link href="../assets/style.css" rel="stylesheet">

    <style>
        /* Style desktop */
        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            background-color: #343a40;
            padding-top: 1rem;
        }

        .sidebar a {
            color: white;
            display: block;
            padding: 10px 15px;
            text-decoration: none;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background-color: #495057;
        }

        /* Pour le bouton hamburger sur mobile */
        .navbar-toggler {
            border: none;
        }

        /* Cacher la sidebar sur mobile */
        @media (max-width: 768px) {
            .sidebar {
                display: none;
            }
        }
    </style>
</head>

<body>

<!-- Barre du haut -->
<nav class="navbar navbar-dark bg-dark px-3">
    <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#menuMobile">
        <span class="navbar-toggler-icon"></span>
    </button>
    <span class="navbar-brand">Mon Tableau de Bord</span>
</nav>

<!-- Menu latéral fixe (PC) -->
<div class="d-none d-md-flex flex-column vh-100 p-3 sidebar">
    <div class="text-center mb-4">
        <img src="<?php echo $photoPath; ?>" alt="Profil" class="rounded-circle border" width="90" height="90">
        <h5 class="mt-2"><?php echo htmlspecialchars($user['nom']); ?></h5>
        <small class="text-muted text-capitalize"><?php echo htmlspecialchars($role); ?></small>
        <hr>
    </div>

    <!-- Liens -->
    <ul class="nav nav-pills flex-column mb-auto">
        <li class="nav-item">
            <a href="<?php echo ($role == 'admin') ? '../admin/dashboard.php' : '../agents/dashboard.php'; ?>"
               class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'dashboard.php') ? 'active' : ''; ?>">
                <i class="bi bi-speedometer2 me-2"></i> Tableau de bord
            </a>
        </li>

        <?php if ($role == 'agent'): ?>
            <li><a href="../agents/transaction.php" class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'transaction.php') ? 'active' : ''; ?>"><i class="bi bi-wallet2 me-2"></i> Transactions</a></li>
            <li><a href="../agents/filtre.php" class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'filtre.php') ? 'active' : ''; ?>"><i class="bi bi-file-earmark-bar-graph me-2"></i> Vérifier Transactions</a></li>
            <li><a href="../agents/bilan.php" class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'bilan.php') ? 'active' : ''; ?>"><i class="bi bi-file-earmark-pdf me-2"></i> Bilan PDF</a></li>
        <?php elseif ($role == 'admin'): ?>
            <li><a href="../admin/transaction.php" class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'transaction.php') ? 'active' : ''; ?>"><i class="bi bi-people me-2"></i> Transactions Agents</a></li>
            <li><a href="../admin/bilan.php" class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'bilan.php') ? 'active' : ''; ?>"><i class="bi bi-file-earmark-bar-graph me-2"></i> Bilan Journalier</a></li>
            <li><a href="../admin/utilisateurs.php" class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'utilisateurs.php') ? 'active' : ''; ?>"><i class="bi bi-person-lines-fill me-2"></i> Gestion Utilisateurs</a></li>
        <?php endif; ?>

        <li><a href="../public/profil.php" class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'profil.php') ? 'active' : ''; ?>"><i class="bi bi-person-circle me-2"></i> Mon Profil</a></li>
    </ul>

    <div class="mt-auto">
        <a href="../public/logout.php" class="btn btn-danger w-100 mt-3">
            <i class="bi bi-box-arrow-right me-2"></i> Déconnexion
        </a>
    </div>
</div>

<!-- Menu Offcanvas (mobile) -->
<div class="offcanvas offcanvas-start bg-dark text-white" tabindex="-1" id="menuMobile">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title">Menu</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">
        <div class="text-center mb-3">
            <img src="<?php echo $photoPath; ?>" alt="Profil" class="rounded-circle border" width="80" height="80">
            <h6 class="mt-2"><?php echo htmlspecialchars($user['nom']); ?></h6>
            <small class="text-muted text-capitalize"><?php echo htmlspecialchars($role); ?></small>
            <hr>
        </div>

        <!-- Liens (mêmes que la sidebar) -->
        <ul class="nav flex-column">
            <li><a href="<?php echo ($role == 'admin') ? '../admin/dashboard.php' : '../agents/dashboard.php'; ?>" class="nav-link text-white"><i class="bi bi-speedometer2 me-2"></i> Tableau de bord</a></li>
            <?php if ($role == 'agent'): ?>
                <li><a href="../agents/transaction.php" class="nav-link text-white"><i class="bi bi-wallet2 me-2"></i> Transactions</a></li>
                <li><a href="../agents/filtre.php" class="nav-link text-white"><i class="bi bi-file-earmark-bar-graph me-2"></i> Vérifier Transactions</a></li>
                <li><a href="../agents/bilan.php" class="nav-link text-white"><i class="bi bi-file-earmark-pdf me-2"></i> Bilan PDF</a></li>
            <?php elseif ($role == 'admin'): ?>
                <li><a href="../admin/transaction.php" class="nav-link text-white"><i class="bi bi-people me-2"></i> Transactions Agents</a></li>
                <li><a href="../admin/bilan.php" class="nav-link text-white"><i class="bi bi-file-earmark-bar-graph me-2"></i> Bilan Journalier</a></li>
                <li><a href="../admin/utilisateurs.php" class="nav-link text-white"><i class="bi bi-person-lines-fill me-2"></i> Gestion Utilisateurs</a></li>
            <?php endif; ?>
            <li><a href="../public/profil.php" class="nav-link text-white"><i class="bi bi-person-circle me-2"></i> Mon Profil</a></li>
        </ul>

        <a href="../public/logout.php" class="btn btn-danger w-100 mt-3">
            <i class="bi bi-box-arrow-right me-2"></i> Déconnexion
        </a>
    </div>
</div>

<!-- Contenu principal -->
<div class="container-fluid" style="margin-left: 260px; padding: 20px;">
    <h3>Bienvenue sur ton tableau de bord 👋</h3>
    <p>Ici, tu peux gérer tes opérations selon ton rôle.</p>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
