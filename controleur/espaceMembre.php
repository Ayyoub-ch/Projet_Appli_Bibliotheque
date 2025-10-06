<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();

header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

if (!isset($_SESSION['connected']) || $_SESSION['connected'] !== true) {
    header('Location: ../index.php?action=login');
    exit;
}

require_once __DIR__ . '/../modele/mesFonctionsAccesBDD.php';
$conn = connect();

if (isset($_POST['ajouter'])) {
    $titre = htmlspecialchars($_POST['titre']);
    $auteur = htmlspecialchars($_POST['auteur']);
    $date_sortie = $_POST['date_sortie'];
    $resume = htmlspecialchars($_POST['resume']);

    $stmt = $conn->prepare('INSERT INTO livres (titre, auteur, date_sortie, resume) VALUES (?, ?, ?, ?)');
    $stmt->execute([$titre, $auteur, $date_sortie, $resume]);

    header('Location: ../index.php?action=membre');
    exit;
}

if (isset($_POST['supprimer'])) {
    $id = intval($_POST['supprimer']);

    $stmt = $conn->prepare('DELETE FROM livres WHERE id = ?');
    $stmt->execute([$id]);

    header('Location: ../index.php?action=membre');
    exit;
}

// Récupérer tous les livres
$stmt = $conn->query('SELECT * FROM livres ORDER BY id DESC');
$livres = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (isset($_GET['search_emprunt']) && !empty($_GET['search_emprunt'])) {
    $idLivre = intval($_GET['search_emprunt']);
    // Appel de la fonction du modèle pour récupérer les emprunts en cours
    // Assurez-vous que cette fonction est définie dans mesFonctionsAccesBDD.php
    $emprunts_en_cours = getEmpruntsEnCoursByLivreId($conn, $idLivre);
}
// Récupérer tous les livres pour l'affichage de la gestion des stocks (partie supérieure de la vue)
$stmt = $conn->query('SELECT * FROM livres ORDER BY id DESC');
$livres = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (isset($_POST['id_emprunt']) && !empty($_POST['id_emprunt'])) {
    $idEmprunt = intval($_POST['id_emprunt']);
    // Appel de la fonction du modèle pour marquer l'emprunt comme rendu
    // Assurez-vous que cette fonction est définie dans mesFonctionsAccesBDD.php
    if (marquerEmpruntCommeRendu($conn, $idEmprunt)) {
        header('Location: ../index.php?action=adminRetourLivre&success=1');
    } else {
        header('Location: ../index.php?action=adminRetourLivre&error=1');
    }
} else {
    header('Location: ../index.php?action=adminRetourLivre&error=1'); // ID emprunt manquant
}

disconnect($conn);

require __DIR__ . '/../vue/vueEspaceMembre.php';
echo '<link rel="stylesheet" href="../css/admin.css">';
?>
