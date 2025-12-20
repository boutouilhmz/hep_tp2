<?php
session_start();

// Vérifier si l'admin est connecté
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

require_once '../config/database.php';

// Récupérer l'ID de la soumission
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    header("Location: liste.php");
    exit();
}

// Récupérer les données de la soumission
$stmt = $pdo->prepare("SELECT * FROM submissions WHERE id = ?");
$stmt->execute([$id]);
$submission = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$submission) {
    header("Location: liste.php");
    exit();
}

$error = '';
$success = '';

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $age = (int)($_POST['age'] ?? 0);
    $email = trim($_POST['email'] ?? '');
    
    // Validation
    if (empty($nom) || empty($prenom) || empty($email)) {
        $error = 'Tous les champs sont obligatoires.';
    } elseif ($age < 1 || $age > 120) {
        $error = 'L\'âge doit être entre 1 et 120 ans.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'L\'adresse email n\'est pas valide.';
    } else {
        try {
            $stmt = $pdo->prepare("UPDATE submissions SET nom = ?, prenom = ?, age = ?, email = ? WHERE id = ?");
            $result = $stmt->execute([$nom, $prenom, $age, $email, $id]);
            
            if ($result) {
                $success = 'Les informations ont été mises à jour avec succès.';
                // Recharger les données
                $stmt = $pdo->prepare("SELECT * FROM submissions WHERE id = ?");
                $stmt->execute([$id]);
                $submission = $stmt->fetch(PDO::FETCH_ASSOC);
            } else {
                $error = 'Erreur lors de la mise à jour.';
            }
        } catch (PDOException $e) {
            $error = 'Erreur de base de données.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier l'inscription</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">
                <img src="../vpi.webp" alt="VPI Logo" style="height: 30px; margin-right: 10px;">
            </a>
            <div class="navbar-nav ms-auto">
                <span class="navbar-text me-3">
                    <i class="fas fa-user"></i> <?php echo htmlspecialchars($_SESSION['admin_username']); ?>
                </span>
                <a class="nav-link" href="dashboard.php">
                    <i class="fas fa-home"></i> Accueil
                </a>
                <a class="nav-link" href="liste.php">
                    <i class="fas fa-list"></i> Liste
                </a>
                <a class="nav-link" href="logout.php">
                    <i class="fas fa-sign-out-alt"></i> Déconnexion
                </a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-edit"></i> Modifier l'inscription #<?php echo $submission['id']; ?>
                        </h5>
                        <a href="liste.php" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Retour à la liste
                        </a>
                    </div>
                    <div class="card-body">
                        <?php if ($error): ?>
                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-triangle"></i> <?php echo htmlspecialchars($error); ?>
                            </div>
                        <?php endif; ?>

                        <?php if ($success): ?>
                            <div class="alert alert-success">
                                <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success); ?>
                            </div>
                        <?php endif; ?>

                        <form method="POST">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="nom" class="form-label">Nom *</label>
                                    <input type="text" class="form-control" id="nom" name="nom" 
                                           value="<?php echo htmlspecialchars($submission['nom']); ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="prenom" class="form-label">Prénom *</label>
                                    <input type="text" class="form-control" id="prenom" name="prenom" 
                                           value="<?php echo htmlspecialchars($submission['prenom']); ?>" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="age" class="form-label">Âge *</label>
                                    <input type="number" class="form-control" id="age" name="age" 
                                           min="1" max="120" value="<?php echo $submission['age']; ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label">Email *</label>
                                    <input type="email" class="form-control" id="email" name="email" 
                                           value="<?php echo htmlspecialchars($submission['email']); ?>" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Date de création</label>
                                <input type="text" class="form-control" 
                                       value="<?php echo date('d/m/Y H:i:s', strtotime($submission['date_creation'])); ?>" 
                                       readonly>
                                <small class="form-text text-muted">La date de création ne peut pas être modifiée.</small>
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="liste.php" class="btn btn-secondary">
                                    <i class="fas fa-times"></i> Annuler
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Enregistrer les modifications
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>