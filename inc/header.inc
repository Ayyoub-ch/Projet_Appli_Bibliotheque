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
            <a href="index.php?action=login" class="btn-login">Connexion</a>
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