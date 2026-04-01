<?php
if (session_status() == PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['connected']) || $_SESSION['connected'] !== true || ($_SESSION['group'] ?? '') !== 'admin') {
    header('Location: index.php?action=login');
    exit;
}

require_once __DIR__ . '/../modele/mesFonctionsAccesBDD.php';
$pdo = connect();

$message   = '';
$erreur    = '';
$userId    = null;
$userData  = null;

// Sélection d'un utilisateur via GET
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $userId   = (int)$_GET['id'];
    $userData = getUserById($pdo, $userId);
    if (!$userData) {
        $erreur = "Utilisateur introuvable.";
        $userId = null;
    }
}

// Mise à jour username / password
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_user'])) {
    $userId      = (int)$_POST['user_id'];
    $newUsername = trim($_POST['username'] ?? '');
    $newPassword = $_POST['password'] ?? '';
    $confirmPass = $_POST['confirm_password'] ?? '';
    $origUsername = $_POST['original_username'] ?? '';

    if (empty($newUsername)) {
        $erreur = "Le nom d'utilisateur ne peut pas être vide.";
    } elseif ($newUsername !== $origUsername && existe($pdo, $newUsername)) {
        $erreur = "Ce nom d'utilisateur est déjà utilisé.";
    } elseif (!empty($newPassword) && $newPassword !== $confirmPass) {
        $erreur = "Les mots de passe ne correspondent pas.";
    } elseif (!empty($newPassword) && strlen($newPassword) < 6) {
        $erreur = "Le mot de passe doit contenir au moins 6 caractères.";
    } else {
        if ($newUsername !== $origUsername) {
            updateUsername($pdo, $userId, $newUsername);
        }
        if (!empty($newPassword)) {
            updatePassword($pdo, $userId, $newPassword);
        }
        header('Location: index.php?action=membre&tab=users&ok=user_modifie');
        exit;
    }

    $userData = getUserById($pdo, $userId);
}

$allUsers = getAllUsers($pdo);
disconnect($pdo);

require __DIR__ . '/../vue/vueModifierUser.php';
?>
