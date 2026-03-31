<?php

/**
 * Chiffre un email en utilisant AES-256-CBC
 * @param string $email L'email à chiffrer
 * @return string|false Email chiffré encodé en base64 ou false en cas d'erreur
 */
function chiffrerEmail($email) {
    if (empty($email)) {
        return false;
    }
    
    $key = hash('sha256', 'BibliothequeSecretKey2025');
    
    $method = 'AES-256-CBC';
    $iv = openssl_random_pseudo_bytes(16);
    
    $encrypted = openssl_encrypt($email, $method, $key, 0, $iv);
    
    if ($encrypted === false) {
        return false;
    }
    
    return base64_encode($iv . $encrypted);
}

/**
 * Déchiffre un email chiffré
 * @param string $encryptedEmail Email chiffré encodé en base64
 * @return string|false Email déchiffré ou false en cas d'erreur
 */
function dechiffrerEmail($encryptedEmail) {
    if (empty($encryptedEmail)) {
        return false;
    }
    
    $key = hash('sha256', 'BibliothequeSecretKey2025');
    
    $method = 'AES-256-CBC';
    
    $data = base64_decode($encryptedEmail);
    
    if ($data === false || strlen($data) < 16) {
        return false;
    }
    
    $iv = substr($data, 0, 16);
    $encrypted = substr($data, 16);
    
    return openssl_decrypt($encrypted, $method, $key, 0, $iv);
}


/**
 * Sauvegarde un fichier image uploadé dans un sous-dossier de img/livres/
 * et retourne le chemin relatif depuis la racine du projet.
 *
 * Nommage : {slug_titre}_{timestamp}_{token}.{ext}
 * Garantit l'unicité même si deux images du même livre sont ajoutées la même seconde.
 *
 * @param array  $file   Entrée $_FILES['image']
 * @param string $titre  Titre du livre (utilisé pour le nom de fichier)
 * @param string $type   'couvertures' ou 'scans'
 * @return string|false  Chemin relatif (ex: "img/livres/couvertures/mon-livre_1234.jpg") ou false
 */
function sauvegarderImage(array $file, string $titre, string $type = 'couvertures'): string|false
{
    // Extensions autorisées
    $allowed = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg',
                'png' => 'image/png', 'gif' => 'image/gif', 'webp' => 'image/webp'];

    if ($file['error'] !== UPLOAD_ERR_OK) return false;
    if ($file['size'] > 5 * 1024 * 1024) return false; // max 5 Mo

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!array_key_exists($ext, $allowed)) return false;

    // Vérification MIME réelle
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime  = $finfo->file($file['tmp_name']);
    if (!in_array($mime, $allowed)) return false;

    // Slug du titre : minuscules, uniquement lettres/chiffres/tirets, max 40 car.
    $slug = preg_replace('/[^a-z0-9]+/', '-', strtolower($titre));
    $slug = trim(substr($slug, 0, 40), '-');
    if (empty($slug)) $slug = 'livre';

    // Nom unique : slug + timestamp + token aléatoire
    $token    = bin2hex(random_bytes(4));
    $filename = $slug . '_' . time() . '_' . $token . '.' . $ext;

    // Dossier de destination (chemin absolu)
    $dir = dirname(__DIR__) . '/img/livres/' . $type . '/';
    if (!is_dir($dir)) mkdir($dir, 0755, true);

    $dest = $dir . $filename;
    if (!move_uploaded_file($file['tmp_name'], $dest)) return false;

    return 'img/livres/' . $type . '/' . $filename;
}

/**
 * Supprime un fichier image du disque à partir de son chemin relatif.
 * Ne fait rien si le fichier n'existe pas.
 */
function supprimerImage(?string $chemin): void
{
    if (empty($chemin)) return;
    $abs = dirname(__DIR__) . '/' . ltrim($chemin, '/');
    if (is_file($abs)) unlink($abs);
}
?>
