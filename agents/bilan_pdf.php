<?php
session_start();
include_once "../includes/conf.php";

// Vérifie que l'utilisateur est bien un agent
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'agent') {
    header("Location: ../public/connexion.php");
    exit();
}

// Inclure TCPDF
require_once('../TCPDF/tcpdf.php');

// Date du jour
$aujourdhui = date('Y-m-d');

// Récupère toutes les transactions de l'agent pour aujourd'hui
$stmt = $pdo->prepare("SELECT * FROM transactions WHERE utilisateur_id = :uid AND DATE(date_operation) = :today ORDER BY date_operation DESC");
$stmt->execute([
    'uid' => $_SESSION['user_id'],
    'today' => $aujourdhui
]);
$transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calcul des totaux
$total_depot = 0;
$total_retrait = 0;
foreach($transactions as $t) {
    if($t['type'] == 'depot') $total_depot += $t['montant'];
    if($t['type'] == 'retrait') $total_retrait += $t['montant'];
}
$solde = $total_depot - $total_retrait;

// Création du PDF
$pdf = new TCPDF();
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor($_SESSION['nom']);
$pdf->SetTitle("Bilan du $aujourdhui");

// Ajouter une page
$pdf->AddPage();

// Contenu HTML
$html = "<h2>Bilan journalier - {$_SESSION['nom']}</h2>";
$html .= "<p>Date : $aujourdhui</p>";
$html .= "<table border='1' cellpadding='5'>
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
<tbody>";

foreach($transactions as $t){
    // Nom de la plateforme
    $stmtP = $pdo->prepare("SELECT nom FROM plateformes WHERE id = :pid");
    $stmtP->execute(['pid' => $t['plateforme_id']]);
    $plateforme = $stmtP->fetchColumn();

    $html .= "<tr>
    <td>{$t['id']}</td>
    <td>{$plateforme}</td>
    <td>" . ucfirst($t['type']) . "</td>
    <td>" . number_format($t['montant'],2,',',' ') . " F</td>
    <td>{$t['numero_client']}</td>
    <td>" . date('H:i:s', strtotime($t['date_operation'])) . "</td>
    </tr>";
}

$html .= "</tbody></table>";

// Totaux
$html .= "<h4>Total dépôts : " . number_format($total_depot,2,',',' ') . " F</h4>";
$html .= "<h4>Total retraits : " . number_format($total_retrait,2,',',' ') . " F</h4>";
$html .= "<h4>Solde du jour : " . number_format($solde,2,',',' ') . " F</h4>";

// Écrire le HTML dans le PDF
$pdf->writeHTML($html, true, false, true, false, '');

// Sortie du PDF
$pdf->Output("Bilan_{$_SESSION['nom']}_$aujourdhui.pdf", "I"); // I = afficher dans le navigateur
