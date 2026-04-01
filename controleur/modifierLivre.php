<?php
if (session_status() == PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['connected']) || $_SESSION['connected'] !== true || ($_SESSION['group'] ?? '') !== 'admin') {
    header('Location: index.php?action=login');
    exit;
}

$rootPath = dirname(__DIR__, 1);
require_once $rootPath . '/modele/mesFonctionsAccesBDD.php';
require_once $rootPath . '/autre/mesFonctionsDivers.php';
$pdo = connect();

if (empty($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: index.php?action=membre&tab=livres');
    exit;
}

$id    = (int)$_GET['id'];
$livre = getDetailLivre($pdo, $id);

if (!$livre) {
    header('Location: index.php?action=membre&tab=livres');
    exit;
}

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre       = trim($_POST['titre'] ?? '');
    $auteur      = trim($_POST['auteur'] ?? '');
    $date_sortie = $_POST['date_sortie'] ?? '';
    $resume      = trim($_POST['resume'] ?? '');
    $cotation    = trim($_POST['cotation'] ?? '');

    if (empty($titre) || empty($auteur) || empty($date_sortie)) {
        $erreur = "Titre, auteur et date sont obligatoires.";
    } else {
        $imagePath = null; // null = conserver l'image actuelle

        if (!empty($_FILES['image']['tmp_name']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $newPath = sauvegarderImage($_FILES['image'], $titre, 'couvertures');
            if ($newPath === false) {
                $erreur = "Image invalide (format autorisé : jpg, png, gif, webp — max 5 Mo).";
            } else {
                // Supprimer l'ancienne image du disque
                supprimerImage($livre['image'] ?? null);
                $imagePath = $newPath;
            }
        }

        if (empty($erreur)) {
            updateLivreAvecImage($pdo, $id, $titre, $auteur, $date_sortie, $resume, $cotation, $imagePath);
            header("Location: index.php?action=detail-livre&id=$id&ok=modifie");
            exit;
        }
    }
}

$genres = genresDisponibles($pdo);
disconnect($pdo);

require $rootPath . '/vue/vueModifierLivre.php';
?>
