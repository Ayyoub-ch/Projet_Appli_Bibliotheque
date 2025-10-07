<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();

// Inclusion de la fonction de connexion à la BDD
require_once __DIR__ . '/../modele/mesFonctionsAccesBDD.php';



// --- Exécution ---
$pdo = connect();          // Étape 1 : connexion à la BDD

$setuser=supprMDP($pdo, $username);

