<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../modele/mesFonctionsAccesBDD.php';
$pdo = connect();

// Récupération du nom d'utilisateur depuis la session
$username = $_SESSION['username'] ?? '';

if (!empty($username)) {
    // Appel de la fonction pour supprimer l'utilisateur
    $deleted = supprUser($pdo, $username);

    if ($deleted) {
        // Détruire la session avant redirection
        session_unset();
        session_destroy();

        // ✅ Redirection vers la page de connexion avec message
        header("Location: ../vue/login.php?message=Utilisateur%20supprimé%20avec%20succès");
        exit;
    } else {
        echo "❌ Erreur : aucun utilisateur trouvé ou suppression échouée.";
    }
} else {
    echo "❌ Aucun utilisateur connecté.";
}


// Affichage de la vue
require __DIR__ . 'index.php?action=accueil';

echo '<link rel="stylesheet" type="text/css" href="css/login.css">';