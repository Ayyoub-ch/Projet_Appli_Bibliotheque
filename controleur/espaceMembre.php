<?php
if (session_status() == PHP_SESSION_NONE) session_start();

header('Cache-Control: no-cache, no-store, must-revalidate');

if (!isset($_SESSION['connected']) || $_SESSION['connected'] !== true || ($_SESSION['group'] ?? '') !== 'admin') {
    header('Location: index.php?action=login');
    exit;
}

require_once __DIR__ . '/../modele/mesFonctionsAccesBDD.php';
$pdo = connect();

$tab = $_GET['tab'] ?? 'livres';
$message = '';
$erreur = '';

// ── ONGLET LIVRES ───────────────────────────────────────────────────────────

if ($tab === 'livres') {

    // Ajouter un livre
    if (isset($_POST['ajouter_livre'])) {
        $titre     = trim($_POST['titre'] ?? '');
        $auteur    = trim($_POST['auteur'] ?? '');
        $date_sortie = $_POST['date_sortie'] ?? '';
        $resume    = trim($_POST['resume'] ?? '');
        $cotation  = trim($_POST['cotation'] ?? '');

        if (empty($titre) || empty($auteur) || empty($date_sortie)) {
            $erreur = "Titre, auteur et date sont obligatoires.";
        } else {
            $imageData = null;
            if (!empty($_FILES['image']['tmp_name'])) {
                $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
                $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                if (!in_array($ext, $allowed)) {
                    $erreur = "Format d'image non autorisé (jpg, png, gif, webp).";
                } elseif ($_FILES['image']['size'] > 5 * 1024 * 1024) {
                    $erreur = "Image trop lourde (max 5 Mo).";
                } else {
                    $imageData = file_get_contents($_FILES['image']['tmp_name']);
                }
            }

            if (empty($erreur)) {
                ajouterLivrePDO($pdo, $titre, $auteur, $date_sortie, $resume, $cotation, $imageData);
                header('Location: index.php?action=membre&tab=livres&ok=livre_ajoute');
                exit;
            }
        }
    }

    // Supprimer un livre
    if (isset($_POST['supprimer_livre'])) {
        $id = (int)$_POST['id_livre'];
        if ($id > 0) {
            $stmt = $pdo->prepare('DELETE FROM livres WHERE id = ?');
            $stmt->execute([$id]);
        }
        header('Location: index.php?action=membre&tab=livres&ok=livre_supprime');
        exit;
    }

    // Message de retour
    if (isset($_GET['ok'])) {
        if ($_GET['ok'] === 'livre_ajoute')   $message = "Livre ajouté avec succès.";
        if ($_GET['ok'] === 'livre_supprime') $message = "Livre supprimé.";
        if ($_GET['ok'] === 'livre_modifie')  $message = "Livre modifié avec succès.";
    }

    // Liste livres avec filtre
    $recherche = trim($_GET['recherche'] ?? '');
    if ($recherche !== '') {
        $stmt = $pdo->prepare('SELECT id, titre, auteur, date_sortie, resume, cotation FROM livres WHERE titre LIKE ? OR auteur LIKE ? ORDER BY id DESC');
        $stmt->execute(["%$recherche%", "%$recherche%"]);
    } else {
        $stmt = $pdo->query('SELECT id, titre, auteur, date_sortie, resume, cotation FROM livres ORDER BY id DESC');
    }
    $livres = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $genres = genresDisponibles($pdo);
}

// ── ONGLET UTILISATEURS ─────────────────────────────────────────────────────

if ($tab === 'users') {

    // Ajouter un utilisateur
    if (isset($_POST['ajouter_user'])) {
        $uname = trim($_POST['new_username'] ?? '');
        $upass = $_POST['new_password'] ?? '';
        $ugroup = $_POST['new_group'] ?? 'patient';

        if (empty($uname) || empty($upass)) {
            $erreur = "Nom d'utilisateur et mot de passe obligatoires.";
        } elseif (strlen($upass) < 6) {
            $erreur = "Mot de passe trop court (min 6 caractères).";
        } elseif (existe($pdo, $uname)) {
            $erreur = "Ce nom d'utilisateur existe déjà.";
        } else {
            $hash = password_hash($upass, PASSWORD_BCRYPT);
            $allowed_groups = ['patient', 'admin'];
            $ugroup = in_array($ugroup, $allowed_groups) ? $ugroup : 'patient';
            $stmt = $pdo->prepare('INSERT INTO utilisateurs (username, password, `group`) VALUES (?, ?, ?)');
            $stmt->execute([$uname, $hash, $ugroup]);
            header('Location: index.php?action=membre&tab=users&ok=user_ajoute');
            exit;
        }
    }

    // Supprimer un utilisateur
    if (isset($_POST['supprimer_user'])) {
        $uid = (int)$_POST['id_user'];
        if ($uid > 0 && $_SESSION['username'] !== '') {
            // Empêcher de supprimer son propre compte
            $me = $pdo->prepare('SELECT id FROM utilisateurs WHERE username = ?');
            $me->execute([$_SESSION['username']]);
            $myId = (int)($me->fetchColumn() ?: 0);
            if ($uid !== $myId) {
                deleteUserById($pdo, $uid);
            } else {
                $erreur = "Vous ne pouvez pas supprimer votre propre compte ici.";
            }
        }
        if (empty($erreur)) {
            header('Location: index.php?action=membre&tab=users&ok=user_supprime');
            exit;
        }
    }

    // Changer le rôle
    if (isset($_POST['changer_role'])) {
        $uid   = (int)$_POST['id_user'];
        $role  = $_POST['role'] ?? 'patient';
        if ($uid > 0) {
            updateUserGroup($pdo, $uid, $role);
        }
        header('Location: index.php?action=membre&tab=users&ok=role_change');
        exit;
    }

    if (isset($_GET['ok'])) {
        if ($_GET['ok'] === 'user_ajoute')   $message = "Utilisateur créé avec succès.";
        if ($_GET['ok'] === 'user_supprime') $message = "Utilisateur supprimé.";
        if ($_GET['ok'] === 'role_change')   $message = "Rôle mis à jour.";
        if ($_GET['ok'] === 'user_modifie')  $message = "Utilisateur modifié.";
    }

    $users = getAllUsers($pdo);
}

disconnect($pdo);
require __DIR__ . '/../vue/vueEspaceMembre.php';
?>
