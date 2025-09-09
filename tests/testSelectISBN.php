<?php
//on insère le fichier qui contient les fonctions
include_once '../modele/mesFonctionsAccesBDD.php';

//appel de la fonction qui permet de se connecter à la base de données
$lePdo = connexion();

$ISBN=9780137218464;

$leLivre=selectISBN($lePdo, $ISBN);

var_dump($leLivre);