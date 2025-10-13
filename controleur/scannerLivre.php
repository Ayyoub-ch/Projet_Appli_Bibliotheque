<?php
$root = dirname(__DIR__,1);
require_once $root . '/modele/mesFonctionsAccesBDD.php';
require_once $root . '/autre/mesFonctionsDivers.php';
$pdo = connect();

if (empty($_GET['id']) || !is_numeric($_GET['id'])) die("ID invalide");
$id = (int)$_GET['id'];

$stmt = $pdo->prepare("SELECT titre FROM livres WHERE id = ?");
$stmt->execute([$id]);
$livre = $stmt->fetch(PDO::FETCH_ASSOC) ?: die("Livre introuvable");

$scans = getScansByLivre($pdo, $id);

include $root . '/vue/vueScannerLivre.php';
?>

<link rel="stylesheet" href="../css/scannerLivre.css">
