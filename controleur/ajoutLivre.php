<?php
session_start();


//  Partie d'appel au modèle si besoin

include_once "modele/mesFonctionsAccesBDD.php";

$lePdo = connexion();

//recuperation des genres pour la liste déroulante
$lesGenres = getGenres($lePdo);


//Récuperation des informations saisies dans le formulaire et traitement des données

//vérifier que l'user est bien connecté
/*if(isset($_SESSION['pseudo'])){
    $pseudo=$_SESSION['pseudo'];
*/
    if(isset($_POST['ajoutLivre'])){
        
        
        $titre=$_POST['leTitre'];
        $auteur=$_POST['lAuteur'];
        $dateSortie=$_POST['laDate'];
        $resumeLivre=$_POST['leResume'];
        $genre=$_POST['leGenre'];
        $ISBN=$_POST['leISBN'];

        //selon le genre choisi, on mettra la couverture dans un repertoire différent
        
        if($genre==1){
            $repGenre="roman";
        }elseif($genre==2){
            $repGenre="manga";
        }elseif($genre==3){
            $repGenre="docu";
        }elseif($genre==4){
            $repGenre="sf";
        }elseif($genre==5){
            $repGenre="bd";
        }
        $nom_destination = null; // en cas d'erreur d'upload de l'image, le livre sera quand même ajouté

    if(isset($_FILES['laCouverture'])){

        $nom_origine = $_FILES['laCouverture']['name'];
        $nom_origine_complet = $_FILES['laCouverture']['tmp_name'];
        $nom_destination = 'img/' . $repGenre . '/' . $nom_origine;
        

        // Déplacer le fichier vers le bon répertoire
        if (move_uploaded_file($nom_origine_complet,$nom_destination)){       
            
        }
        
    } 
    $ajout = ajouterLivre($lePdo, $titre, $auteur, $dateSortie, $resumeLivre, $genre, $nom_destination, $ISBN);
    $succes = defCote($lePdo);
    }

    
    // Requête préparée pour récupérer la cote et le genre
    $requete = "SELECT cote, genre.libelle 
    FROM livre 
    JOIN genre ON livre.genre = genre.id 
    WHERE titre = :titre AND auteur = :auteur"; //on récupère la cote et le libelle du genre du livre ajouté grace au titre et auteur saisi

$statement = $lePdo->prepare($requete);
$statement->execute([
':titre' => $titre,
':auteur' => $auteur
]);
    
/*}*/




// appel du script de vue qui permet de gerer l'affichage des donnees
include "vue/vueAjoutLivre.php";

?>