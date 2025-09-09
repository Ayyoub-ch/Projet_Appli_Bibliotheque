<?php
//on insère le fichier qui contient les fonctions
include_once '../modele/mesFonctionsAccesBDD.php';

//appel de la fonction qui permet de se connecter à la base de données
$lePdo = connexion();


// Vérification de la connexion
if (isset($lePdo)) {
    echo "✅ Connexion réussie à la base de données !";
} else {
    echo "❌ Échec de la connexion à la base de données.";
}