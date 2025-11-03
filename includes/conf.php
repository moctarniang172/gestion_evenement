<?php
// Affichage des erreurs pour le développement
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Paramètres de connexion à la base de données
$host = "localhost";       // Serveur MySQL (XAMPP/WAMP -> localhost)
$dbname = "multiservice_db"; // Nom de la base de données
$user = "root";            // Nom d'utilisateur MySQL
$pass = "";                // Mot de passe MySQL (vide sur XAMPP par défaut)

// Connexion PDO à la base de données
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // echo "Connexion réussie !"; // Décommenter pour tester la connexion
} catch (PDOException $e) {
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}
?>

