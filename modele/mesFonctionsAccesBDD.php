<?php

// Inclusion des fonctions de chiffrement d'email
require_once __DIR__ . '/../autre/mesFonctionsDivers.php';

// Ajout de la fonction connecte
function connect()
{
    $host = 'localhost';
    $db = 'bibliotheque_v2';    
    $user = 'Rayan';
    $pass = 'Rayan789';
    $charset = 'utf8mb4';

    $dsn = "mysql:host=$host;dbname=$db;charset=$charset";

    try {
        $pdo = new PDO($dsn, $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    } catch (PDOException $e) {
        echo 'Erreur de connexion : ' . $e->getMessage();
        exit;
    }
}

function disconnect(&$pdo)
{
    $pdo = null;
}

function getTousLesLivres(PDO $pdo, string $tri = 'cotation'): array {
    $colonnesAutorisees = ['cotation', 'titre', 'auteur'];

    if (!in_array($tri, $colonnesAutorisees)) {
        $tri = 'cotation';
    }

    $sql = "SELECT id, cotation, titre, auteur, resume, image FROM livres ORDER BY $tri ASC";
    $stmt = $pdo->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


function getToutesLesCotations($pdo) {
    $stmt = $pdo->prepare('SELECT DISTINCT cotation FROM livres ORDER BY cotation ASC');
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


function ajouterLivre($conn, $titre, $auteur, $date_sortie, $genre)
{
    $stmt = $conn->prepare('INSERT INTO livres (titre, auteur, date_sortie, genre) VALUES (?, ?, ?, ?)');
    $stmt->bind_param('ssis', $titre, $auteur, $date_sortie, $genre);
    $stmt->execute();
    $stmt->close();
}

function supprimerLivre($conn, $id)
{
    $sql = 'DELETE FROM livres WHERE id = ?';
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->close();
}

function existe($pdo, $username)
{
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM utilisateurs WHERE username = ?');
    $stmt->execute([$username]);
    return $stmt->fetchColumn() > 0;
}

function getLivreDetails($pdo, $id)
{
    $req = $pdo->prepare('SELECT * FROM livres WHERE id = ?');
    $req->execute([$id]);
    return $req->fetch(PDO::FETCH_ASSOC);
}

function getGenreByCotation($pdo, $cotation)
{
    $req = $pdo->prepare('SELECT nom FROM genres WHERE id_cotation = ?');
    $req->execute([$cotation]);
    return $req->fetch(PDO::FETCH_ASSOC);
}

function rechercherLivres($pdo, $titre = null, $genre = null)
{
    $sql = 'SELECT l.*, g.nom AS genre_nom FROM livres l
            JOIN genres g ON l.cotation = g.id_cotation
            WHERE 1=1';
    $params = [];

    if ($titre) {
        $sql .= ' AND l.titre LIKE ?';
        $params[] = "%$titre%";
    }

    if ($genre) {
        $sql .= ' AND g.id_cotation = ?';
        $params[] = $genre;
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getLivresParCritères($pdo, $titre = null, $genre = null)
{
    $sql = 'SELECT livres.*, Genres.nom as nom_genre 
            FROM livres 
            JOIN genres ON Livres.cotation = Genres.id_cotation
            WHERE 1=1';

    $params = [];

    if (!empty($titre)) {
        $sql .= ' AND livres.titre LIKE :titre';
        $params[':titre'] = "%$titre%";
    }

    if (!empty($genre)) {
        $sql .= ' AND livres.cotation = :genre';
        $params[':genre'] = $genre;
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getDetailLivre($pdo, $id){
    $stmt = $pdo->prepare('SELECT id, titre, auteur, date_sortie, resume, image FROM livres WHERE id = ?');
    $stmt->execute([$id]);
    $livre = $stmt->fetch(PDO::FETCH_ASSOC);
    return $livre;
}

function getanneesDisponibles($pdo){
    $stmt = $pdo->prepare('SELECT DISTINCT YEAR(date_sortie) as annee FROM livres ORDER BY annee DESC');
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function genresDisponibles($pdo){
    $stmt = $pdo->prepare('SELECT id_cotation, nom FROM genres');
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function cotationsDisponibles($pdo){
    $stmt = $pdo->prepare('SELECT DISTINCT cotation FROM livres ORDER BY cotation');
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


function chercherLivres($pdo, $titre = '', $auteur = '', $genre = '', $annee = '', $cotation = '', $id = '') {
    $sql = 'SELECT livres.*, genres.nom as nom_genre FROM livres JOIN genres ON livres.cotation = genres.id_cotation WHERE 1=1';

    $params = [];

    if (!empty($titre)) {
        $sql .= ' AND livres.titre LIKE :titre';
        $params[':titre'] = "%$titre%";
    }

    if (!empty($auteur)) {
        $sql .= ' AND livres.auteur LIKE :auteur';
        $params[':auteur'] = "%$auteur%";
    }

    if (!empty($annee)) {
        $sql .= ' AND YEAR(livres.date_sortie) = :annee';
        $params[':annee'] = $annee;
    }

    if (!empty($genre)) {
        $sql .= ' AND livres.cotation = :genre';
        $params[':genre'] = $genre;
    }

    if (!empty($cotation)) {
        $sql .= ' AND livres.cotation = :cotation';
        $params[':cotation'] = $cotation;
    }

    if (!empty($id)) {
        $sql .= ' AND livres.id = :id';
        $params[':id'] = $id;
    }
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function mettreAJourLivre($pdo, $id, $titre, $auteur, $date_sortie, $resume) {
    $updateStmt = $pdo->prepare("UPDATE livres SET titre = ?, auteur = ?, date_sortie = ?, resume = ? WHERE id = ?");
    $updateStmt->execute([$titre, $auteur, $date_sortie, $resume, $id]);
}

function getUserById(PDO $pdo, int $userId): array|bool {
    $stmt = $pdo->prepare('SELECT id, username, email FROM utilisateurs WHERE id = ?');
    $stmt->execute([$userId]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user && !empty($user['email'])) {
        $user['email'] = dechiffrerEmail($user['email']); // Déchiffrer l'email
    }
    
    return $user;
}

function getUserByUsername(PDO $pdo, string $username): array|bool {
    $stmt = $pdo->prepare('SELECT id, username FROM utilisateurs WHERE username = ?');
    $stmt->execute([$username]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}


function updateUsername(PDO $pdo, int $userId, string $newUsername): bool {
    // Check if username already exists
    if (existe($pdo, $newUsername)) {
        return false; // Username already taken
    }
    
    $stmt = $pdo->prepare('UPDATE utilisateurs SET username = ? WHERE id = ?');
    return $stmt->execute([$newUsername, $userId]);
}

function updatePassword(PDO $pdo, int $userId, string $newPassword): bool {
    $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);
    
    $stmt = $pdo->prepare('UPDATE utilisateurs SET password = ? WHERE id = ?');
    return $stmt->execute([$hashedPassword, $userId]);
}

function getAllUsers(PDO $pdo): array {
    $stmt = $pdo->query('SELECT id, username, `group` FROM utilisateurs ORDER BY id');
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function deleteUserById(PDO $pdo, int $id): bool {
    $stmt = $pdo->prepare('DELETE FROM utilisateurs WHERE id = ?');
    $stmt->execute([$id]);
    return $stmt->rowCount() > 0;
}

function updateUserGroup(PDO $pdo, int $id, string $group): bool {
    $allowed = ['patient', 'admin'];
    if (!in_array($group, $allowed)) return false;
    $stmt = $pdo->prepare('UPDATE utilisateurs SET `group` = ? WHERE id = ?');
    return $stmt->execute([$group, $id]);
}

/**
 * Ajoute un livre. $imagePath = chemin relatif depuis la racine (ex: "img/livres/couvertures/...") ou null.
 */
function ajouterLivrePDO(PDO $pdo, string $titre, string $auteur, string $date_sortie, string $resume, string $cotation, ?string $imagePath): bool {
    $stmt = $pdo->prepare('INSERT INTO livres (titre, auteur, date_sortie, resume, cotation, image) VALUES (?, ?, ?, ?, ?, ?)');
    return $stmt->execute([$titre, $auteur, $date_sortie, $resume, $cotation, $imagePath]);
}

/**
 * Met à jour un livre. Si $imagePath est null, conserve l'image actuelle.
 * Si $imagePath est une chaîne vide, supprime l'image.
 */
function updateLivreAvecImage(PDO $pdo, int $id, string $titre, string $auteur, string $date_sortie, string $resume, string $cotation, ?string $imagePath): bool {
    if ($imagePath !== null) {
        $stmt = $pdo->prepare('UPDATE livres SET titre=?, auteur=?, date_sortie=?, resume=?, cotation=?, image=? WHERE id=?');
        return $stmt->execute([$titre, $auteur, $date_sortie, $resume, $cotation, $imagePath, $id]);
    } else {
        $stmt = $pdo->prepare('UPDATE livres SET titre=?, auteur=?, date_sortie=?, resume=?, cotation=? WHERE id=?');
        return $stmt->execute([$titre, $auteur, $date_sortie, $resume, $cotation, $id]);
    }
}

/**
 * Récupère le chemin image actuel d'un livre (pour pouvoir l'effacer du disque avant remplacement).
 */
function getImageLivre(PDO $pdo, int $id): ?string {
    $stmt = $pdo->prepare('SELECT image FROM livres WHERE id = ?');
    $stmt->execute([$id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row ? ($row['image'] ?: null) : null;
}

function createUser(PDO $pdo, string $username, string $password): bool {
    if (existe($pdo, $username)) {
        return false; 
    }
    
    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
    
    $stmt = $pdo->prepare('INSERT INTO utilisateurs (username, password, `group`) VALUES (?, ?, ?)');
    return $stmt->execute([$username, $hashedPassword, 'patient']);
}

function createUserWithEmail(PDO $pdo, string $username, string $email, string $password): bool {
    if (existe($pdo, $username)) {
        return false; 
    }
    
    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
    $encryptedEmail = chiffrerEmail($email);
    
    if ($encryptedEmail === false) {
        return false; // Email invalide
    }
    
    // Vérifier si la colonne email existe
    try {
        $stmt = $pdo->prepare('DESCRIBE utilisateurs');
        $stmt->execute();
        $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        if (in_array('email', $columns)) {
            // La colonne email existe, utiliser la requête avec email
            $stmt = $pdo->prepare('INSERT INTO utilisateurs (username, password, email, `group`) VALUES (?, ?, ?, ?)');
            return $stmt->execute([$username, $hashedPassword, $encryptedEmail, 'patient']);
        } else {
            // La colonne email n'existe pas, utiliser createUser classique
            return createUser($pdo, $username, $password);
        }
    } catch (Exception $e) {
        // En cas d'erreur, essayer createUser classique
        return createUser($pdo, $username, $password);
    }
}

function getTotalLivres(PDO $pdo): int {
    $stmt = $pdo->query('SELECT COUNT(*) FROM livres');
    return $stmt->fetchColumn();
}

function getLivresParGenre(PDO $pdo): array {
    $stmt = $pdo->query('
        SELECT g.nom as nom_genre, COUNT(l.id) as nombre 
        FROM livres l 
        LEFT JOIN genres g ON l.cotation = g.id_cotation 
        GROUP BY g.nom 
        ORDER BY nombre DESC
    ');
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getLivresParAnnee(PDO $pdo): array {
    $stmt = $pdo->query('
        SELECT YEAR(date_sortie) as annee, COUNT(*) as nombre 
        FROM livres 
        GROUP BY YEAR(date_sortie) 
        ORDER BY annee DESC
    ');
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getLivresParAuteur(PDO $pdo): array {
    $stmt = $pdo->query('
        SELECT auteur, COUNT(*) as nombre 
        FROM livres 
        GROUP BY auteur 
        ORDER BY nombre DESC 
        LIMIT 10
    ');
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getLivresRecents(PDO $pdo): array {
    $stmt = $pdo->query('
        SELECT titre, auteur, date_sortie 
        FROM livres 
        ORDER BY id DESC 
        LIMIT 5
    ');
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function authenticateUser(PDO $pdo, string $username, string $password): array|bool {
    $stmt = $pdo->prepare('SELECT id, username, password FROM utilisateurs WHERE username = ?');
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user && password_verify($password, $user['password'])) {
        // Remove password from returned array for security
        unset($user['password']);
        return $user;
    }
    
    return false;
}


//Fonction donnant les informations pour le fichier json
function getUser(PDO $pdo): array
{
    $stmt = $pdo->query("SELECT username, password FROM utilisateurs WHERE `group`= 'patient' ");
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

//Fonction supprimant le mdp pour le mdp oublié
function supprUser($pdo, $username) {
    $sql = "DELETE FROM utilisateurs WHERE username = :username";
    $stmt = $pdo->prepare($sql);
    $ok = $stmt->execute([':username' => $username]);
    return $ok && $stmt->rowCount() > 0; // true si une ligne supprimée
}

function getScansByLivre(PDO $pdo, int $livreId): array {
    $dir = dirname(__DIR__) . '/img/livres/scans/' . $livreId . '/';
    if (!is_dir($dir)) {
        return [];
    }
    $scans = [];
    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    foreach (scandir($dir) as $file) {
        if ($file === '.' || $file === '..') continue;
        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        if (in_array($ext, $allowed)) {
            $scans[] = [
                'filename'    => $file,
                'chemin'      => 'img/livres/scans/' . $livreId . '/' . $file,
                'description' => '',
            ];
        }
    }
    return $scans;
}
?>
