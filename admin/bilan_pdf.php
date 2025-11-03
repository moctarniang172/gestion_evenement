<?php
session_start();
include_once "../includes/conf.php";

// Vérifie que l'utilisateur est bien un admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../public/connexion.php");
    exit();
}

// Inclure TCPDF
require_once('../TCPDF/tcpdf.php');

// Date du jour
$aujourdhui = date('Y-m-d');

// Récupère tous les agents
$stmt_agents = $pdo->query("SELECT * FROM users WHERE role='agent'");
$agents = $stmt_agents->fetchAll(PDO::FETCH_ASSOC);

// Création du PDF
$pdf = new TCPDF();
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Admin');
$pdf->SetTitle("Bilan complet du $aujourdhui");
$pdf->AddPage();

// Contenu HTML initial
$html = "<h2>Bilan journalier complet - Admin</h2>";
$html .= "<p>Date : $aujourdhui</p>";

$recap_totaux = []; // Pour le tableau final récapitulatif

// Boucle sur tous les agents
foreach($agents as $agent) {
    $html .= "<h3>Agent : {$agent['nom']} (ID: {$agent['id']})</h3>";

    // Transactions de l'agent
    $stmt_trans = $pdo->prepare("SELECT * FROM transactions WHERE utilisateur_id = :uid AND DATE(date_operation) = :today ORDER BY date_operation DESC");
    $stmt_trans->execute([
        'uid' => $agent['id'],
        'today' => $aujourdhui
    ]);
    $transactions = $stmt_trans->fetchAll(PDO::FETCH_ASSOC);

    $total_depot = 0;
    $total_retrait = 0;

    if(count($transactions) > 0){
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
            $stmtP = $pdo->prepare("SELECT nom FROM plateformes WHERE id = :pid");
            $stmtP->execute(['pid' => $t['plateforme_id']]);
            $plateforme = $stmtP->fetchColumn();

            if($t['type'] == 'depot') $total_depot += $t['montant'];
            if($t['type'] == 'retrait') $total_retrait += $t['montant'];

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

    } else {
        $html .= "<p>Aucune transaction pour cet agent aujourd'hui.</p>";
    }

    $solde = $total_depot - $total_retrait;

    // Stocke les totaux pour le tableau récapitulatif
    $recap_totaux[] = [
        'nom' => $agent['nom'],
        'total_depot' => $total_depot,
        'total_retrait' => $total_retrait,
        'solde' => $solde
    ];

    // Totaux individuels
    $html .= "<p><strong>Total dépôts :</strong> " . number_format($total_depot,2,',',' ') . " F</p>";
    $html .= "<p><strong>Total retraits :</strong> " . number_format($total_retrait,2,',',' ') . " F</p>";
    $html .= "<p><strong>Solde :</strong> " . number_format($solde,2,',',' ') . " F</p><hr>";
}

// Tableau récapitulatif final
$html .= "<h2>Tableau récapitulatif des agents</h2>";
$html .= "<table border='1' cellpadding='5'>
<thead>
<tr>
<th>Agent</th>
<th>Total dépôts</th>
<th>Total retraits</th>
<th>Solde</th>
<th>Status</th>
</tr>
</thead>
<tbody>";

foreach($recap_totaux as $r){
    $status = $r['solde'] < 0 ? 'Manquant' : 'OK';
    $html .= "<tr>
    <td>{$r['nom']}</td>
    <td>" . number_format($r['total_depot'],2,',',' ') . " F</td>
    <td>" . number_format($r['total_retrait'],2,',',' ') . " F</td>
    <td>" . number_format($r['solde'],2,',',' ') . " F</td>
    <td>$status</td>
    </tr>";
}

$html .= "</tbody></table>";

// Écrire le HTML dans le PDF
$pdf->writeHTML($html, true, false, true, false, '');

// Télécharger automatiquement le PDF
$pdf->Output("Bilan_Admin_$aujourdhui.pdf", "D");
