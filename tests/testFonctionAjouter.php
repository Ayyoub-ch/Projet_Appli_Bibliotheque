<?php
//on insère le fichier qui contient les fonctions
include_once '../modele/mesFonctionsAccesBDD.php';

//appel de la fonction qui permet de se connecter à la base de données
$lePDO = connexion();


$titre="test avec cote";
$auteur="test";
$dateSortie="2022-08-08";
$resumeLivre="test test";
$genre=1;
$couverture="test";

$leLivre=ajouterLivre($lePDO, $titre, $auteur, $dateSortie, $resumeLivre, $genre, $couverture);
var_dump($leLivre);

$succes=defCote($lePDO);
var_dump($succes);


