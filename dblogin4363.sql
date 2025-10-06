-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : localhost
-- Généré le : lun. 06 oct. 2025 à 20:11
-- Version du serveur : 10.3.39-MariaDB-0+deb10u1
-- Version de PHP : 8.2.7

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `dblogin4363`
--

-- --------------------------------------------------------

--
-- Structure de la table `utilisateurs`
--

CREATE TABLE `utilisateurs` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `group` varchar(10) NOT NULL COMMENT 'Définit le rôle de l''utilisateur (ex: admin, patient)'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `utilisateurs`
--

INSERT INTO `utilisateurs` (`id`, `username`, `password`, `group`) VALUES
(1, 'admin', '$2y$10$t5NwYc2XLX1ZDgQ62mpJA.KBJ8f0xS8BAL6OJWJx.0ZtDmU6t1VTO', 'admin'),
(2, 'dupont', '$2y$10$PGFG/yQsd/LeIOjk20/kMuyEMgwdmS2UeTFqhgauGudDHzKE3e2y6', 'patient'),
(3, 'ayyoub', '$2y$10$f5i0TlVLgsDQCk/sHJpgM.4X0EhrJhSGUnaRytXrXTiU4HUFWei.C', 'patient'),
(4, 'durant', '$2y$10$x9zAxCr9B.4ty0SB82j2ReElHgb/VrAFyw910spd9b0pGt3vD/4ty', 'patient'),
(7, 'patient', '$2y$10$GUqXWgB7VVG3mgjo26v3Iez3DvNWfliKfl1uk5YHbBAWxTB97HGXO', ''),
(8, 'youb', '$2y$10$1OQq/T.i89imOZsqIJW0X.21KNxp9dEwlepGKaOJ4XOOEJya9I2ke', 'patient');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
