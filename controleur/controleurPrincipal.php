<?php

function controleurPrincipal($action){
    $lesActions = array();
    $lesActions["defaut"] = "accueil.php";
    $lesActions["chercher"] = "chercher.php";
    $lesActions["rechercher"] = "chercher.php";
    $lesActions["contact"] = "contact.php";
    $lesActions["connecter"] = "connecter.php";
    $lesActions["visualiser"] = "visualiser.php";
    $lesActions["ajoutLivre"] = "ajoutLivre.php";
    $lesActions["menuAdmin"] = "menuAdmin.php";



    
    if (array_key_exists ( $action , $lesActions )){
        return $lesActions[$action];
    }
    else{
        return $lesActions["defaut"];
    }

}

?>