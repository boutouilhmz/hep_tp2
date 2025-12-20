<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Merci pour votre inscription</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-success text-white text-center">
                        <img src="vpi.webp" alt="VPI Logo" style="height: 60px; margin-bottom: 10px;">
                        <h3><i class="fas fa-check-circle"></i> Inscription réussie</h3>
                    </div>
                    <div class="card-body text-center">
                        <?php
                        $nom = htmlspecialchars($_GET['nom'] ?? '');
                        $prenom = htmlspecialchars($_GET['prenom'] ?? '');
                        ?>
                        
                        <div class="mb-4">
                            <i class="fas fa-thumbs-up text-success" style="font-size: 4rem;"></i>
                        </div>
                        
                        <h4 class="text-success mb-3">
                            Merci <?php echo $nom . ' ' . $prenom; ?> pour avoir bien rempli le formulaire !
                        </h4>
                        
                        <p class="text-muted mb-4">
                            Votre inscription a été enregistrée avec succès. 
                            Nous avons bien reçu vos informations.
                        </p>
                        
                        <div class="d-grid gap-2">
                            <a href="index.php" class="btn btn-primary">
                                <i class="fas fa-home"></i> Retour à l'accueil
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>