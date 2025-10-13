<?php

/**
 * Crypte un email en utilisant AES-256-CBC
 * @param string $email L'email à crypter
 * @return string|false Email crypté encodé en base64 ou false en cas d'erreur
 */
function crypterEmail($email) {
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
 * Décrypte un email crypté
 * @param string $encryptedEmail Email crypté encodé en base64
 * @return string|false Email décrypté ou false en cas d'erreur
 */
function decrypterEmail($encryptedEmail) {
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
