<?php
session_start();

// Debug: Afficher les erreurs PHP
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Debug: Log des données reçues
    error_log("POST data received: " . print_r($_POST, true));
    // Récupération et validation des données
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $age = intval($_POST['age'] ?? 0);
    $email = trim($_POST['email'] ?? '');
    
    // Validation
    $errors = [];
    
    if (empty($nom)) {
        $errors[] = "Le nom est requis.";
    }
    
    if (empty($prenom)) {
        $errors[] = "Le prénom est requis.";
    }
    
    if ($age < 1 || $age > 120) {
        $errors[] = "L'âge doit être entre 1 et 120 ans.";
    }
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Un email valide est requis.";
    }
    
    // Vérifier si l'email existe déjà
    $stmt = $pdo->prepare("SELECT id FROM submissions WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        $errors[] = "Cet email est déjà enregistré.";
    }
    
    if (empty($errors)) {
        try {
            // Debug: Log avant insertion
            error_log("Tentative d'insertion en base de données");
            
            // Insérer les données
            $stmt = $pdo->prepare("INSERT INTO submissions (nom, prenom, age, email) VALUES (?, ?, ?, ?)");
            $result = $stmt->execute([$nom, $prenom, $age, $email]);
            
            if (!$result) {
                throw new PDOException("Échec de l'insertion en base de données");
            }
            
            // Debug: Log après insertion
            error_log("Insertion réussie en base de données");
            
            // Debug: Log avant redirection
            error_log("Redirection vers merci.php");
            
            // Rediriger vers la page de remerciement
            header("Location: merci.php?nom=" . urlencode($nom) . "&prenom=" . urlencode($prenom));
            exit();
            
        } catch (PDOException $e) {
            error_log("Erreur PDO: " . $e->getMessage());
            $errors[] = "Erreur lors de l'enregistrement : " . $e->getMessage();
        } catch (Exception $e) {
            error_log("Erreur générale: " . $e->getMessage());
            $errors[] = "Erreur système : " . $e->getMessage();
        }
    }
    
    // S'il y a des erreurs, les stocker en session et rediriger
    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        $_SESSION['form_data'] = $_POST;
        header("Location: index.php");
        exit();
    }
} else {
    header("Location: index.php");
    exit();
}
?>