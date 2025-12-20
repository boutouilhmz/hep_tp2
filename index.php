<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire d'inscription</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white text-center">
                        <img src="vpi.webp" alt="VPI Logo" style="height: 60px; margin-bottom: 10px;">
                        <h3><i class="fas fa-user-plus"></i> Formulaire d'inscription</h3>
                    </div>
                    <div class="card-body">
                        <?php
                        session_start();
                        // Afficher les erreurs s'il y en a
                        if (isset($_SESSION['errors']) && !empty($_SESSION['errors'])) {
                            echo '<div class="alert alert-danger">';
                            echo '<h5><i class="fas fa-exclamation-triangle"></i> Erreurs détectées :</h5>';
                            echo '<ul class="mb-0">';
                            foreach ($_SESSION['errors'] as $error) {
                                echo '<li>' . htmlspecialchars($error) . '</li>';
                            }
                            echo '</ul>';
                            echo '</div>';
                            unset($_SESSION['errors']);
                        }
                        
                        // Récupérer les données du formulaire précédent
                        $formData = $_SESSION['form_data'] ?? [];
                        unset($_SESSION['form_data']);
                        ?>
                        
                        <form action="traitement.php" method="POST" id="inscriptionForm">
                            <div class="mb-3">
                                <label for="nom" class="form-label">
                                    <i class="fas fa-user"></i> Nom *
                                </label>
                                <input type="text" class="form-control" id="nom" name="nom" value="<?php echo htmlspecialchars($formData['nom'] ?? ''); ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="prenom" class="form-label">
                                    <i class="fas fa-user"></i> Prénom *
                                </label>
                                <input type="text" class="form-control" id="prenom" name="prenom" value="<?php echo htmlspecialchars($formData['prenom'] ?? ''); ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="age" class="form-label">
                                    <i class="fas fa-calendar"></i> Âge *
                                </label>
                                <input type="number" class="form-control" id="age" name="age" min="1" max="120" value="<?php echo htmlspecialchars($formData['age'] ?? ''); ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="email" class="form-label">
                                    <i class="fas fa-envelope"></i> Email *
                                </label>
                                <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($formData['email'] ?? ''); ?>" required>
                            </div>
                            
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-paper-plane"></i> Envoyer
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                
                <div class="text-center mt-3">
                    <a href="admin/login.php" class="btn btn-outline-secondary">
                        <i class="fas fa-lock"></i> Accès Administrateur
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Validation côté client
        document.getElementById('inscriptionForm').addEventListener('submit', function(e) {
            const nom = document.getElementById('nom').value.trim();
            const prenom = document.getElementById('prenom').value.trim();
            const age = document.getElementById('age').value;
            const email = document.getElementById('email').value.trim();
            
            if (!nom || !prenom || !age || !email) {
                e.preventDefault();
                alert('Veuillez remplir tous les champs obligatoires.');
                return false;
            }
            
            if (age < 1 || age > 120) {
                e.preventDefault();
                alert('Veuillez entrer un âge valide (1-120).');
                return false;
            }
        });
    </script>
</body>
</html>