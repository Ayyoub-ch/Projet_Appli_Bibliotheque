<?php
session_start();

if (!isset($_SESSION['connected']) || $_SESSION['connected'] !== true) {
    header('Location: index.php?action=login');
    exit;
}

require_once __DIR__ . '/../modele/mesFonctionsAccesBDD.php';
$pdo = connect();

$username = $_SESSION['username'] ?? '';

if (!empty($username)) {
    $deleted = supprUser($pdo, $username);

    if ($deleted) {
        session_unset();
        session_destroy();
        header('Location: index.php?action=login');
        exit;
    } else {
        session_unset();
        session_destroy();
        header('Location: index.php?action=login');
        exit;
    }
} else {
    header('Location: index.php?action=login');
    exit;
}
?>
