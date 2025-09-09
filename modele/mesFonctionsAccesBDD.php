<?php 
function connexion(){
    $bdd = 'mysql:host=localhost;dbname=bibliotheque';
// ObjConnexion est la variable de connexion
    try {
       
        $ObjConnexion=new PDO($bdd,'userBiblio','userBiblio',array(
               PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    }
     catch (PDOException $e)
     {
         echo $e->getMessage();
     }
    return $ObjConnexion;
}




function getTousLesLivres($lePDO){
    //requete select pour recup tt les livres 
    $maReq = "select *, SUBSTRING(resume, 1, 50) AS resume_court, genre.libelle from livre join genre on livre.genre=genre.id";
    $monObjPdoStatement=$lePDO->prepare($maReq);
    $okExecution = $monObjPdoStatement ->execute();
    $lesLivres= $monObjPdoStatement->fetchAll(PDO::FETCH_ASSOC);
    return $lesLivres;    
}

function getLivresRecherche($lePdo, $genre, $titre, $auteur, $annee, $cote, $isbn) {
    $requete = "SELECT * FROM livre JOIN genre ON livre.genre = genre.id WHERE 1=1";
    $parametres = [];

    if (!empty($genre)) {
        $requete .= " AND genre = :genre";
        $parametres[':genre'] = $genre;
    }

    if (!empty($titre)) {
        $requete .= " AND titre LIKE :titre";
        $parametres[':titre'] = "%" . $titre . "%";
    }

    if (!empty($auteur)) {
        $requete .= " AND auteur LIKE :auteur";
        $parametres[':auteur'] = "%" . $auteur . "%";
    }
    if (!empty($annee)) {
        $requete .= " AND YEAR(dateSortie) LIKE :annee";
        $parametres[':annee'] = "%" . $annee . "%";
    }
    if (!empty($cote)) {
        $requete .= " AND cote LIKE :cote";
        $parametres[':cote'] = "%" . $cote . "%";
    }
    if (!empty($isbn)) {
        $requete .= " AND isbn LIKE :isbn";
        $parametres[':isbn'] = "%" . $isbn . "%";
    }

    $monObjPdoStatement = $lePdo->prepare($requete);
    $monObjPdoStatement->execute($parametres);
    return $monObjPdoStatement->fetchAll(PDO::FETCH_ASSOC);
}


function getGenres($lePdo){
    $requete = "SELECT libelle, id from genre";
    $monObjPdoStatement = $lePdo->prepare($requete);
    $monObjPdoStatement->execute();
    $lesGenres=$monObjPdoStatement->fetchAll(PDO::FETCH_ASSOC);
    return $lesGenres;
}

// VERIFIE SI COMPTE UTILISATEUR ET MDP SONT OK

function siExiste($ObjConnexion,$pseudo,$mdp){
    $sql = 'SELECT pseudo, mdp FROM admin
            WHERE pseudo = :pseudo AND mdp =:mdp';
    $req = $ObjConnexion->prepare($sql);
    $req->execute(array(
            ':pseudo' => $pseudo,
            ':mdp' => $mdp
    ));
    $mdp = password_hash($mdp, PASSWORD_DEFAULT); // hachage du mot de passe
    $login=$ObjConnexion->fetchAll(PDO::FETCH_ASSOC);
    return $login;
} 

function ajouterLivre($lePDO, $titre, $auteur, $dateSortie, $resumeLivre, $genre, $couverture, $ISBN){
    
    $requete="INSERT INTO livre (cote, titre, auteur, dateSortie, resume, genre, couverture, ISBN) VALUES (01, :titre, :auteur, :dateSortie, :resumeLivre, :genre, :couverture, :ISBN)";
    
    $monObjPdoStatement = $lePDO->prepare($requete);
    $success = $monObjPdoStatement->execute([
        
        ':titre' => $titre,
        ':auteur' => $auteur,
        ':dateSortie' => $dateSortie,
        ':resumeLivre' => $resumeLivre,
        ':genre' => $genre,
        ':couverture' => $couverture,
        ':ISBN' => $ISBN

    ]);


    return $success;
  
}


function defCote($lePDO) {
    $requete = "UPDATE livre
    JOIN genre ON livre.genre = genre.id
    SET cote = UPPER(CONCAT(
        LEFT(genre.libelle, 1),            
    LEFT(REPLACE(livre.auteur, ' ', ''), 3) 
    ))
    WHERE livre.id=(select max(livre.id) from livre)";
    

    $monObjPdoStatement = $lePDO->prepare($requete);
    $success = $monObjPdoStatement->execute();

    return $success;
}

function getVisuLivre($lePdo,$id){
    $sql = 'SELECT * FROM livre WHERE cote= :cote';
    $monObjPdoStatement = $lePdo->prepare($sql);
    $monObjPdoStatement->bindValue(':cote',$id, PDO::PARAM_STR);
    $monObjPdoStatement->execute();
    $resultat = $monObjPdoStatement->fetchAll();
    return $resultat;
}



// fonction génerer le pdf selon l'isbn 
function selectISBN($lePdo, $ISBN){
    $req="SELECT * FROM livre WHERE ISBN=:ISBN";
    $monObjPdoStatement=$lePdo->prepare($req);
    $monObjPdoStatement->bindValue(':ISBN', $ISBN, PDO::PARAM_STR);
    $monObjPdoStatement->execute();
    $leLivre = $monObjPdoStatement->fetch(PDO::FETCH_ASSOC);
    
    return $leLivre;

}

