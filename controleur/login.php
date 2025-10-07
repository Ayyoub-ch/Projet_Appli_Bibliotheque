<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();

require_once __DIR__ . '/../modele/mesFonctionsAccesBDD.php';

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Validation
    if (empty($username) || empty($password)) {
        $message = '❌ Tous les champs sont obligatoires.';
        $messageType = 'error';
    } else {
        $pdo = connect();

        if (existe($pdo, $username)) {
            // On récupère le mot de passe et le groupe en même temps
            $stmt = $pdo->prepare('SELECT password, `group` FROM utilisateurs WHERE username = ?');
            $stmt->execute([$username]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            // Vérification du mot de passe
            if ($user) {
                // debug : vérifier la valeur du hash en base
                // var_dump($user['password']); exit;

                // On s'assure que le mot de passe est bien un hash valide
                if (password_verify($password, $user['password'])) {
                    // On stocke les infos en session
                    $_SESSION['username'] = $username;
                    $_SESSION['connected'] = true;
                    $_SESSION['group'] = $user['group'];


                // Redirection directe selon le group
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
            $message = "❌ Nom d'utilisateur inconnu.";
            $messageType = 'error';
        }

        disconnect($pdo);
    }
}

}

require __DIR__ . '/../vue/vuelogin.php';
echo '<link rel="stylesheet" type="text/css" href="css/login.css">';
?>
