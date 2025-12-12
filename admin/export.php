<?php
session_start();

// Vérifier si l'admin est connecté
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

require_once '../config/database.php';

// Recherche (si applicable)
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$whereClause = '';
$params = [];

if (!empty($search)) {
    $whereClause = "WHERE nom LIKE ? OR prenom LIKE ? OR email LIKE ?";
    $params = ["%$search%", "%$search%", "%$search%"];
}

// Récupérer toutes les données
$sql = "SELECT * FROM submissions $whereClause ORDER BY date_creation DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$submissions = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Générer le fichier CSV
$filename = 'inscriptions_' . date('Y-m-d_H-i-s') . '.csv';

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');

// Créer le fichier CSV
$output = fopen('php://output', 'w');

// BOM pour UTF-8
fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

// En-têtes
fputcsv($output, [
    'ID',
    'Nom',
    'Prénom',
    'Âge',
    'Email',
    'Date d\'inscription'
], ';');

// Données
foreach ($submissions as $submission) {
    fputcsv($output, [
        $submission['id'],
        $submission['nom'],
        $submission['prenom'],
        $submission['age'],
        $submission['email'],
        date('d/m/Y H:i:s', strtotime($submission['date_creation']))
    ], ';');
}

fclose($output);
exit();
?>