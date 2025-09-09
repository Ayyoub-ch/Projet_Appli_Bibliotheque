<?php

//on insère le fichier qui contient les fonctions
include_once '../modele/mesFonctionsAccesBDD.php';

//appel de la fonction qui permet de se connecter à la base de données
$lePdo = connexion();

$cote=2;

var_dump(getVisuLivre($lePdo ,$cote));
