-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Hôte : 172.17.0.1:3306
-- Généré le : sam. 05 déc. 2026 à 11:14
-- Version du serveur : 11.4.8-MariaDB-log
-- Version de PHP : 8.3.37

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `financehistory`
--

-- --------------------------------------------------------

--
-- Structure de la table `audit_transaction`
--

CREATE TABLE `audit_transaction` (
  `audit_transaction_id` int(11) NOT NULL,
  `action` enum('CREATION','MODIFICATION','SUPPRESSION') NOT NULL,
  `anciennes_valeurs` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`anciennes_valeurs`)),
  `nouvelles_valeurs` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`nouvelles_valeurs`)),
  `date_action` datetime NOT NULL,
  `transaction_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `audit_transaction`
--

INSERT INTO `audit_transaction` (`audit_transaction_id`, `action`, `anciennes_valeurs`, `nouvelles_valeurs`, `date_action`, `transaction_id`) VALUES
(1, 'CREATION', NULL, '{\"montant\": 274.44, \"type\": \"REVENU\", \"id_categorie\": 2}', '2026-01-31 17:47:00', 10),
(2, 'CREATION', NULL, '{\"montant\": 86.09, \"type\": \"DEPENSE\", \"id_categorie\": 4}', '2026-02-22 18:38:00', 20),
(3, 'CREATION', NULL, '{\"montant\": 873.54, \"type\": \"REVENU\", \"id_categorie\": 2}', '2026-03-25 17:01:00', 30),
(4, 'CREATION', NULL, '{\"montant\": 50.92, \"type\": \"DEPENSE\", \"id_categorie\": 7}', '2026-05-10 08:47:00', 40),
(5, 'CREATION', NULL, '{\"montant\": 811.22, \"type\": \"REVENU\", \"id_categorie\": 2}', '2026-05-23 20:29:00', 50),
(6, 'CREATION', NULL, '{\"montant\": 56.31, \"type\": \"DEPENSE\", \"id_categorie\": 4}', '2026-07-06 17:20:00', 60),
(7, 'MODIFICATION', '{\"montant\": 61.78}', '{\"montant\": 56.78}', '2026-07-24 09:37:00', 63),
(8, 'MODIFICATION', '{\"montant\": 57.11}', '{\"montant\": 52.11}', '2026-08-15 16:28:00', 72),
(9, 'MODIFICATION', '{\"montant\": 47.54}', '{\"montant\": 42.54}', '2026-09-05 17:17:00', 81),
(10, 'MODIFICATION', '{\"montant\": 868.16}', '{\"montant\": 863.16}', '2026-10-02 10:12:00', 90),
(11, 'SUPPRESSION', '{\"montant\": 42.5, \"type\": \"DEPENSE\", \"id_categorie\": 4}', NULL, '2026-11-20 16:00:00', 101),
(12, 'SUPPRESSION', '{\"montant\": 42.5, \"type\": \"DEPENSE\", \"id_categorie\": 4}', NULL, '2026-11-20 16:00:00', 102);

-- --------------------------------------------------------

--
-- Structure de la table `budget`
--

CREATE TABLE `budget` (
  `id_budget` int(11) NOT NULL,
  `mois` smallint(6) NOT NULL,
  `annee` smallint(6) NOT NULL,
  `plafond` decimal(12,2) NOT NULL,
  `id_utilisateur` int(11) NOT NULL,
  `id_categorie` int(11) NOT NULL
) ;

--
-- Déchargement des données de la table `budget`
--

INSERT INTO `budget` (`id_budget`, `mois`, `annee`, `plafond`, `id_utilisateur`, `id_categorie`) VALUES
(1, 10, 2026, 600.00, 1, 3),
(2, 11, 2026, 200.00, 1, 3),
(3, 12, 2026, 100.00, 1, 3),
(4, 10, 2026, 500.00, 1, 4),
(5, 11, 2026, 600.00, 1, 4),
(6, 12, 2026, 80.00, 1, 4),
(7, 10, 2026, 600.00, 1, 5),
(8, 11, 2026, 300.00, 1, 5),
(9, 12, 2026, 500.00, 1, 5),
(10, 10, 2026, 300.00, 1, 6),
(11, 11, 2026, 300.00, 1, 6),
(12, 12, 2026, 80.00, 1, 6),
(13, 10, 2026, 100.00, 2, 3),
(14, 11, 2026, 300.00, 2, 3),
(15, 12, 2026, 500.00, 2, 3),
(16, 10, 2026, 600.00, 2, 4),
(17, 11, 2026, 200.00, 2, 4),
(18, 12, 2026, 500.00, 2, 4),
(19, 10, 2026, 50.00, 2, 5),
(20, 11, 2026, 600.00, 2, 5),
(21, 12, 2026, 80.00, 2, 5),
(22, 10, 2026, 300.00, 2, 6),
(23, 11, 2026, 200.00, 2, 6),
(24, 12, 2026, 300.00, 2, 6),
(25, 10, 2026, 80.00, 3, 3),
(26, 11, 2026, 500.00, 3, 3),
(27, 12, 2026, 50.00, 3, 3),
(28, 10, 2026, 600.00, 3, 4),
(29, 11, 2026, 500.00, 3, 4),
(30, 12, 2026, 50.00, 3, 4),
(31, 10, 2026, 150.00, 3, 5),
(32, 11, 2026, 300.00, 3, 5),
(33, 12, 2026, 600.00, 3, 5),
(34, 10, 2026, 600.00, 3, 6),
(35, 11, 2026, 50.00, 3, 6),
(36, 12, 2026, 150.00, 3, 6);

-- --------------------------------------------------------

--
-- Structure de la table `categorie`
--

CREATE TABLE `categorie` (
  `id_categorie` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `type` enum('REVENU','DEPENSE') NOT NULL,
  `id_utilisateur` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `categorie`
--

INSERT INTO `categorie` (`id_categorie`, `nom`, `type`, `id_utilisateur`) VALUES
(1, 'Salaire', 'REVENU', NULL),
(2, 'Freelance', 'REVENU', NULL),
(3, 'Loyer', 'DEPENSE', NULL),
(4, 'Alimentation', 'DEPENSE', NULL),
(5, 'Transport', 'DEPENSE', NULL),
(6, 'Loisirs', 'DEPENSE', NULL),
(7, 'Santé', 'DEPENSE', NULL),
(8, 'Abonnements', 'DEPENSE', NULL),
(9, 'Cadeaux reçus', 'REVENU', 1),
(10, 'Restaurants', 'DEPENSE', 2),
(11, 'Animaux', 'DEPENSE', 3);

-- --------------------------------------------------------

--
-- Structure de la table `historique_imports`
--

CREATE TABLE `historique_imports` (
  `id_historique_imports` int(11) NOT NULL,
  `date_import` datetime NOT NULL,
  `statut` varchar(20) NOT NULL,
  `nombre_lignes` int(11) NOT NULL,
  `identifiant_lot` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `historique_imports`
--

INSERT INTO `historique_imports` (`id_historique_imports`, `date_import`, `statut`, `nombre_lignes`, `identifiant_lot`) VALUES
(1, '2026-02-01 10:00:00', 'SUCCES', 35, 'LOT-2026-001'),
(2, '2026-03-01 10:05:00', 'SUCCES', 28, 'LOT-2026-002'),
(3, '2026-05-02 09:40:00', 'ECHEC', 0, 'LOT-2026-003'),
(4, '2026-07-01 11:20:00', 'SUCCES', 22, 'LOT-2026-004'),
(5, '2026-10-01 08:55:00', 'PARTIEL', 15, 'LOT-2026-005');

-- --------------------------------------------------------

--
-- Structure de la table `transactions`
--

CREATE TABLE `transactions` (
  `id_transactions` int(11) NOT NULL,
  `montant` decimal(12,2) NOT NULL,
  `type` enum('REVENU','DEPENSE') NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `date_transaction` date NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `id_utilisateur` int(11) NOT NULL,
  `id_categorie` int(11) NOT NULL
) ;

--
-- Déchargement des données de la table `transactions`
--

INSERT INTO `transactions` (`id_transactions`, `montant`, `type`, `description`, `date_transaction`, `created_at`, `updated_at`, `id_utilisateur`, `id_categorie`) VALUES
(1, 69.17, 'DEPENSE', 'Sortie bowling', '2026-01-07', '2026-01-07 09:27:00', '2026-01-07 09:27:00', 3, 6),
(2, 580.55, 'REVENU', 'Facture client', '2026-01-07', '2026-01-07 15:28:00', '2026-01-07 15:28:00', 2, 2),
(3, 22.98, 'DEPENSE', 'Abonnement streaming', '2026-01-21', '2026-01-21 18:15:00', '2026-01-22 18:15:00', 1, 8),
(4, 65.25, 'DEPENSE', 'Carte de transport', '2026-01-23', '2026-01-23 16:59:00', '2026-01-23 17:59:00', 1, 5),
(5, 87.82, 'DEPENSE', 'Billet de train', '2026-01-24', '2026-01-24 19:08:00', '2026-01-25 19:08:00', 1, 5),
(6, 645.64, 'DEPENSE', 'Loyer mensuel', '2026-01-26', '2026-01-26 09:59:00', '2026-01-26 09:59:00', 3, 3),
(7, 1867.34, 'REVENU', 'Prime', '2026-01-26', '2026-01-26 16:10:00', '2026-01-26 16:10:00', 2, 1),
(8, 652.01, 'DEPENSE', 'Loyer mensuel', '2026-01-28', '2026-01-28 08:25:00', '2026-01-29 08:25:00', 2, 3),
(9, 16.58, 'DEPENSE', 'Abonnement musique', '2026-01-30', '2026-01-30 08:47:00', '2026-01-30 08:47:00', 1, 8),
(10, 274.44, 'REVENU', 'Facture client', '2026-01-31', '2026-01-31 17:47:00', '2026-01-31 18:47:00', 1, 2),
(11, 54.47, 'DEPENSE', 'Marché', '2026-02-02', '2026-02-02 16:29:00', '2026-02-02 16:34:00', 3, 4),
(12, 2124.34, 'REVENU', 'Virement employeur', '2026-02-04', '2026-02-04 09:32:00', '2026-02-04 09:32:00', 1, 1),
(13, 16.54, 'DEPENSE', 'Abonnement musique', '2026-02-07', '2026-02-07 08:09:00', '2026-02-07 08:09:00', 2, 8),
(14, 705.40, 'DEPENSE', 'Loyer mensuel', '2026-02-11', '2026-02-11 17:04:00', '2026-02-12 17:04:00', 2, 3),
(15, 20.03, 'DEPENSE', 'Restaurant', '2026-02-11', '2026-02-11 14:44:00', '2026-02-11 14:44:00', 2, 10),
(16, 18.35, 'DEPENSE', 'Plein essence', '2026-02-11', '2026-02-11 16:04:00', '2026-02-11 16:04:00', 1, 5),
(17, 1914.20, 'REVENU', 'Salaire mensuel', '2026-02-12', '2026-02-12 15:11:00', '2026-02-12 15:11:00', 3, 1),
(18, 89.48, 'DEPENSE', 'Carte de transport', '2026-02-13', '2026-02-13 16:48:00', '2026-02-13 16:53:00', 3, 5),
(19, 1927.19, 'REVENU', 'Virement employeur', '2026-02-19', '2026-02-19 14:26:00', '2026-02-19 14:31:00', 2, 1),
(20, 86.09, 'DEPENSE', 'Marché', '2026-02-22', '2026-02-22 18:38:00', '2026-02-22 18:38:00', 3, 4),
(21, 9.97, 'DEPENSE', 'Abonnement streaming', '2026-02-25', '2026-02-25 16:28:00', '2026-02-25 16:28:00', 2, 8),
(22, 1460.20, 'REVENU', 'Prime', '2026-02-27', '2026-02-27 10:34:00', '2026-02-27 10:34:00', 1, 1),
(23, 59.12, 'DEPENSE', 'Courses drive', '2026-03-04', '2026-03-04 18:33:00', '2026-03-04 19:33:00', 3, 4),
(24, 14.37, 'DEPENSE', 'Abonnement téléphone', '2026-03-05', '2026-03-05 19:25:00', '2026-03-05 19:25:00', 2, 8),
(25, 23.13, 'DEPENSE', 'Brunch', '2026-03-07', '2026-03-07 14:43:00', '2026-03-08 14:43:00', 2, 10),
(26, 24.61, 'DEPENSE', 'Abonnement musique', '2026-03-07', '2026-03-07 08:58:00', '2026-03-07 09:03:00', 1, 8),
(27, 529.34, 'DEPENSE', 'Loyer mensuel', '2026-03-10', '2026-03-10 19:35:00', '2026-03-10 19:35:00', 2, 3),
(28, 13.71, 'DEPENSE', 'Abonnement musique', '2026-03-20', '2026-03-20 16:41:00', '2026-03-20 16:41:00', 3, 8),
(29, 19.82, 'DEPENSE', 'Abonnement musique', '2026-03-24', '2026-03-24 19:27:00', '2026-03-24 20:27:00', 3, 8),
(30, 873.54, 'REVENU', 'Mission freelance', '2026-03-25', '2026-03-25 17:01:00', '2026-03-25 17:01:00', 3, 2),
(31, 714.42, 'DEPENSE', 'Loyer mensuel', '2026-04-01', '2026-04-01 10:47:00', '2026-04-01 10:47:00', 1, 3),
(32, 1622.84, 'REVENU', 'Salaire mensuel', '2026-04-04', '2026-04-04 09:28:00', '2026-04-04 10:28:00', 3, 1),
(33, 1718.77, 'REVENU', 'Virement employeur', '2026-04-09', '2026-04-09 09:49:00', '2026-04-09 09:49:00', 1, 1),
(34, 99.46, 'DEPENSE', 'Courses drive', '2026-04-13', '2026-04-13 13:19:00', '2026-04-13 13:19:00', 2, 4),
(35, 14.67, 'DEPENSE', 'Mutuelle', '2026-04-23', '2026-04-23 16:29:00', '2026-04-23 16:29:00', 1, 7),
(36, 54.81, 'DEPENSE', 'Cinéma', '2026-04-25', '2026-04-25 20:01:00', '2026-04-25 20:01:00', 1, 6),
(37, 73.56, 'DEPENSE', 'Plein essence', '2026-04-26', '2026-04-26 08:02:00', '2026-04-26 08:02:00', 1, 5),
(38, 35.67, 'DEPENSE', 'Billet de train', '2026-04-27', '2026-04-27 08:45:00', '2026-04-27 09:45:00', 1, 5),
(39, 690.06, 'REVENU', 'Facture client', '2026-05-04', '2026-05-04 16:48:00', '2026-05-04 16:48:00', 1, 2),
(40, 50.92, 'DEPENSE', 'Consultation médecin', '2026-05-10', '2026-05-10 08:47:00', '2026-05-10 09:47:00', 2, 7),
(41, 2152.85, 'REVENU', 'Virement employeur', '2026-05-10', '2026-05-10 09:52:00', '2026-05-10 09:52:00', 1, 1),
(42, 511.28, 'DEPENSE', 'Loyer + charges', '2026-05-14', '2026-05-14 11:16:00', '2026-05-14 11:21:00', 3, 3),
(43, 1804.33, 'REVENU', 'Virement employeur', '2026-05-16', '2026-05-16 08:05:00', '2026-05-17 08:05:00', 3, 1),
(44, 25.83, 'DEPENSE', 'Courses supermarché', '2026-05-17', '2026-05-17 14:55:00', '2026-05-17 14:55:00', 2, 4),
(45, 1861.00, 'REVENU', 'Salaire mensuel', '2026-05-18', '2026-05-18 15:33:00', '2026-05-19 15:33:00', 3, 1),
(46, 11.13, 'DEPENSE', 'Abonnement streaming', '2026-05-19', '2026-05-19 09:46:00', '2026-05-19 09:46:00', 3, 8),
(47, 57.27, 'DEPENSE', 'Marché', '2026-05-21', '2026-05-21 11:17:00', '2026-05-21 11:17:00', 2, 4),
(48, 463.23, 'DEPENSE', 'Loyer + charges', '2026-05-22', '2026-05-22 20:08:00', '2026-05-23 20:08:00', 3, 3),
(49, 19.49, 'DEPENSE', 'Abonnement musique', '2026-05-22', '2026-05-22 17:18:00', '2026-05-22 17:18:00', 3, 8),
(50, 811.22, 'REVENU', 'Mission freelance', '2026-05-23', '2026-05-23 20:29:00', '2026-05-23 21:29:00', 1, 2),
(51, 17.10, 'DEPENSE', 'Abonnement musique', '2026-05-25', '2026-05-25 13:13:00', '2026-05-26 13:13:00', 2, 8),
(52, 8.15, 'DEPENSE', 'Abonnement musique', '2026-05-26', '2026-05-26 19:19:00', '2026-05-26 20:19:00', 1, 8),
(53, 536.59, 'REVENU', 'Vente site web', '2026-05-26', '2026-05-26 17:21:00', '2026-05-26 17:21:00', 1, 2),
(54, 39.42, 'DEPENSE', 'Cinéma', '2026-06-10', '2026-06-10 14:57:00', '2026-06-10 15:57:00', 2, 6),
(55, 16.64, 'DEPENSE', 'Consultation médecin', '2026-06-17', '2026-06-17 13:48:00', '2026-06-17 13:53:00', 2, 7),
(56, 6.58, 'DEPENSE', 'Consultation médecin', '2026-06-22', '2026-06-22 10:31:00', '2026-06-22 10:31:00', 3, 7),
(57, 28.77, 'DEPENSE', 'Billet de train', '2026-06-24', '2026-06-24 16:00:00', '2026-06-24 17:00:00', 2, 5),
(58, 1826.20, 'REVENU', 'Prime', '2026-06-27', '2026-06-27 13:04:00', '2026-06-27 14:04:00', 3, 1),
(59, 1638.89, 'REVENU', 'Virement employeur', '2026-06-30', '2026-06-30 14:34:00', '2026-07-01 14:34:00', 2, 1),
(60, 56.31, 'DEPENSE', 'Marché', '2026-07-06', '2026-07-06 17:20:00', '2026-07-07 17:20:00', 3, 4),
(61, 1401.72, 'REVENU', 'Virement employeur', '2026-07-14', '2026-07-14 12:59:00', '2026-07-14 13:04:00', 1, 1),
(62, 1668.90, 'REVENU', 'Prime', '2026-07-19', '2026-07-19 20:25:00', '2026-07-20 20:25:00', 2, 1),
(63, 56.78, 'DEPENSE', 'Pharmacie', '2026-07-23', '2026-07-23 09:37:00', '2026-07-24 09:37:00', 3, 7),
(64, 51.41, 'DEPENSE', 'Brunch', '2026-07-24', '2026-07-24 13:01:00', '2026-07-24 13:01:00', 2, 10),
(65, 7.40, 'DEPENSE', 'Abonnement musique', '2026-07-26', '2026-07-26 11:37:00', '2026-07-26 12:37:00', 2, 8),
(66, 51.57, 'DEPENSE', 'Carte de transport', '2026-07-27', '2026-07-27 12:18:00', '2026-07-27 12:18:00', 1, 5),
(67, 85.48, 'DEPENSE', 'Marché', '2026-07-27', '2026-07-27 18:37:00', '2026-07-27 18:37:00', 2, 4),
(68, 14.71, 'DEPENSE', 'Abonnement streaming', '2026-07-28', '2026-07-28 14:57:00', '2026-07-28 14:57:00', 3, 8),
(69, 51.62, 'DEPENSE', 'Courses supermarché', '2026-08-04', '2026-08-04 20:36:00', '2026-08-04 20:41:00', 1, 4),
(70, 658.98, 'DEPENSE', 'Loyer + charges', '2026-08-05', '2026-08-05 10:12:00', '2026-08-05 10:12:00', 1, 3),
(71, 20.85, 'DEPENSE', 'Boulangerie', '2026-08-06', '2026-08-06 18:09:00', '2026-08-06 18:09:00', 3, 4),
(72, 52.11, 'DEPENSE', 'Sortie bowling', '2026-08-15', '2026-08-15 16:28:00', '2026-08-15 16:28:00', 3, 6),
(73, 10.18, 'DEPENSE', 'Abonnement streaming', '2026-08-19', '2026-08-19 18:17:00', '2026-08-19 19:17:00', 3, 8),
(74, 42.92, 'DEPENSE', 'Consultation médecin', '2026-08-19', '2026-08-19 12:02:00', '2026-08-19 12:02:00', 1, 7),
(75, 11.05, 'DEPENSE', 'Plein essence', '2026-08-21', '2026-08-21 12:50:00', '2026-08-22 12:50:00', 2, 5),
(76, 460.83, 'REVENU', 'Vente site web', '2026-08-22', '2026-08-22 17:12:00', '2026-08-23 17:12:00', 2, 2),
(77, 1896.93, 'REVENU', 'Prime', '2026-08-23', '2026-08-23 09:04:00', '2026-08-23 10:04:00', 1, 1),
(78, 39.81, 'DEPENSE', 'Jeu vidéo', '2026-08-27', '2026-08-27 16:30:00', '2026-08-28 16:30:00', 2, 6),
(79, 86.34, 'DEPENSE', 'Marché', '2026-08-27', '2026-08-27 10:38:00', '2026-08-27 11:38:00', 3, 4),
(80, 9.86, 'DEPENSE', 'Abonnement téléphone', '2026-08-31', '2026-08-31 20:26:00', '2026-08-31 20:26:00', 1, 8),
(81, 42.54, 'DEPENSE', 'Jouets chat', '2026-09-05', '2026-09-05 17:17:00', '2026-09-05 17:17:00', 3, 11),
(82, 514.27, 'DEPENSE', 'Loyer mensuel', '2026-09-06', '2026-09-06 19:59:00', '2026-09-06 20:59:00', 1, 3),
(83, 40.64, 'DEPENSE', 'Jouets chat', '2026-09-10', '2026-09-10 08:56:00', '2026-09-10 09:01:00', 3, 11),
(84, 26.98, 'DEPENSE', 'Pharmacie', '2026-09-11', '2026-09-11 18:44:00', '2026-09-11 18:44:00', 3, 7),
(85, 529.56, 'DEPENSE', 'Loyer + charges', '2026-09-17', '2026-09-17 09:56:00', '2026-09-17 09:56:00', 1, 3),
(86, 31.29, 'DEPENSE', 'Parking', '2026-09-17', '2026-09-17 13:25:00', '2026-09-18 13:25:00', 1, 5),
(87, 50.60, 'DEPENSE', 'Courses drive', '2026-09-25', '2026-09-25 12:55:00', '2026-09-25 13:55:00', 3, 4),
(88, 1406.26, 'REVENU', 'Prime', '2026-09-28', '2026-09-28 12:59:00', '2026-09-29 12:59:00', 2, 1),
(89, 31.94, 'DEPENSE', 'Brunch', '2026-09-29', '2026-09-29 16:21:00', '2026-09-29 16:21:00', 2, 10),
(90, 863.16, 'REVENU', 'Vente site web', '2026-10-02', '2026-10-02 10:12:00', '2026-10-02 10:12:00', 2, 2),
(91, 71.66, 'DEPENSE', 'Sortie bowling', '2026-10-14', '2026-10-14 17:47:00', '2026-10-14 17:47:00', 1, 6),
(92, 57.79, 'DEPENSE', 'Carte de transport', '2026-10-19', '2026-10-19 20:13:00', '2026-10-20 20:13:00', 2, 5),
(93, 738.76, 'DEPENSE', 'Loyer + charges', '2026-10-25', '2026-10-25 08:06:00', '2026-10-25 09:06:00', 2, 3),
(94, 615.76, 'DEPENSE', 'Loyer + charges', '2026-10-26', '2026-10-26 10:02:00', '2026-10-26 10:02:00', 1, 3),
(95, 72.85, 'DEPENSE', 'Vétérinaire', '2026-11-05', '2026-11-05 11:17:00', '2026-11-05 11:22:00', 3, 11),
(96, 26.03, 'DEPENSE', 'Cinéma', '2026-11-06', '2026-11-06 11:43:00', '2026-11-06 12:43:00', 3, 6),
(97, 1465.59, 'REVENU', 'Prime', '2026-11-14', '2026-11-14 17:36:00', '2026-11-14 18:36:00', 3, 1),
(98, 1521.91, 'REVENU', 'Salaire mensuel', '2026-11-15', '2026-11-15 15:42:00', '2026-11-15 15:42:00', 1, 1),
(99, 11.00, 'DEPENSE', 'Abonnement téléphone', '2026-11-27', '2026-11-27 20:59:00', '2026-11-27 20:59:00', 3, 8),
(100, 19.24, 'DEPENSE', 'Abonnement téléphone', '2026-11-27', '2026-11-27 20:01:00', '2026-11-27 20:01:00', 3, 8);

-- --------------------------------------------------------

--
-- Structure de la table `utilisateur`
--

CREATE TABLE `utilisateur` (
  `id_utilisateur` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(100) NOT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `utilisateur`
--

INSERT INTO `utilisateur` (`id_utilisateur`, `email`, `password_hash`, `created_at`) VALUES
(1, 'romain.test@example.com', '$2y$10$odJFCrnl2edlBDdz1C5Jau2RJtBRnlWmTSHf6pWkLUyifDLkDmWJ6', '2026-01-05 09:00:00'),
(2, 'lucie.martin@example.com', '$2y$10$UuVTAIjvFu7WICPhDeOZIiBOB/Y6sHrFH2ZUCr/lgotu2iXW7GboI', '2026-01-12 18:30:00'),
(3, 'theo.durand@example.com', '$2y$10$RoL3u6aHwnMztVuaP.coUNEhEkk.iqq8vH2BzNZV45pFCiRcDCajh', '2026-02-03 14:15:00');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `audit_transaction`
--
ALTER TABLE `audit_transaction`
  ADD PRIMARY KEY (`audit_transaction_id`);

--
-- Index pour la table `budget`
--
ALTER TABLE `budget`
  ADD PRIMARY KEY (`id_budget`),
  ADD KEY `fk_budget_utilisateur` (`id_utilisateur`),
  ADD KEY `fk_budget_categorie` (`id_categorie`);

--
-- Index pour la table `categorie`
--
ALTER TABLE `categorie`
  ADD PRIMARY KEY (`id_categorie`),
  ADD KEY `fk_categorie_utilisateur` (`id_utilisateur`);

--
-- Index pour la table `historique_imports`
--
ALTER TABLE `historique_imports`
  ADD PRIMARY KEY (`id_historique_imports`);

--
-- Index pour la table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id_transactions`),
  ADD KEY `fk_transactions_utilisateur` (`id_utilisateur`),
  ADD KEY `fk_transactions_categorie` (`id_categorie`);

--
-- Index pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  ADD PRIMARY KEY (`id_utilisateur`),
  ADD UNIQUE KEY `uq_utilisateur_email` (`email`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `audit_transaction`
--
ALTER TABLE `audit_transaction`
  MODIFY `audit_transaction_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT pour la table `budget`
--
ALTER TABLE `budget`
  MODIFY `id_budget` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `categorie`
--
ALTER TABLE `categorie`
  MODIFY `id_categorie` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT pour la table `historique_imports`
--
ALTER TABLE `historique_imports`
  MODIFY `id_historique_imports` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id_transactions` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  MODIFY `id_utilisateur` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `budget`
--
ALTER TABLE `budget`
  ADD CONSTRAINT `fk_budget_categorie` FOREIGN KEY (`id_categorie`) REFERENCES `categorie` (`id_categorie`),
  ADD CONSTRAINT `fk_budget_utilisateur` FOREIGN KEY (`id_utilisateur`) REFERENCES `utilisateur` (`id_utilisateur`);

--
-- Contraintes pour la table `categorie`
--
ALTER TABLE `categorie`
  ADD CONSTRAINT `fk_categorie_utilisateur` FOREIGN KEY (`id_utilisateur`) REFERENCES `utilisateur` (`id_utilisateur`);

--
-- Contraintes pour la table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `fk_transactions_categorie` FOREIGN KEY (`id_categorie`) REFERENCES `categorie` (`id_categorie`),
  ADD CONSTRAINT `fk_transactions_utilisateur` FOREIGN KEY (`id_utilisateur`) REFERENCES `utilisateur` (`id_utilisateur`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
