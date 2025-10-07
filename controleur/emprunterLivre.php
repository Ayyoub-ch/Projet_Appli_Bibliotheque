<?php
$rootPath = dirname(__DIR__, 1);
ini_set('display_errors', 1);
error_reporting(E_ALL);
require_once $rootPath . '/modele/mesFonctionsAccesBDD.php';

$pdo = connect();

if (!function_exists('connect')) {
    die('ERREUR: Fonctions de base de données non chargées');
}

if (isset($_POST['emprunter']) && is_numeric($_POST['emprunter'])) {
    $id = (int) $_POST['emprunter'];
} elseif (isset($_GET['id']) && is_numeric($_GET['id'])) {
    // Permet aussi d'afficher la page via un lien GET
    $id = (int) $_GET['id'];
} else {
    die("ID du livre non valide.");
}


// Récupération du livre
$stmt = $pdo->prepare("SELECT id, titre, auteur FROM livres WHERE id = ?");
$stmt->execute([$id]);
$livre = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$livre) {
    die("Livre introuvable.");
}

// Insertion de l'emprunt (ici) 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupérer les données envoyées depuis le formulaire
    $date_emprunt = $_POST['date_emprunt'] ?? null;
    $nb_jours = $_POST['nb_jours'] ?? null;

    // Vérifications de base
    if (!$date_emprunt || !$nb_jours || !is_numeric($nb_jours)) {
        die("Formulaire invalide : veuillez saisir une date et un nombre de jours.");
    }

    // Préparer et exécuter l'insertion
    $emprunt = $pdo->prepare("
        INSERT INTO emprunt (date_emprunt, nb_jours, retour, id_livre)
        VALUES (?, ?, 1, ?)
    ");
    $emprunt->execute([$date_emprunt, $nb_jours, $id]);

    // Récupérer l'id du nouvel emprunt
    $id_emprunt = $pdo->lastInsertId();

    // Redirection vers la même page (ou une page de succès)
    header("Location: index.php?action=patient" . $id);
    exit;
}


require __DIR__ . '/../vue/vueEmprunterLivre.php';
?>
