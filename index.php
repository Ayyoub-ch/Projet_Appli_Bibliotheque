<?php
   session_start(); // Démarre la session 
    include "inc/header.inc";
    include "controleur/controleurPrincipal.php";
    
    if (isset($_GET["action"])) {
        $action = isset($_GET['action']) ? $_GET['action'] : "accueil";
    } else {
        $action = "index";
    }

    $fichier = controleurPrincipal($action);

    include "controleur/$fichier";
    include "inc/footer.inc";

?>