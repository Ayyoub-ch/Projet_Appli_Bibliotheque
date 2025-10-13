<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in and has admin privileges
// This is where the problem likely is
if (!isset($_SESSION['connected']) || $_SESSION['connected'] !== true || $_SESSION['username'] !== 'admin') {
    header('Location: index.php?action=login');
    exit;
}

require_once 'modele/mesFonctionsAccesBDD.php';

$pdo = connect();
$message = "";
$errorMessage = "";
$userId = null;
$userData = null;

// Handle user selection
if (isset($_GET['id'])) {
    $userId = (int)$_GET['id'];
    $userData = getUserById($pdo, $userId);
    
    if (!$userData) {
        $errorMessage = "L'utilisateur demandé n'existe pas.";
        $userId = null;
    }
}

// If form is submitted for updating user info
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_user'])) {
    $userId = (int)$_POST['user_id'];
    $newUsername = trim($_POST['username']);
    $newPassword = trim($_POST['password']);
    $confirmPassword = trim($_POST['confirm_password']);
    
    // Validate input
    if (empty($newUsername)) {
        $errorMessage = "Le nom d'utilisateur ne peut pas être vide.";
    } elseif ($newUsername !== $_POST['original_username'] && existe($pdo, $newUsername)) {
        $errorMessage = "Ce nom d'utilisateur est déjà utilisé.";
    } elseif (!empty($newPassword) && $newPassword !== $confirmPassword) {
        $errorMessage = "Les mots de passe ne correspondent pas.";
    } elseif (!empty($newPassword) && strlen($newPassword) < 6) {
        $errorMessage = "Le mot de passe doit contenir au moins 6 caractères.";
    } else {
        // Update username if changed
        if ($newUsername !== $_POST['original_username']) {
            updateUsername($pdo, $userId, $newUsername);
        }
        
        // Update password if provided
        if (!empty($newPassword)) {
            updatePassword($pdo, $userId, $newPassword);
        }
        
        $message = "Les informations ont été mises à jour avec succès.";
        
        // Refresh user data
        $userData = getUserById($pdo, $userId);
    }
}

// Get all users for the dropdown selector
$allUsers = getAllUsers($pdo);

disconnect($pdo);

// Include view
require_once 'vue/vueModifierUser.php';
?>