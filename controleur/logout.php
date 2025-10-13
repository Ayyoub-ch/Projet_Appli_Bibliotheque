<?php
// Démarrer la session si elle n'est pas déjà démarrée
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Détruire la session
session_unset();
session_destroy();

echo '<link rel="stylesheet" type="text/css" href="css/logout.css">';
echo '<meta http-equiv="refresh" content="5;url=index.php?action=login">';

// Inclure la vue de déconnexion
require_once __DIR__ . '/../vue/vueLogout.php';

?>
