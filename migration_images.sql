-- ============================================================
-- Migration : stockage des images livres par chemin fichier
-- Avant   : colonne `image` de type LONGBLOB
-- Après   : colonne `image` de type VARCHAR(255) (chemin relatif)
--
-- ATTENTION : cette migration supprime les données binaires existantes.
-- Sauvegardez votre base avant de l'exécuter.
-- ============================================================

USE `biblioteque`;

-- 1. Vider les données binaires (elles ne peuvent pas être converties automatiquement)
--    Les nouvelles images seront uploadées via l'interface admin.
ALTER TABLE `livres`
    MODIFY COLUMN `image` VARCHAR(255) NULL DEFAULT NULL
    COMMENT 'Chemin relatif depuis la racine du projet (ex: img/livres/couvertures/mon-livre_xxx.jpg)';

-- 2. Remettre à NULL toutes les anciennes valeurs (données blob non valides en varchar)
UPDATE `livres` SET `image` = NULL WHERE `image` IS NOT NULL AND `image` != '';

-- Vérification
SELECT id, titre, image FROM `livres` LIMIT 10;
