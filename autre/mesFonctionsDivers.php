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

?>
