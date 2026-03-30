<?php

function controleurPrincipal($action)
{
    $lesActions = array();
    $lesActions['defaut'] = 'accueil.php';
    $lesActions['chercher'] = 'chercher.php';
    $lesActions['livres'] = 'livres.php';
    $lesActions['accès'] = 'acces.php';
    $lesActions['contact'] = 'acces.php';
    $lesActions['login'] = 'login.php';
    $lesActions['logout'] = 'logout.php';
    $lesActions['newuser'] = 'newuser.php'; 
    $lesActions['membre'] = 'espaceMembre.php';
    $lesActions['patient'] = 'espacePatient.php';
    $lesActions['detail-livre'] = 'detailLivre.php';
    $lesActions['modifierLivre'] = 'modifierLivre.php';
    $lesActions['emprunter'] = 'emprunterLivre.php';
    $lesActions['scanner'] = 'scannerLivre.php';
    $lesActions['modifierUser'] = 'ModifierUser.php';
    $lesActions['supprUser'] = 'supprUser.php';
    $lesActions['politique'] = 'politique.php';
    $lesActions['statistique'] = 'statistique.php';
    $lesActions['export_data'] = 'export_data.php';
    $lesActions['adminUsers'] = 'ModifierUser.php';


    if (array_key_exists($action, $lesActions)) {
        return $lesActions[$action];
    } else {
        return $lesActions['defaut'];
    }
}

?>
