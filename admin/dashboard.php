<?php
session_start();

// Vérifier si l'admin est connecté
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

require_once '../config/database.php';

// Récupérer les statistiques
$stmt = $pdo->query("SELECT COUNT(*) as total FROM submissions");
$totalSubmissions = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT COUNT(*) as today FROM submissions WHERE DATE(date_creation) = CURDATE()");
$todaySubmissions = $stmt->fetch()['today'];

// Récupérer les soumissions récentes
$stmt = $pdo->query("SELECT * FROM submissions ORDER BY date_creation DESC LIMIT 10");
$recentSubmissions = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Administrateur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">
                <img src="../vpi.webp" alt="VPI Logo" style="height: 30px; margin-right: 10px;">
            </a>
            <div class="navbar-nav ms-auto">
                <span class="navbar-text me-3">
                    <i class="fas fa-user"></i> <?php echo htmlspecialchars($_SESSION['admin_username']); ?>
                </span>
                <a class="nav-link" href="liste.php">
                    <i class="fas fa-list"></i> Liste complète
                </a>
                <a class="nav-link" href="change_password.php">
                    <i class="fas fa-key"></i> Mot de passe
                </a>
                <a class="nav-link" href="logout.php">
                    <i class="fas fa-sign-out-alt"></i> Déconnexion
                </a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <!-- Statistiques -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4><?php echo $totalSubmissions; ?></h4>
                                <p class="mb-0">Total des inscriptions</p>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-users fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4><?php echo $todaySubmissions; ?></h4>
                                <p class="mb-0">Inscriptions aujourd'hui</p>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-calendar-day fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Soumissions récentes -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-clock"></i> Inscriptions récentes
                </h5>
                <a href="liste.php" class="btn btn-primary btn-sm">
                    <i class="fas fa-list"></i> Voir tout
                </a>
            </div>
            <div class="card-body">
                <?php if (empty($recentSubmissions)): ?>
                    <div class="text-center text-muted py-4">
                        <i class="fas fa-inbox fa-3x mb-3"></i>
                        <p>Aucune inscription pour le moment.</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Nom</th>
                                    <th>Prénom</th>
                                    <th>Âge</th>
                                    <th>Email</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentSubmissions as $submission): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($submission['nom']); ?></td>
                                        <td><?php echo htmlspecialchars($submission['prenom']); ?></td>
                                        <td><?php echo htmlspecialchars($submission['age']); ?></td>
                                        <td><?php echo htmlspecialchars($submission['email']); ?></td>
                                        <td><?php echo date('d/m/Y H:i', strtotime($submission['date_creation'])); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Actions rapides -->
        <div class="row mt-4">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-tools"></i> Actions rapides
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3 mb-2">
                                <a href="liste.php" class="btn btn-outline-primary w-100">
                                    <i class="fas fa-list"></i> Liste complète
                                </a>
                            </div>
                            <div class="col-md-3 mb-2">
                                <a href="../index.php" class="btn btn-outline-secondary w-100" target="_blank">
                                    <i class="fas fa-external-link-alt"></i> Voir le formulaire
                                </a>
                            </div>
                            <div class="col-md-3 mb-2">
                                <a href="export.php" class="btn btn-outline-success w-100">
                                    <i class="fas fa-download"></i> Exporter CSV
                                </a>
                            </div>
                            <div class="col-md-3 mb-2">
                                <a href="change_password.php" class="btn btn-outline-warning w-100">
                                    <i class="fas fa-key"></i> Changer mot de passe
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>