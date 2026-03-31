# Changelog — La Plume Digitale

## Base de données

- Renommage : `bibliotheque` → `bibliotheque_v2`
- `livres.image` : migration `LONGBLOB` → `VARCHAR(255)` (chemin relatif fichier)
- `livres.cotation` : suppression de la contrainte FK `fk_livres_genres` (évite erreur 1452)
- `livres.cotation` : passage `NOT NULL DEFAULT ''` → `DEFAULT NULL` (évite erreur 1048)
- `utilisateurs` : ajout colonne `email VARCHAR(255)` (email chiffré AES-256-CBC)
- `utilisateurs.group` : valeurs `ENUM('patient','admin')` — remplace vérification par nom
- Fichier reset complet : `biblioteque_reset.sql`
- Fichier migration FK : `migration_fix_fk.sql`

## Bug fixes

- `getScansByLivre()` : fonction manquante → Fatal Error — ajoutée dans `mesFonctionsAccesBDD.php`
- `getToutesLesCotations()` : `execute()` manquant → crash silencieux — corrigé
- `supprUser.php` : `require` pointant vers une URL invalide → remplacé par `header()`
- `controleurPrincipal.php` : action `contact` pointait vers `contact.php` inexistant → corrigé en `acces.php`
- `newuser.php` : balise CSS chargée après le HTML (doublon) → supprimée
- `scannerLivre.php` : balise CSS chargée après le footer (doublon) → supprimée
- `ajouterLivrePDO()` : cotation vide `''` convertie en `NULL` pour éviter violation FK/NOT NULL
- `updateLivreAvecImage()` : même correction sur cotation
- Vérification d'accès admin : remplacement de `username === 'admin'` par `$_SESSION['group'] === 'admin'`

## Fonctionnalités ajoutées

- Stockage images sur disque (`img/livres/couvertures/`, `img/livres/scans/`)
- Nommage unique des images : `{slug}_{timestamp}_{token}.{ext}` via `random_bytes(4)`
- Validation MIME réelle des images uploadées via `finfo`
- Suppression automatique de l'ancienne image disque lors du remplacement ou suppression d'un livre
- Chiffrement email AES-256-CBC (`chiffrerEmail` / `dechiffrerEmail`)
- Connexion par email ou username
- Panel admin : gestion livres + gestion utilisateurs (2 onglets)
- Ajout / suppression / changement de rôle des utilisateurs depuis l'admin
- Champ cotation remplacé par `<select>` (genres prédéfinis) dans ajout et modification livre
- `.gitignore` racine + `img/livres/.gitignore` (images uploadées exclues du dépôt)
