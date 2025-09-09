<?php

//on insère le fichier qui contient les fonctions
include_once '../modele/mesFonctionsAccesBDD.php';

//appel de la fonction qui permet de se connecter à la base de données
$lePdo = connexion();

$nb = getConnexion($lePdo,"dupont","dupont");
var_dump($nb);
