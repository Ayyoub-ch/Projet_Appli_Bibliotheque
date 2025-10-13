<?php
// Démarrer la session si elle n'est pas déjà démarrée
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>La Plume Digitale - Bibliothèque Numérique</title>
    <link rel="stylesheet" href="css/style.css" />
</head>
<body>
    <header>
        <div class="login-button">
            <?php 
            $isLogoutPage = (isset($_GET['action']) && $_GET['action'] === 'logout');
            if (!$isLogoutPage): ?>
                <?php if (isset($_SESSION['connected']) && $_SESSION['connected'] === true): ?>
                    <span class="user-greeting">Bonjour <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                    <a href="index.php?action=logout" class="btn-logout">Déconnexion</a>
                <?php else: ?>
                    <a href="index.php?action=login" class="btn-login">Connexion</a>
                <?php endif; ?>
            <?php endif; ?>
        </div>
        <div class="navigation">
            <h1>La Plume Digitale</h1>
            <nav>
                <a href="index.php?action=accueil">Accueil</a>
                <a href="index.php?action=livres">Livres</a>
                <a href="index.php?action=chercher">Rechercher</a>
                <a href="index.php?action=contact">Contact</a>
            </nav>
            <div class="search-bar">
                <input type="text" placeholder="Recherche rapide..." onclick="window.location.href='index.php?action=chercher'">
            </div>
        </div>
    </header>
    <main>