<?php
session_start();
header('Content-Type: application/json');

// Vérifier si l'admin est connecté
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Non autorisé']);
    exit();
}

require_once '../config/database.php';

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$perPage = 20;
$offset = ($page - 1) * $perPage;

$whereClause = '';
$params = [];

if (!empty($search)) {
    $whereClause = "WHERE nom LIKE ? OR prenom LIKE ? OR email LIKE ? OR age LIKE ?";
    $params = ["%$search%", "%$search%", "%$search%", "%$search%"];
}

// Compter le total
$countSql = "SELECT COUNT(*) as total FROM submissions $whereClause";
$stmt = $pdo->prepare($countSql);
$stmt->execute($params);
$totalRecords = $stmt->fetch()['total'];
$totalPages = ceil($totalRecords / $perPage);

// Récupérer les données
$sql = "SELECT * FROM submissions $whereClause ORDER BY date_creation DESC LIMIT $perPage OFFSET $offset";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$submissions = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode([
    'success' => true,
    'data' => $submissions,
    'totalRecords' => $totalRecords,
    'totalPages' => $totalPages,
    'currentPage' => $page,
    'search' => $search
]);
?>