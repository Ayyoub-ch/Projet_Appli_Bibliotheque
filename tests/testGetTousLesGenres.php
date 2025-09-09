<?php
//on insère le fichier qui contient les fonctions
include_once '../modele/mesFonctionsAccesBDD.php';

//appel de la fonction qui permet de se connecter à la base de données
$lePdo = connexion();



$lesGenres = getGenres($lePdo);
        foreach ($lesGenres as $unGenre) {
            echo '<option value="' . htmlspecialchars($unGenre['id']) . '">' . htmlspecialchars($unGenre['libelle']) . '</option>';
        }