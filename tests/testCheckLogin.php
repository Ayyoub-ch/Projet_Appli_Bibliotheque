<?php<

include ('../modele/mesFonctionsAccesBDD.php');
include ('../vue/vueConnexion.php');

//Verification si pseudo existe dans la base de données
var_dump(verifierUtilisateur("dupont","dupont"));
// verification avec mauvais identifiants
var_dump(verifierUtilisateur("dupt","dupont"));
var_dump(verifierUtilisateur("dupont","dupond"));




