<?php
//on insère le fichier qui contient les fonctions
include_once '../modele/mesFonctionsAccesBDD.php';

//appel de la fonction qui permet de se connecter à la base de données
$lePDO = connexion();

$cote=10;
$titre="test";
$auteur="test";
$dateSortie="2024-09-04";
$resumeLivre="testtest";
$unLivre=ajouterLivre($lePDO, $cote, $titre, $auteur, $dateSortie, $resumeLivre);
var_dump($unLivre);