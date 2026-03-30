<?php
if (session_status() == PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['connected']) || $_SESSION['connected'] !== true || ($_SESSION['group'] ?? '') !== 'admin') {
    header('Location: index.php?action=login');
    exit;
}

$rootPath = dirname(__DIR__, 1);
require_once $rootPath . '/modele/mesFonctionsAccesBDD.php';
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

$erreur  = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre       = trim($_POST['titre'] ?? '');
    $auteur      = trim($_POST['auteur'] ?? '');
    $date_sortie = $_POST['date_sortie'] ?? '';
    $resume      = trim($_POST['resume'] ?? '');
    $cotation    = trim($_POST['cotation'] ?? '');

    if (empty($titre) || empty($auteur) || empty($date_sortie)) {
        $erreur = "Titre, auteur et date sont obligatoires.";
    } else {
        $imageData = null;
        if (!empty($_FILES['image']['tmp_name'])) {
            $ext     = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            if (!in_array($ext, $allowed)) {
                $erreur = "Format d'image non autorisé.";
            } elseif ($_FILES['image']['size'] > 5 * 1024 * 1024) {
                $erreur = "Image trop lourde (max 5 Mo).";
            } else {
                $imageData = file_get_contents($_FILES['image']['tmp_name']);
            }
        }

        if (empty($erreur)) {
            updateLivreAvecImage($pdo, $id, $titre, $auteur, $date_sortie, $resume, $cotation, $imageData);
            header("Location: index.php?action=detail-livre&id=$id&ok=modifie");
            exit;
        }
    }
}

$genres = genresDisponibles($pdo);
disconnect($pdo);

require $rootPath . '/vue/vueModifierLivre.php';
?>
