<?php
function downloadJson(array $data)
{
    $filename = "donnees_utilisateurs". ".json";
    $jsonData = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

    // Envoi au navigateur
    header('Content-Type: application/json');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    echo $jsonData;
    exit;
}