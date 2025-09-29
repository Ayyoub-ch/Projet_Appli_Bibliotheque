<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../modele/mesFonctionsAccesBDD.php';

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];

    // Validation
    if (empty($username) || empty($password) || empty($confirmPassword)) {
        $message = '❌ Tous les champs sont obligatoires.';
        $messageType = 'error';
    } elseif (strlen($username) < 3) {
        $message = '❌ Le nom d\'utilisateur doit contenir au moins 3 caractères.';
        $messageType = 'error';
    } elseif (strlen($password) < 6) {
        $message = '❌ Le mot de passe doit contenir au moins 6 caractères.';
        $messageType = 'error';
    } elseif ($password !== $confirmPassword) {
        $message = '❌ Les mots de passe ne correspondent pas.';
        $messageType = 'error';
    } else {
        $pdo = connect();
        
        if (createUser($pdo, $username, $password)) {
            $message = '✅ Compte créé avec succès ! Vous pouvez maintenant vous connecter.';
            $messageType = 'success';
        } else {
            $message = '❌ Ce nom d\'utilisateur est déjà pris.';
            $messageType = 'error';
        }
        
        disconnect($pdo);
    }
}

require __DIR__ . '/../vue/vueNewUser.php';

echo '<link rel="stylesheet" type="text/css" href="../css/newUser.css">';
?>
