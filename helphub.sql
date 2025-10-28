-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : sam. 19 avr. 2025 à 01:57
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `helphub`
--

-- --------------------------------------------------------

--
-- Structure de la table `donateur`
--

CREATE TABLE `donateur` (
  `id_donateur` int(11) NOT NULL,
  `nom` varchar(20) NOT NULL,
  `prenom` varchar(20) NOT NULL,
  `email` varchar(20) NOT NULL,
  `cin` varchar(8) NOT NULL,
  `pseudo` varchar(10) NOT NULL,
  `pwrd` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `donateur_projet`
--

CREATE TABLE `donateur_projet` (
  `id` int(11) NOT NULL,
  `id_projet` int(11) DEFAULT NULL,
  `id_donateur` int(11) DEFAULT NULL,
  `montant_participation` float DEFAULT NULL,
  `date_participation` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `projet`
--

CREATE TABLE `projet` (
  `id_projet` int(11) NOT NULL,
  `titre` varchar(30) NOT NULL,
  `description` varchar(200) DEFAULT NULL,
  `date_limite` date DEFAULT NULL,
  `montant_total_a_collecter` double DEFAULT NULL,
  `montant_total_collecte` double DEFAULT NULL,
  `id_responsable_association` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `responsable_assoc`
--

CREATE TABLE `responsable_assoc` (
  `id_responsable` int(11) NOT NULL,
  `nom` varchar(20) NOT NULL,
  `prenom` varchar(20) NOT NULL,
  `cin` varchar(10) NOT NULL,
  `email` varchar(20) NOT NULL,
  `nom_assoc` varchar(20) NOT NULL,
  `adr_assoc` varchar(50) NOT NULL,
  `matricule_fiscale` varchar(20) NOT NULL,
  `pseudo` varchar(20) NOT NULL,
  `pwrd` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `donateur`
--
ALTER TABLE `donateur`
  ADD PRIMARY KEY (`id_donateur`);

--
-- Index pour la table `donateur_projet`
--
ALTER TABLE `donateur_projet`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_projet` (`id_projet`),
  ADD KEY `id_donateur` (`id_donateur`);

--
-- Index pour la table `projet`
--
ALTER TABLE `projet`
  ADD PRIMARY KEY (`id_projet`),
  ADD KEY `id_responsable_association` (`id_responsable_association`);

--
-- Index pour la table `responsable_assoc`
--
ALTER TABLE `responsable_assoc`
  ADD PRIMARY KEY (`id_responsable`);

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `donateur_projet`
--
ALTER TABLE `donateur_projet`
  ADD CONSTRAINT `donateur_projet_ibfk_1` FOREIGN KEY (`id_projet`) REFERENCES `projet` (`id_projet`),
  ADD CONSTRAINT `donateur_projet_ibfk_2` FOREIGN KEY (`id_donateur`) REFERENCES `donateur` (`id_donateur`);

--
-- Contraintes pour la table `projet`
--
ALTER TABLE `projet`
  ADD CONSTRAINT `projet_ibfk_1` FOREIGN KEY (`id_responsable_association`) REFERENCES `responsable_assoc` (`id_responsable`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
