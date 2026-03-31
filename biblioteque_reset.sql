-- ============================================================
--  Bibliothèque — Reset complet de la base de données
--  Compatible : MySQL / MariaDB
--  Généré le  : 2026-03-31
-- ============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET FOREIGN_KEY_CHECKS = 0;
START TRANSACTION;
SET NAMES utf8mb4;

-- ── Création / sélection de la base ─────────────────────────
CREATE DATABASE IF NOT EXISTS `biblioteque`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE `biblioteque`;

-- ── Suppression des tables existantes ───────────────────────
DROP TABLE IF EXISTS `emprunt`;
DROP TABLE IF EXISTS `livres`;
DROP TABLE IF EXISTS `genres`;
DROP TABLE IF EXISTS `utilisateurs`;

-- ============================================================
--  TABLE : genres
-- ============================================================
CREATE TABLE `genres` (
  `id`          INT(11)     NOT NULL AUTO_INCREMENT,
  `nom`         VARCHAR(50) NOT NULL,
  `id_cotation` VARCHAR(10) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_id_cotation` (`id_cotation`)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_general_ci;

INSERT INTO `genres` (`nom`, `id_cotation`) VALUES
  ('BD',            'B'),
  ('Documentaire',  'D'),
  ('Manga',         'M'),
  ('Roman',         'R'),
  ('Science-Fiction','S');

-- ============================================================
--  TABLE : livres
--  image = chemin relatif depuis la racine du projet
--          ex : img/livres/couvertures/mon-livre_xxx.jpg
-- ============================================================
CREATE TABLE `livres` (
  `id`          INT(11)      NOT NULL AUTO_INCREMENT,
  `titre`       VARCHAR(150) NOT NULL,
  `auteur`      VARCHAR(100) NOT NULL,
  `cotation`    VARCHAR(10)  NOT NULL DEFAULT '',
  `date_sortie` DATE         DEFAULT NULL,
  `resume`      VARCHAR(500) NOT NULL DEFAULT '',
  `image`       VARCHAR(255) DEFAULT NULL
                COMMENT 'Chemin relatif : img/livres/couvertures/<fichier>',
  PRIMARY KEY (`id`),
  KEY `fk_cotation` (`cotation`),
  CONSTRAINT `fk_livres_genres`
    FOREIGN KEY (`cotation`) REFERENCES `genres` (`id_cotation`)
    ON UPDATE CASCADE ON DELETE SET DEFAULT
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_general_ci;

-- ============================================================
--  TABLE : emprunt
-- ============================================================
CREATE TABLE `emprunt` (
  `id_emprunt`  INT(11) NOT NULL AUTO_INCREMENT,
  `date_emprunt`DATE    NOT NULL,
  `nb_jours`    INT(5)  NOT NULL,
  `retour`      TINYINT(1) NOT NULL DEFAULT 0
                COMMENT '0 = pas rendu, 1 = rendu',
  `id_livre`    INT(11) NOT NULL,
  PRIMARY KEY (`id_emprunt`),
  KEY `fk_emprunt_livre` (`id_livre`),
  CONSTRAINT `fk_emprunt_livre`
    FOREIGN KEY (`id_livre`) REFERENCES `livres` (`id`)
    ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_general_ci;

-- ============================================================
--  TABLE : utilisateurs
-- ============================================================
CREATE TABLE `utilisateurs` (
  `id`       INT(11)      NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(50)  NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `group`    ENUM('patient','admin') NOT NULL DEFAULT 'patient',
  `email`    VARCHAR(255) DEFAULT NULL
             COMMENT 'Email chiffré AES-256-CBC encodé base64',
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_username` (`username`)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_general_ci;

-- ── Compte admin par défaut ──────────────────────────────────
-- Mot de passe : Admin1234!  (à changer après la première connexion)
INSERT INTO `utilisateurs` (`username`, `password`, `group`, `email`) VALUES
  ('admin',
   '$2y$10$t5NwYc2XLX1ZDgQ62mpJA.KBJ8f0xS8BAL6OJWJx.0ZtDmU6t1VTO',
   'admin',
   NULL);

SET FOREIGN_KEY_CHECKS = 1;
COMMIT;

-- ============================================================
--  RÉSUMÉ
--  • genres       : 5 genres prédéfinis (B, D, M, R, S)
--  • livres       : vide — images stockées dans img/livres/couvertures/
--  • emprunt      : vide
--  • utilisateurs : 1 admin  (admin / Admin1234!)
-- ============================================================
