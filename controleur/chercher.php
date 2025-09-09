<?php



//  Partie d'appel au modèle si besoin

include_once "modele/mesFonctionsAccesBDD.php";

$lePdo = connexion();
session_start();


// Partie de traitement des données récupérées si besoin pour mise à disposition de la vue

//afficher les genres 
$lesGenres = getGenres($lePdo);

//afficher les livres du genre et titre selectionnés
if (isset($_POST['recherche'])) {
    $genre = $_POST['leGenreChoisi'];
    $titre=$_POST['leTitreChoisi'];
    $auteur=$_POST['lAuteurChoisi'];
    $annee=$_POST['lAnneeChoisie'];
    $cote=$_POST['laCoteChoisie'];
    $isbn=$_POST['lIsbnChoisi'];


    $_SESSION['lesLivres']= getLivresRecherche($lePdo, $genre, $titre, $auteur, $annee, $cote, $isbn);
}

    
//afficher tous les livres

if (isset($_POST['voirLivres'])) {
    $_SESSION['lesLivres'] = getTousLesLivres($lePdo);

}

//générer PDF (uniquement dispo sur voir tous les livres pour l'instant afin d'éviter les conflits avec le travail de Aymane)

require __DIR__ . "/../vendor/autoload.php";


    use Dompdf\Dompdf;
    use Dompdf\Options;

if (isset($_POST['genererPDF'])) {

    ob_start();
    
    
        $ISBNLivre = $_POST['ISBNLivre'] ?? null;
        $livreSelectionne=selectISBN($lePdo, $ISBNLivre);
    
            if ($livreSelectionne) {
                
                //probleme de bibliotheque(?), avec les images, le pdf n'est pas généré
                 /*   // Encoder le logo en base64
                    $imagePath = '/var/www/html/bibliotheque-1/logo-copy.png';
                    if (!file_exists($imagePath)) {
                        die("Image non trouvée : $imagePath");
                    }
                    $type = pathinfo($imagePath, PATHINFO_EXTENSION);
                    $data = file_get_contents($imagePath);
                    $base64Image = 'data:image/' . $type . ';base64,' . base64_encode($data);
                
                    //encoder la couverture en base64
                    $couverturePath = '/var/www/html/bibliotheque-1/' . $livreSelectionne['couverture'];

                    if (!file_exists($couverturePath)) {
                        die("Image non trouvée : $couverturePath");
                    }
                    $typeCouverture = pathinfo($couverturePath, PATHINFO_EXTENSION);
                    $dataCouverture = file_get_contents($couverturePath);
                    $base64Couverture = 'data:image/' . $typeCouverture . ';base64,' . base64_encode($dataCouverture);
                    */
                    $options = new Options;
                    $options->setChroot(__DIR__); 
                    $options->setIsRemoteEnabled(true);
                
                    $dompdf = new Dompdf($options);
                    $dompdf->setPaper("A4", "portrait");
                
                    //lecture du template avec bon chemin vers le fichier 
                    $templatePath = __DIR__ . "/../inc/templatePDF.html";
                    if (!file_exists($templatePath)) {
                        die("Template HTML introuvable à l'emplacement : " . $templatePath);
                    }
                    $html = file_get_contents($templatePath);
                
                    // Remplacement des variables
                    $html = str_replace("{{ titre }}", $livreSelectionne['titre'], $html);
                  //  $html = str_replace("{{ image }}", $base64Image, $html);
                    $html = str_replace("{{ auteur }}", $livreSelectionne['auteur'], $html);
                   // $html = str_replace("{{ couverture }}", $base64Couverture, $html);
                    $html = str_replace("{{ dateSortie }}", $livreSelectionne['dateSortie'], $html);
                    $html = str_replace("{{ resume }}", $livreSelectionne['resume'], $html);
                    $html = str_replace("{{ cote }}", $livreSelectionne['cote'], $html);
                    $html = str_replace("{{ ISBN }}", $livreSelectionne['ISBN'], $html);
                    $html = str_replace("{{ genre }}", $livreSelectionne['libelle'], $html);
                
                    $dompdf->loadHtml($html);
                    $dompdf->render();
                
                    //nettoyage mémoire tampon 
                    while (ob_get_level()) {
                        ob_end_clean();
                    }
                    //sous le nom de detailLivre.pdf, le navigateur ouvre le pdf (attachement =>1 si on veut qu'il télécharge seulement)
                    $dompdf->stream("detailLivre.pdf", ["Attachment" => 0]); 
                    
                    exit;
                  
                }
                else {
                echo "Livre non trouvé.";
            }
        } 
    

    


// appel du script de vue qui permet de gerer l'affichage des donnees



/* ------------------ tri sur critère ----------- */
if (isset($_POST['trier']) && isset($_POST['tri'])) {
    $tri = $_POST['tri'];

    if (!empty($_SESSION['lesLivres'])) {
        $lesLivres = $_SESSION['lesLivres']; //on initialise $lesLivres avec les resultats de soit la fonction recherche ou voirTousLesLivres de cette session

        usort($lesLivres, function($a, $b) use ($tri) {
            return strcmp($a[$tri], $b[$tri]);
        });

        $_SESSION['lesLivres'] = $lesLivres; // les livres triés sont stocké dans la session de l'utilsateur 
    }
}


// Affichage de la vue
include("vue/vueChercher.php");
