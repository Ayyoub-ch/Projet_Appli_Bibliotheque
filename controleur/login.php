<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../modele/mesFonctionsAccesBDD.php';

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usernameOrEmail = trim($_POST['username']);
    $password = $_POST['password'];

    // Validation
    if (empty($usernameOrEmail) || empty($password)) {
        $message = '❌ Tous les champs sont obligatoires.';
        $messageType = 'error';
    } else {
        $pdo = connect();

        if (filter_var($usernameOrEmail, FILTER_VALIDATE_EMAIL)) {
            $stmt = $pdo->query('SELECT username, password, `group`, email FROM utilisateurs WHERE email IS NOT NULL');
            $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
            $user = null;
            
            foreach ($users as $userData) {
                $decryptedEmail = dechiffrerEmail($userData['email']);
                if ($decryptedEmail === $usernameOrEmail) {
                    $user = $userData;
                    break;
                }
            }
        } else {
            if (existe($pdo, $usernameOrEmail)) {
                $stmt = $pdo->prepare('SELECT username, password, `group` FROM utilisateurs WHERE username = ?');
                $stmt->execute([$usernameOrEmail]);
                $user = $stmt->fetch(PDO::FETCH_ASSOC);
            } else {
                $user = null;
            }
        }

        if ($user) {
            if (password_verify($password, $user['password'])) {
                $_SESSION['username'] = $user['username'];
                $_SESSION['connected'] = true;
                $_SESSION['group'] = $user['group'];

                if ($user['group'] === 'admin') {
                    header('Location: index.php?action=membre');
                    exit;
                } else {
                    header('Location: index.php?action=patient');
                    exit;
                }
            } else {
                $message = '❌ Mot de passe incorrect.';
                $messageType = 'error';
            }
        } else {
            $message = "❌ Identifiant inconnu.";
            $messageType = 'error';
        }

        disconnect($pdo);
    }
}

require __DIR__ . '/../vue/vuelogin.php';
echo '<link rel="stylesheet" type="text/css" href="css/login.css">';
?>
