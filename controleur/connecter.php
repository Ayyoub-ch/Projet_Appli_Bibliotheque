<?php
session_start();
include "modele/mesFonctionsAccesBDD.php";

$lePdo = connexion();

// verifie si les champs sont rentrés
if(isset($_POST['Entrer'])) { // Vérifie si le btn est bien cliqué
    if(empty($_POST['pseudo']) && empty($_POST['pass']) ) {
       echo '<strong>Le ou les champs sont vides .
            Merci de remplir tous les champs</strong>';
    }
    else{
        $pseudo = $_POST['pseudo'];
        $mdp = htmlspecialchars($_POST['mdp']);
        $laConexion = getConnexion($lePdo, $pseudo , $mdp);
        $compteur = rowCount();
        if ($compteur > 0){
            $_SESSION['pseudo'] = $session;
            echo 'Vous êtes connecté !';
        }
}
}
// Appel de la vue
include "vue/vueConnecter.php";

