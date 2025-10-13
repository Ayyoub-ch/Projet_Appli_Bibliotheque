<?php
    if (isset($_GET["action"])) {
        $action = $_GET["action"];
    } else {
        $action = "index";
    }
    
    if ($action === 'export_data') {
        include "controleur/controleurPrincipal.php";
        $fichier = controleurPrincipal($action);
        include "controleur/$fichier";
    } else {
        include "inc/header.inc";
        include "controleur/controleurPrincipal.php";
        $fichier = controleurPrincipal($action);
        include "controleur/$fichier";
        include "inc/footer.inc";
    }
?>