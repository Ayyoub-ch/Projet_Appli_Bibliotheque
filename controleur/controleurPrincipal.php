<?php

function controleurPrincipal($action)
{
    $lesActions = array();
    $lesActions['defaut'] = 'accueil.php';
    $lesActions['chercher'] = 'chercher.php';
    $lesActions['livres'] = 'livres.php';
    $lesActions['accès'] = 'acces.php';
    $lesActions['contact'] = 'contact.php';
    $lesActions['login'] = 'login.php';
    $lesActions['newuser'] = 'newuser.php'; // Added registration action
    $lesActions['membre'] = 'espaceMembre.php';
    $lesActions['patient'] = 'espacePatient.php';
    $lesActions['detail-livre'] = 'detailLivre.php';
    $lesActions['modifierLivre'] = 'modifierLivre.php';
    $lesActions['emprunter'] = 'emprunterLivre.php';
    $lesActions['scanner'] = 'scannerLivre.php';
    $lesActions['modifierUser'] = 'ModifierUser.php'; // Added new action for user modification
    $lesActions['politique'] = 'politique.php';
    $lesActions['statistique'] = 'statistique.php';
    $lesActions['export_data'] = 'export_data.php';


    if (array_key_exists($action, $lesActions)) {
        return $lesActions[$action];
    } else {
        return $lesActions['defaut'];
    }
}

?>
