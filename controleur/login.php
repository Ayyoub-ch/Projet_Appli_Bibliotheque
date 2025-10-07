<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();

require_once __DIR__ . '/../modele/mesFonctionsAccesBDD.php';

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    // Validation
    if (empty($username) || empty($password)) {
        $message = '❌ Tous les champs sont obligatoires.';
        $messageType = 'error';
    } else {
        $pdo = connect();

        try {
            $user = authenticateUser($pdo, $username, $password);
            
            if ($user) {
                $_SESSION['username'] = $user['username'];
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['connected'] = true;
                $message = '✅ Connexion réussie, bienvenue ' . htmlspecialchars($user['username']) . ' !';
                $messageType = 'success';
            } else {
                $message = '❌ Nom d\'utilisateur ou mot de passe incorrect.';
                $messageType = 'error';
            }
        } catch (Exception $e) {
            $message = '❌ Erreur de connexion. Veuillez réessayer.';
            $messageType = 'error';
        }

        disconnect($pdo);
    }
}

require __DIR__ . '/../vue/vuelogin.php';

echo '<link rel="stylesheet" type="text/css" href="../css/login.css">';
?>
