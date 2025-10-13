<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../modele/mesFonctionsAccesBDD.php';

$message = '';
$messageType = '';

function validatePassword($password) {
    $errors = [];
    
    // Au moins 12 caractères (recommandation CNIL)
    if (strlen($password) < 12) {
        $errors[] = "au moins 12 caractères";
    }
    
    // Au moins une minuscule
    if (!preg_match('/[a-z]/', $password)) {
        $errors[] = "au moins une lettre minuscule";
    }
    
    // Au moins une majuscule
    if (!preg_match('/[A-Z]/', $password)) {
        $errors[] = "au moins une lettre majuscule";
    }
    
    // Au moins un chiffre
    if (!preg_match('/[0-9]/', $password)) {
        $errors[] = "au moins un chiffre";
    }
    
    // Au moins un caractère spécial
    if (!preg_match('/[^a-zA-Z0-9]/', $password)) {
        $errors[] = "au moins un caractère spécial (!@#$%^&*()_+-=[]{}|;:,.<>?)";
    }
    
    return $errors;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];
    $acceptTerms = isset($_POST['accept_terms']);

    // Validation
    if (empty($username) || empty($email) || empty($password) || empty($confirmPassword)) {
        $message = '❌ Tous les champs sont obligatoires.';
        $messageType = 'error';
    } elseif (!$acceptTerms) {
        $message = '❌ Vous devez accepter les conditions d\'utilisation.';
        $messageType = 'error';
    } elseif (strlen($username) < 3) {
        $message = '❌ Le nom d\'utilisateur doit contenir au moins 3 caractères.';
        $messageType = 'error';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = '❌ Veuillez saisir une adresse email valide.';
        $messageType = 'error';
    } else {
        $passwordErrors = validatePassword($password);
        if (!empty($passwordErrors)) {
            $message = '❌ Le mot de passe doit contenir : ' . implode(', ', $passwordErrors) . '.';
            $messageType = 'error';
        } elseif ($password !== $confirmPassword) {
            $message = '❌ Les mots de passe ne correspondent pas.';
            $messageType = 'error';
        } else {
            $pdo = connect();
            
            try {
                if (createUserWithEmail($pdo, $username, $email, $password)) {
                    $message = '✅ Compte créé avec succès ! Vous pouvez maintenant vous connecter.';
                    $messageType = 'success';
                } else {
                    $message = '❌ Ce nom d\'utilisateur ou cette adresse email est déjà utilisé(e).';
                    $messageType = 'error';
                }
            } catch (Exception $e) {
                // Debug: afficher l'erreur détaillée (à supprimer en production)
                error_log("Erreur création utilisateur: " . $e->getMessage());
                $message = '❌ Erreur lors de la création du compte: ' . $e->getMessage();
                $messageType = 'error';
            }
            
            disconnect($pdo);
        }
    }
}

require __DIR__ . '/../vue/vueNewUser.php';

echo '<link rel="stylesheet" type="text/css" href="../css/newUser.css">';
?>
