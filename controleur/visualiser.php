<?php

//  Partie d'appel au modèle si besoin

include_once "modele/mesFonctionsAccesBDD.php";

$detail = getVisuLivre($lePdo,$id);