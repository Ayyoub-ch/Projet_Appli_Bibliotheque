<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Démarrer la session si elle n'est pas déjà démarrée
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

if (!isset($_SESSION['connected']) || $_SESSION['connected'] !== true) {
    header('Location: ../index.php?action=login');
    exit;
}

require_once __DIR__ . '/../modele/mesFonctionsAccesBDD.php';
$conn = connect();

// Statistiques générales
$totalLivres = getTotalLivres($conn);
$livresParGenre = getLivresParGenre($conn);
$livresParAnnee = getLivresParAnnee($conn);
$livresParAuteur = getLivresParAuteur($conn);
$livresRecents = getLivresRecents($conn);

disconnect($conn);

require __DIR__ . '/../vue/vueStatistique.php';
echo '<link rel="stylesheet" href="../css/statistique.css">';
?>
