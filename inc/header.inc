<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
$isAdmin = isset($_SESSION['group']) && $_SESSION['group'] === 'admin';
$isConnected = isset($_SESSION['connected']) && $_SESSION['connected'] === true;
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
            <?php if ($isConnected): ?>
                <span class="user-greeting">Bonjour <?= htmlspecialchars($_SESSION['username']) ?></span>
                <a href="index.php?action=logout" class="btn-logout">Déconnexion</a>
            <?php else: ?>
                <a href="index.php?action=login" class="btn-login">Connexion</a>
            <?php endif; ?>
        </div>
        <div class="navigation">
            <h1>La Plume Digitale</h1>
            <nav>
                <a href="index.php?action=accueil">Accueil</a>
                <a href="index.php?action=livres">Livres</a>
                <a href="index.php?action=chercher">Rechercher</a>
                <a href="index.php?action=contact">Contact</a>
                <?php if ($isConnected && $isAdmin): ?>
                    <a href="index.php?action=membre&tab=livres" class="nav-admin">Administration</a>
                <?php elseif ($isConnected): ?>
                    <a href="index.php?action=patient">Mon espace</a>
                <?php endif; ?>
            </nav>
            <div class="search-bar">
                <form method="get" action="index.php">
                    <input type="hidden" name="action" value="chercher">
                    <input type="text" name="titre" placeholder="Recherche rapide...">
                </form>
            </div>
        </div>
    </header>
    <main>
