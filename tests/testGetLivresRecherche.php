<?php
//on insère le fichier qui contient les fonctions
include_once '../modele/mesFonctionsAccesBDD.php';

//appel de la fonction qui permet de se connecter à la base de données
$lePdo = connexion();

$genre=2;
$titre="de";

var_dump(getLivresRecherche($lePdo, $genre, $titre));