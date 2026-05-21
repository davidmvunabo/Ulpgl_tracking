-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : jeu. 21 mai 2026 à 11:06
-- Version du serveur : 10.4.28-MariaDB
-- Version de PHP : 8.0.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `ulpgl_document_tracking`
--

-- --------------------------------------------------------

--
-- Structure de la table `annees_academiques`
--

CREATE TABLE `annees_academiques` (
  `id` int(11) NOT NULL,
  `code` varchar(20) NOT NULL,
  `libelle` varchar(100) NOT NULL,
  `date_debut` date NOT NULL,
  `date_fin` date NOT NULL,
  `est_active` tinyint(1) DEFAULT 0,
  `date_creation` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `annees_academiques`
--

INSERT INTO `annees_academiques` (`id`, `code`, `libelle`, `date_debut`, `date_fin`, `est_active`, `date_creation`) VALUES
(1, '2023-2024', 'Année académique 2023-2024', '2023-10-01', '2024-07-31', 0, '2026-03-16 14:02:33'),
(2, '2024-2025', 'Année académique 2024-2025', '2024-10-01', '2025-07-31', 1, '2026-03-16 14:02:33'),
(3, '2025-2026', 'Année académique 2025-2026', '2025-10-01', '2026-07-31', 0, '2026-03-16 14:02:33');

-- --------------------------------------------------------

--
-- Structure de la table `demandes`
--

CREATE TABLE `demandes` (
  `id` int(11) NOT NULL,
  `reference` varchar(50) NOT NULL,
  `etudiant_id` int(11) NOT NULL,
  `type_document` enum('releve_notes','attestation','diplome','autres') DEFAULT 'releve_notes',
  `description` text NOT NULL,
  `statut` enum('en_attente_saf','en_attente_comptable','en_attente_bibliotheque','en_attente_scolarite','en_attente_doyen','en_attente_sga','valide','rejete','finalise') DEFAULT 'en_attente_saf',
  `commentaire` text DEFAULT NULL,
  `priorite` enum('basse','normale','haute','urgente') DEFAULT 'normale',
  `annee_academique_id` int(11) DEFAULT NULL,
  `date_traitement_prevu` date DEFAULT NULL,
  `temps_traitement` int(11) DEFAULT NULL,
  `date_soumission` timestamp NOT NULL DEFAULT current_timestamp(),
  `date_mise_a_jour` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `promotion` varchar(50) NOT NULL,
  `filiere` varchar(100) NOT NULL,
  `faculte` varchar(100) NOT NULL,
  `preuve_fichier` varchar(500) DEFAULT NULL COMMENT 'Chemin du fichier de preuve joint par l''étudiant',
  `preuve_nom_fichier` varchar(255) DEFAULT NULL COMMENT 'Nom original du fichier de preuve',
  `preuve_type_fichier` varchar(50) DEFAULT NULL COMMENT 'Type MIME du fichier de preuve',
  `preuve_taille` int(11) DEFAULT NULL COMMENT 'Taille du fichier de preuve en octets',
  `preuve_date_upload` timestamp NULL DEFAULT NULL COMMENT 'Date d''upload du fichier de preuve'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `demandes`
--

INSERT INTO `demandes` (`id`, `reference`, `etudiant_id`, `type_document`, `description`, `statut`, `commentaire`, `priorite`, `annee_academique_id`, `date_traitement_prevu`, `temps_traitement`, `date_soumission`, `date_mise_a_jour`, `promotion`, `filiere`, `faculte`, `preuve_fichier`, `preuve_nom_fichier`, `preuve_type_fichier`, `preuve_taille`, `preuve_date_upload`) VALUES
(1, 'DEM-2024-001', 2, 'releve_notes', 'Demande de relevé de notes pour le premier semestre 2023-2024', 'en_attente_saf', NULL, 'normale', 1, NULL, NULL, '2026-03-11 14:02:33', '2026-03-16 14:02:33', '', '', '', NULL, NULL, NULL, NULL, NULL),
(2, 'DEM-2024-002', 3, 'releve_notes', 'Besoin du relevé de notes pour inscription master', 'en_attente_comptable', NULL, 'haute', 1, NULL, NULL, '2026-03-13 14:02:33', '2026-03-16 14:02:33', '', '', '', NULL, NULL, NULL, NULL, NULL),
(3, 'DEM-2024-003', 4, 'releve_notes', 'Relevé de notes pour dossier de bourse', 'en_attente_sga', '', 'urgente', 2, NULL, NULL, '2026-03-14 14:02:33', '2026-03-16 16:27:58', '', '', '', NULL, NULL, NULL, NULL, NULL),
(4, 'DEM-2024-004', 2, 'releve_notes', 'Demande de relevé pour année complète', 'finalise', NULL, 'normale', 2, NULL, NULL, '2026-03-06 14:02:33', '2026-03-16 14:02:33', '', '', '', NULL, NULL, NULL, NULL, NULL),
(5, 'DEM-2024-005', 3, 'releve_notes', 'Relevé de notes pour attestation de réussite', 'rejete', NULL, 'basse', 2, NULL, NULL, '2026-03-09 14:02:33', '2026-03-16 14:02:33', '', '', '', NULL, NULL, NULL, NULL, NULL),
(6, 'DEM-20260316-69b8132b7ba75', 2, 'releve_notes', 'Test de demande pour vérifier la persistance des données', 'rejete', 'mauvais', 'normale', NULL, NULL, NULL, '2026-03-16 14:26:51', '2026-03-30 16:24:06', '', '', '', NULL, NULL, NULL, NULL, NULL),
(7, 'DEM-20260316-69b816c2b186b', 1, 'releve_notes', 'Demande de relevé de notes pour l\'inscription en master (test suivi données)', 'rejete', '', 'normale', NULL, NULL, NULL, '2026-03-16 14:42:10', '2026-03-30 16:22:52', '', '', '', NULL, NULL, NULL, NULL, NULL),
(8, 'DEM-20260316-69b8170ba2501', 1, 'releve_notes', 'Demande de relevé de notes pour l\'inscription en master (test suivi données)', 'en_attente_comptable', '', 'normale', NULL, NULL, NULL, '2026-03-16 14:43:23', '2026-03-17 22:11:51', '', '', '', NULL, NULL, NULL, NULL, NULL),
(9, 'DEM-20260316-69b8179ac8edd', 1, 'releve_notes', 'Demande de relevé de notes pour l\'inscription en master (test suivi données)', 'en_attente_comptable', 'ok', 'normale', NULL, NULL, NULL, '2026-03-16 14:45:46', '2026-03-16 21:22:33', '', '', '', NULL, NULL, NULL, NULL, NULL),
(10, 'DEM-20260316-69b81f3563b9f', 2, 'releve_notes', 'Comptes ', 'finalise', 'Document finalisé et signé', 'normale', NULL, NULL, NULL, '2026-03-16 15:18:13', '2026-03-16 16:01:19', '', '', '', NULL, NULL, NULL, NULL, NULL),
(11, 'DEM-20260316-69b8731a014a4', 2, 'releve_notes', 'compteur', 'finalise', 'Document finalisé et signé', 'normale', NULL, NULL, NULL, '2026-03-16 21:16:10', '2026-03-16 21:34:26', '', '', '', NULL, NULL, NULL, NULL, NULL),
(12, 'DEM-20260316-69b877bc2e4cd', 2, 'releve_notes', 'TOUT VENT\r\n', 'finalise', 'Document finalisé et signé', 'normale', NULL, NULL, NULL, '2026-03-16 21:35:56', '2026-03-16 21:40:37', '', '', '', NULL, NULL, NULL, NULL, NULL),
(13, 'DEM-20260316-69b87b0ac3153', 2, 'releve_notes', ' pugp', 'finalise', '', 'normale', NULL, NULL, NULL, '2026-03-16 21:50:02', '2026-03-16 21:53:26', '', '', '', NULL, NULL, NULL, NULL, NULL),
(14, 'DEM-20260316-69b8848bb235a', 2, 'releve_notes', 'nn', 'finalise', '', 'normale', NULL, NULL, NULL, '2026-03-16 22:30:35', '2026-03-16 23:46:30', '', '', '', NULL, NULL, NULL, NULL, NULL),
(15, 'DEM-20260317-69b89cd8028da', 2, 'releve_notes', 'jl', 'finalise', 'Document finalisé et signé', 'normale', NULL, NULL, NULL, '2026-03-17 00:14:16', '2026-03-17 00:19:05', '', '', '', NULL, NULL, NULL, NULL, NULL),
(16, 'DEM-20260317-69b95e027f731', 2, 'releve_notes', 'je souhaites retirer mon relever de coté du premier semestre en L1 info', 'finalise', 'Document finalisé et signé', 'normale', NULL, NULL, NULL, '2026-03-17 13:58:26', '2026-03-17 14:09:15', '', '', '', NULL, NULL, NULL, NULL, NULL),
(17, 'DEM-20260317-69b9d371e2553', 2, 'releve_notes', 'Cette demande est instruite dans le cas où', 'finalise', 'Document finalisé et signé', 'normale', NULL, NULL, NULL, '2026-03-17 22:19:29', '2026-03-17 22:24:08', 'Licence 3', 'Genie Informatique', 'Faculté des Sciences', NULL, NULL, NULL, NULL, NULL),
(18, 'DEM-20260330-69ca9ba70c522', 2, 'releve_notes', 'je veux demander une lllnùoin ion àçje c', 'rejete', 'perimé', 'normale', NULL, NULL, NULL, '2026-03-30 15:49:59', '2026-03-30 22:14:21', 'Licence 2', 'Genie Informatique', 'Faculté des Sciences', 'uploads/preuves/preueve_2_1774885799.jpeg', 'WhatsApp Image 2026-03-19 at 08.30.10.jpeg', 'image/jpeg', 91061, '2026-03-30 15:49:59'),
(19, 'DEM-20260331-69caf64095a50', 2, 'releve_notes', 'OI POI3', 'finalise', 'Document finalisé et signé', 'normale', NULL, NULL, NULL, '2026-03-30 22:16:32', '2026-03-30 22:21:41', 'Licence 0', 'Preparatoire', 'Faculté des Sciences', 'uploads/preuves/preueve_2_1774908992.pdf', 'facturier.pdf', 'application/pdf', 1921643, '2026-03-30 22:16:32'),
(20, 'DEM-20260403-69cfc151a93ba', 2, 'releve_notes', 'bbbbbb', 'en_attente_saf', NULL, 'normale', NULL, NULL, NULL, '2026-04-03 13:32:01', '2026-04-03 13:32:01', 'Licence 2', 'Genie Informatique', 'Faculté des Sciences', NULL, NULL, NULL, NULL, '2026-04-03 13:32:01'),
(21, 'DEM-20260403-69d0278fcdba9', 2, 'releve_notes', 'nous voulons imprimer un relevé de bordereau de relever pour la l3 Génie informatique', 'en_attente_saf', NULL, 'normale', NULL, NULL, NULL, '2026-04-03 20:48:15', '2026-04-03 20:48:15', 'Licence 0', 'Preparatoire', 'Faculté des Sciences', 'uploads/preuves/preueve_2_1775249295.pdf', 'Rapport_Financier_2026-03-08 (1).pdf', 'application/pdf', 7231, '2026-04-03 20:48:15'),
(22, 'DEM-20260403-69d0293728303', 16, 'releve_notes', 'Nous voulons solliciter le relevé de coté pour l\'année academique 2024-2025 en G0', 'en_attente_saf', NULL, 'normale', NULL, NULL, NULL, '2026-04-03 20:55:19', '2026-04-03 20:55:19', 'Licence 0', 'Preparatoire', 'Faculté des Sciences', 'uploads/preuves/preueve_16_1775249719.pdf', 'Rapport_Financier_2026-03-08 (1).pdf', 'application/pdf', 7231, '2026-04-03 20:55:19'),
(23, 'DEM-20260403-69d02a1700264', 16, 'releve_notes', 'jbo igou oihi', 'en_attente_doyen', '', 'normale', NULL, NULL, NULL, '2026-04-03 20:59:03', '2026-04-03 21:05:59', 'Licence 0', 'Preparatoire', 'Faculté des Sciences', 'uploads/preuves/preueve_16_1775249942.pdf', 'recu_UPAY20260B025E.pdf', 'application/pdf', 3782, '2026-04-03 20:59:03'),
(24, 'DEM-20260403-69d02c0817854', 16, 'releve_notes', 'JOU OUEOIU', 'finalise', 'Document finalisé et signé', 'normale', NULL, NULL, NULL, '2026-04-03 21:07:20', '2026-04-03 21:17:44', 'Licence 0', 'Preparatoire', 'Faculté des Sciences', 'uploads/preuves/preueve_16_1775250440.pdf', 'Proposition budget defense david.pdf', 'application/pdf', 503894, '2026-04-03 21:07:20');

-- --------------------------------------------------------

--
-- Structure de la table `documents`
--

CREATE TABLE `documents` (
  `id` int(11) NOT NULL,
  `demande_id` int(11) NOT NULL,
  `nom_fichier` varchar(255) NOT NULL,
  `chemin_fichier` varchar(500) NOT NULL,
  `type_fichier` varchar(50) DEFAULT NULL,
  `taille` int(11) DEFAULT NULL,
  `hash_document` varchar(64) DEFAULT NULL,
  `signature_doyen` tinyint(1) DEFAULT 0,
  `signature_sga` tinyint(1) DEFAULT 0,
  `date_signature_doyen` datetime DEFAULT NULL,
  `date_signature_sga` datetime DEFAULT NULL,
  `empreinte_signature` text DEFAULT NULL,
  `date_upload` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `documents`
--

INSERT INTO `documents` (`id`, `demande_id`, `nom_fichier`, `chemin_fichier`, `type_fichier`, `taille`, `hash_document`, `signature_doyen`, `signature_sga`, `date_signature_doyen`, `date_signature_sga`, `empreinte_signature`, `date_upload`) VALUES
(1, 10, 'Proposition budget defense david.pdf', 'uploads/releves/releve_10_69b827dd7b646_signe_doyen_signe_sga.pdf', 'releve_notes', NULL, NULL, 1, 1, '2026-03-16 17:59:33', '2026-03-16 18:00:49', NULL, '2026-03-16 15:55:09'),
(2, 11, 'Rapport_Financier_2026-03-08.pdf', 'uploads/releves/releve_11_69b87521a4e0e_signe_doyen_signe_sga.pdf', 'releve_notes', NULL, NULL, 1, 1, '2026-03-16 23:33:09', '2026-03-16 23:33:51', NULL, '2026-03-16 21:24:49'),
(3, 12, 'anneisabelle (2).pdf', 'uploads/releves/releve_12_69b87855adf09_signe_doyen_signe_sga.pdf', 'releve_notes', NULL, NULL, 1, 1, '2026-03-16 23:39:09', '2026-03-16 23:40:03', NULL, '2026-03-16 21:38:29'),
(4, 13, 'Rapport_Financier_2026-02-09.pdf', 'uploads/releves/releve_13_69b87b8ec8928_signe_doyen.pdf', 'releve_notes', NULL, NULL, 1, 0, '2026-03-16 23:52:45', NULL, NULL, '2026-03-16 21:52:14'),
(5, 14, 'Rapport_Financier_2026-02-24.pdf', 'uploads/releves/releve_14_69b88537b8e0f_signe_sga.pdf', 'releve_notes', NULL, NULL, 1, 1, '2026-03-17 01:37:38', '2026-03-17 01:46:30', NULL, '2026-03-16 22:33:27'),
(6, 15, 'Rapport_Financier_2026-02-24.pdf', 'uploads/releves/releve_15_69b89d86a4b1c_signe_sga.pdf', 'releve_notes', NULL, NULL, 1, 1, '2026-03-17 02:17:35', '2026-03-17 02:18:24', NULL, '2026-03-17 00:17:10'),
(7, 16, 'recu_UPAY2026299F6F.pdf', 'uploads/releves/releve_16_69b9603daf1e0_signe_sga.pdf', 'releve_notes', NULL, NULL, 1, 1, '2026-03-17 16:08:21', '2026-03-17 16:09:15', NULL, '2026-03-17 14:07:57'),
(8, 17, 'recu_UPAY20264F701A.pdf', 'uploads/releves/releve_17_69b9d41e1f813_signe_sga.pdf', 'releve_notes', NULL, NULL, 1, 1, '2026-03-18 00:23:02', '2026-03-18 00:23:36', NULL, '2026-03-17 22:22:22'),
(9, 18, 'page.pdf', 'uploads/releves/releve_18_69caf45f2a4ba.pdf', 'releve_notes', NULL, NULL, 0, 0, NULL, NULL, NULL, '2026-03-30 22:08:31'),
(10, 19, 'Rapport_Financier_2026-02-24.pdf', 'uploads/releves/releve_19_69caf6dda966d_signe_sga.pdf', 'releve_notes', NULL, NULL, 1, 1, '2026-03-31 00:20:34', '2026-03-31 00:21:41', NULL, '2026-03-30 22:19:09'),
(11, 23, 'Rapport_Financier_2026-03-08.pdf', 'uploads/releves/releve_23_69d02bb788ca4.pdf', 'releve_notes', NULL, NULL, 0, 0, NULL, NULL, NULL, '2026-04-03 21:05:59'),
(12, 24, 'Rapport_Financier_2026-01-22.pdf', 'uploads/releves/releve_24_69d02db5a0ed5_signe_sga.pdf', 'releve_notes', NULL, NULL, 1, 1, '2026-04-03 23:15:12', '2026-04-03 23:16:16', NULL, '2026-04-03 21:14:29');

-- --------------------------------------------------------

--
-- Structure de la table `documents_honoraires`
--

CREATE TABLE `documents_honoraires` (
  `id` int(11) NOT NULL,
  `dossier_id` int(11) NOT NULL,
  `nom_fichier` varchar(255) NOT NULL,
  `chemin_fichier` varchar(500) NOT NULL,
  `type_fichier` varchar(50) DEFAULT NULL,
  `taille` int(11) DEFAULT NULL,
  `date_upload` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `documents_honoraires`
--

INSERT INTO `documents_honoraires` (`id`, `dossier_id`, `nom_fichier`, `chemin_fichier`, `type_fichier`, `taille`, `date_upload`) VALUES
(1, 8, 'Rapport_Financier_2026-02-24 (1).pdf', 'uploads/honoraires/honoraire_8_69b959c127bd0.pdf', 'application/pdf', 6836, '2026-03-17 13:40:17'),
(2, 9, 'recu_UPAY2026299F6F (1).pdf', 'uploads/honoraires/honoraire_9_69b961079b825.pdf', 'application/pdf', 6289, '2026-03-17 14:11:19'),
(3, 10, 'page.jpg', 'uploads/honoraires/honoraire_10_69c05d0900cfe.jpg', 'image/jpeg', 1963624, '2026-03-22 21:20:09'),
(4, 11, 'page.pdf', 'uploads/honoraires/honoraire_11_69caf826a0321.pdf', 'application/pdf', 2999769, '2026-03-30 22:24:38'),
(5, 12, 'Rapport_Financier_2026-01-22 (2).pdf', 'uploads/honoraires/honoraire_12_69d03047cc0df.pdf', 'application/pdf', 6833, '2026-04-03 21:25:27'),
(6, 13, 'Rapport_Financier_2026-01-22 (2).pdf', 'uploads/honoraires/honoraire_13_69d030ff2a3a2.pdf', 'application/pdf', 6833, '2026-04-03 21:28:31');

-- --------------------------------------------------------

--
-- Structure de la table `dossiers_honoraires`
--

CREATE TABLE `dossiers_honoraires` (
  `id` int(11) NOT NULL,
  `reference` varchar(50) NOT NULL,
  `enseignant_id` int(11) NOT NULL,
  `unite_enseignement` varchar(200) NOT NULL,
  `prix_horaire` decimal(10,2) NOT NULL,
  `nombre_heures` int(11) NOT NULL,
  `prix_total` decimal(10,2) NOT NULL,
  `description` text DEFAULT NULL,
  `statut` enum('brouillon','en_attente_doyen','en_attente_sga','en_attente_ab','en_attente_recteur','en_attente_comptable','valide','rejete','paye') DEFAULT 'brouillon',
  `commentaire` text DEFAULT NULL,
  `cree_par` int(11) NOT NULL,
  `date_creation` timestamp NOT NULL DEFAULT current_timestamp(),
  `date_mise_a_jour` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `dossiers_honoraires`
--

INSERT INTO `dossiers_honoraires` (`id`, `reference`, `enseignant_id`, `unite_enseignement`, `prix_horaire`, `nombre_heures`, `prix_total`, `description`, `statut`, `commentaire`, `cree_par`, `date_creation`, `date_mise_a_jour`) VALUES
(1, 'HON-2024-001', 1, 'Mathématiques L1', 5000.00, 30, 150000.00, NULL, 'paye', NULL, 5, '2026-03-01 14:02:33', '2026-03-16 14:02:33'),
(2, 'HON-2024-002', 2, 'Physique L2', 5500.00, 25, 137500.00, NULL, 'paye', NULL, 5, '2026-03-06 14:02:33', '2026-03-16 14:06:09'),
(3, 'HON-2024-003', 3, 'Programmation L3', 6000.00, 40, 240000.00, NULL, 'en_attente_ab', '', 6, '2026-03-11 14:02:33', '2026-04-04 12:25:28'),
(4, 'HON-2024-004', 4, 'Chimie L1', 5200.00, 35, 182000.00, NULL, 'en_attente_doyen', NULL, 5, '2026-03-13 14:02:33', '2026-03-16 14:02:33'),
(5, 'HON-2024-005', 5, 'Biologie L2', 5800.00, 30, 174000.00, NULL, 'brouillon', NULL, 6, '2026-03-15 14:02:33', '2026-03-16 14:02:33'),
(6, 'HON-20260316-69B813362D5FF', 6, 'Test de création de dossier honoraire', 5000.00, 20, 100000.00, 'Test de dossier honoraire pour vérifier la persistance des données', 'paye', '', 5, '2026-03-16 14:27:02', '2026-04-03 21:36:13'),
(7, 'HON-20260316-69B817A436A9E', 7, 'Gestion de projets', 5000.00, 20, 100000.00, 'Dossier honoraire pour le cours de gestion de projets (test suivi données)', 'en_attente_comptable', '', 1, '2026-03-16 14:45:56', '2026-03-17 22:13:14'),
(8, 'HON-20260317-69B959C125F90', 18, 'TECHNO WEB', 14000.00, 45, 630000.00, 'BIEN  NITE', 'paye', '', 5, '2026-03-17 13:40:17', '2026-03-17 13:42:17'),
(9, 'HON-20260317-69B961079A391', 19, 'TECHNO WEB', 100.00, 45, 4500.00, 'BIP IEU UGORI', 'paye', '', 5, '2026-03-17 14:11:19', '2026-03-17 14:14:26'),
(10, 'HON-20260322-69C05D08F1D3A', 18, 'IKHJ', 1000.00, 455, 455000.00, 'JLJU', 'paye', 'OK', 5, '2026-03-22 21:20:08', '2026-03-22 21:31:31'),
(11, 'HON-20260331-69CAF8269D3EC', 18, 'IKHJ', 1000.00, 455, 455000.00, 'OIHOIPI', 'paye', '', 5, '2026-03-30 22:24:38', '2026-03-30 22:29:14'),
(12, 'HON-20260403-69D03047CA799', 18, 'BASE DE DONNE', 10097.00, 45, 454365.00, 'UGOU FOFY', 'en_attente_doyen', NULL, 5, '2026-04-03 21:25:27', '2026-04-03 21:25:27'),
(13, 'HON-20260403-69D030FF29F97', 18, 'BASE DE DONNE', 10097.00, 45, 454365.00, 'GO UGPOU', 'en_attente_doyen', NULL, 5, '2026-04-03 21:28:31', '2026-04-03 21:28:31');

-- --------------------------------------------------------

--
-- Structure de la table `email_logs`
--

CREATE TABLE `email_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `subject` varchar(255) NOT NULL,
  `recipient_email` varchar(100) NOT NULL,
  `sent_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('sent','failed') DEFAULT 'sent',
  `error_message` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `email_logs`
--

INSERT INTO `email_logs` (`id`, `user_id`, `subject`, `recipient_email`, `sent_at`, `status`, `error_message`) VALUES
(1, 1, 'Demande #DEM-20260316-69b8179ac8edd - Progression', 'admin@ulpgl.cd', '2026-03-16 21:22:37', 'sent', NULL),
(2, 7, 'Nouvelle demande en attente', 'marie.kabwe@ulpgl.cd', '2026-03-16 21:22:41', 'sent', NULL),
(3, 8, 'Nouvelle demande en attente', 'joseph.tshimanga@ulpgl.cd', '2026-03-16 21:22:44', 'sent', NULL),
(4, 2, 'Demande #DEM-20260316-69b8731a014a4 - Progression', 'davidmvunabo470@gmail.com', '2026-03-16 21:23:28', 'sent', NULL),
(5, 9, 'Nouvelle demande en attente', 'paul.lubaki@ulpgl.cd', '2026-03-16 21:23:32', 'sent', NULL),
(6, 2, 'Demande #DEM-20260316-69b8731a014a4 - Progression', 'davidmvunabo470@gmail.com', '2026-03-16 21:24:10', 'sent', NULL),
(7, 10, 'Nouvelle demande en attente', 'anne.tshibangu@ulpgl.cd', '2026-03-16 21:24:13', 'sent', NULL),
(8, 2, 'Demande #DEM-20260316-69b8731a014a4 - Document signé par le doyen', 'davidmvunabo470@gmail.com', '2026-03-16 21:33:13', 'sent', NULL),
(9, 12, 'Document à signer - Demande #DEM-20260316-69b8731a014a4', 'joseph.mukendi@ulpgl.cd', '2026-03-16 21:33:17', 'sent', NULL),
(10, 2, 'Demande #DEM-20260316-69b8731a014a4 - Document finalisé', 'davidmvunabo470@gmail.com', '2026-03-16 21:33:55', 'sent', NULL),
(11, 5, 'Mise à jour demande #DEM-20260316-69b8731a014a4', 'pierre.mbaki@ulpgl.cd', '2026-03-16 21:33:59', 'sent', NULL),
(12, 6, 'Mise à jour demande #DEM-20260316-69b8731a014a4', 'jeanne.lubala@ulpgl.cd', '2026-03-16 21:34:03', 'sent', NULL),
(13, 7, 'Mise à jour demande #DEM-20260316-69b8731a014a4', 'marie.kabwe@ulpgl.cd', '2026-03-16 21:34:06', 'sent', NULL),
(14, 8, 'Mise à jour demande #DEM-20260316-69b8731a014a4', 'joseph.tshimanga@ulpgl.cd', '2026-03-16 21:34:10', 'sent', NULL),
(15, 9, 'Mise à jour demande #DEM-20260316-69b8731a014a4', 'paul.lubaki@ulpgl.cd', '2026-03-16 21:34:15', 'sent', NULL),
(16, 10, 'Mise à jour demande #DEM-20260316-69b8731a014a4', 'anne.tshibangu@ulpgl.cd', '2026-03-16 21:34:18', 'sent', NULL),
(17, 11, 'Mise à jour demande #DEM-20260316-69b8731a014a4', 'jp.kalonji@ulpgl.cd', '2026-03-16 21:34:22', 'sent', NULL),
(18, 12, 'Mise à jour demande #DEM-20260316-69b8731a014a4', 'joseph.mukendi@ulpgl.cd', '2026-03-16 21:34:26', 'sent', NULL),
(19, 2, 'Demande #DEM-20260316-69b8731a014a4 - Rejetée', 'davidmvunabo470@gmail.com', '2026-03-16 21:34:29', 'sent', NULL),
(20, 2, 'Demande créée avec succès', 'davidmvunabo470@gmail.com', '2026-03-16 21:35:59', 'sent', NULL),
(21, 5, 'Nouvelle demande à traiter', 'pierre.mbaki@ulpgl.cd', '2026-03-16 21:36:03', 'sent', NULL),
(22, 6, 'Nouvelle demande à traiter', 'jeanne.lubala@ulpgl.cd', '2026-03-16 21:36:07', 'sent', NULL),
(23, 2, 'Demande #DEM-20260316-69b877bc2e4cd - Progression', 'davidmvunabo470@gmail.com', '2026-03-16 21:36:29', 'sent', NULL),
(24, 7, 'Nouvelle demande en attente', 'marie.kabwe@ulpgl.cd', '2026-03-16 21:36:33', 'sent', NULL),
(25, 8, 'Nouvelle demande en attente', 'joseph.tshimanga@ulpgl.cd', '2026-03-16 21:36:37', 'sent', NULL),
(26, 2, 'Demande #DEM-20260316-69b877bc2e4cd - Progression', 'davidmvunabo470@gmail.com', '2026-03-16 21:37:14', 'sent', NULL),
(27, 9, 'Nouvelle demande en attente', 'paul.lubaki@ulpgl.cd', '2026-03-16 21:37:18', 'sent', NULL),
(28, 2, 'Demande #DEM-20260316-69b877bc2e4cd - Progression', 'davidmvunabo470@gmail.com', '2026-03-16 21:37:39', 'sent', NULL),
(29, 10, 'Nouvelle demande en attente', 'anne.tshibangu@ulpgl.cd', '2026-03-16 21:37:42', 'sent', NULL),
(30, 2, 'Demande #DEM-20260316-69b877bc2e4cd - Document signé par le doyen', 'davidmvunabo470@gmail.com', '2026-03-16 21:39:12', 'sent', NULL),
(31, 12, 'Document à signer - Demande #DEM-20260316-69b877bc2e4cd', 'joseph.mukendi@ulpgl.cd', '2026-03-16 21:39:17', 'sent', NULL),
(32, 2, 'Demande #DEM-20260316-69b877bc2e4cd - Document finalisé', 'davidmvunabo470@gmail.com', '2026-03-16 21:40:07', 'sent', NULL),
(33, 5, 'Mise à jour demande #DEM-20260316-69b877bc2e4cd', 'pierre.mbaki@ulpgl.cd', '2026-03-16 21:40:11', 'sent', NULL),
(34, 6, 'Mise à jour demande #DEM-20260316-69b877bc2e4cd', 'jeanne.lubala@ulpgl.cd', '2026-03-16 21:40:14', 'sent', NULL),
(35, 7, 'Mise à jour demande #DEM-20260316-69b877bc2e4cd', 'marie.kabwe@ulpgl.cd', '2026-03-16 21:40:18', 'sent', NULL),
(36, 8, 'Mise à jour demande #DEM-20260316-69b877bc2e4cd', 'joseph.tshimanga@ulpgl.cd', '2026-03-16 21:40:22', 'sent', NULL),
(37, 9, 'Mise à jour demande #DEM-20260316-69b877bc2e4cd', 'paul.lubaki@ulpgl.cd', '2026-03-16 21:40:25', 'sent', NULL),
(38, 10, 'Mise à jour demande #DEM-20260316-69b877bc2e4cd', 'anne.tshibangu@ulpgl.cd', '2026-03-16 21:40:30', 'sent', NULL),
(39, 11, 'Mise à jour demande #DEM-20260316-69b877bc2e4cd', 'jp.kalonji@ulpgl.cd', '2026-03-16 21:40:33', 'sent', NULL),
(40, 12, 'Mise à jour demande #DEM-20260316-69b877bc2e4cd', 'joseph.mukendi@ulpgl.cd', '2026-03-16 21:40:37', 'sent', NULL),
(41, 2, 'Demande #DEM-20260316-69b877bc2e4cd - Rejetée', 'davidmvunabo470@gmail.com', '2026-03-16 21:40:42', 'sent', NULL),
(42, 2, 'Demande créée avec succès', 'davidmvunabo470@gmail.com', '2026-03-16 21:50:06', 'sent', NULL),
(43, 5, 'Nouvelle demande à traiter', 'pierre.mbaki@ulpgl.cd', '2026-03-16 21:50:10', 'sent', NULL),
(44, 6, 'Nouvelle demande à traiter', 'jeanne.lubala@ulpgl.cd', '2026-03-16 21:50:13', 'sent', NULL),
(45, 2, 'Demande #DEM-20260316-69b87b0ac3153 - Progression', 'davidmvunabo470@gmail.com', '2026-03-16 21:50:36', 'sent', NULL),
(46, 7, 'Nouvelle demande en attente', 'marie.kabwe@ulpgl.cd', '2026-03-16 21:50:39', 'sent', NULL),
(47, 8, 'Nouvelle demande en attente', 'joseph.tshimanga@ulpgl.cd', '2026-03-16 21:50:43', 'sent', NULL),
(48, 2, 'Demande #DEM-20260316-69b87b0ac3153 - Progression', 'davidmvunabo470@gmail.com', '2026-03-16 21:50:58', 'sent', NULL),
(49, 9, 'Nouvelle demande en attente', 'paul.lubaki@ulpgl.cd', '2026-03-16 21:51:02', 'sent', NULL),
(50, 2, 'Demande #DEM-20260316-69b87b0ac3153 - Progression', 'davidmvunabo470@gmail.com', '2026-03-16 21:51:34', 'sent', NULL),
(51, 10, 'Nouvelle demande en attente', 'anne.tshibangu@ulpgl.cd', '2026-03-16 21:51:38', 'sent', NULL),
(52, 2, 'Demande #DEM-20260316-69b87b0ac3153 - Document signé par le doyen', 'davidmvunabo470@gmail.com', '2026-03-16 21:52:49', 'sent', NULL),
(53, 12, 'Document à signer - Demande #DEM-20260316-69b87b0ac3153', 'joseph.mukendi@ulpgl.cd', '2026-03-16 21:52:52', 'sent', NULL),
(54, 2, 'Demande #DEM-20260316-69b87b0ac3153 - Progression', 'davidmvunabo470@gmail.com', '2026-03-16 21:53:29', 'sent', NULL),
(55, 2, 'Demande créée avec succès', 'davidmvunabo470@gmail.com', '2026-03-16 22:30:40', 'sent', NULL),
(56, 5, 'Nouvelle demande à traiter', 'pierre.mbaki@ulpgl.cd', '2026-03-16 22:30:44', 'sent', NULL),
(57, 6, 'Nouvelle demande à traiter', 'jeanne.lubala@ulpgl.cd', '2026-03-16 22:30:47', 'sent', NULL),
(58, 2, 'Demande #DEM-20260316-69b8848bb235a - Progression', 'davidmvunabo470@gmail.com', '2026-03-16 22:31:08', 'sent', NULL),
(59, 7, 'Nouvelle demande en attente', 'marie.kabwe@ulpgl.cd', '2026-03-16 22:31:12', 'sent', NULL),
(60, 8, 'Nouvelle demande en attente', 'joseph.tshimanga@ulpgl.cd', '2026-03-16 22:31:16', 'sent', NULL),
(61, 2, 'Demande #DEM-20260316-69b8848bb235a - Progression', 'davidmvunabo470@gmail.com', '2026-03-16 22:32:03', 'sent', NULL),
(62, 9, 'Nouvelle demande en attente', 'paul.lubaki@ulpgl.cd', '2026-03-16 22:32:06', 'sent', NULL),
(63, 2, 'Demande #DEM-20260316-69b8848bb235a - Progression', 'davidmvunabo470@gmail.com', '2026-03-16 22:32:55', 'sent', NULL),
(64, 10, 'Nouvelle demande en attente', 'anne.tshibangu@ulpgl.cd', '2026-03-16 22:32:59', 'sent', NULL),
(65, 2, 'Demande #DEM-20260316-69b8848bb235a - Document signé par le doyen', 'davidmvunabo470@gmail.com', '2026-03-16 23:20:59', 'sent', NULL),
(66, 12, 'Document à signer - Demande #DEM-20260316-69b8848bb235a', 'joseph.mukendi@ulpgl.cd', '2026-03-16 23:21:02', 'sent', NULL),
(67, 2, 'Demande #DEM-20260316-69b8848bb235a - Progression', 'davidmvunabo470@gmail.com', '2026-03-16 23:33:56', 'sent', NULL),
(68, 2, 'Demande #DEM-20260316-69b8848bb235a - Document signé par le doyen', 'davidmvunabo470@gmail.com', '2026-03-16 23:37:44', 'sent', NULL),
(69, 12, 'Document à signer - Demande #DEM-20260316-69b8848bb235a', 'joseph.mukendi@ulpgl.cd', '2026-03-16 23:37:48', 'sent', NULL),
(70, 2, 'Demande #DEM-20260316-69b8848bb235a - Document finalisé', 'davidmvunabo470@gmail.com', '2026-03-16 23:46:35', 'sent', NULL),
(71, 5, 'Mise à jour demande #DEM-20260316-69b8848bb235a', 'pierre.mbaki@ulpgl.cd', '2026-03-16 23:46:39', 'sent', NULL),
(72, 6, 'Mise à jour demande #DEM-20260316-69b8848bb235a', 'jeanne.lubala@ulpgl.cd', '2026-03-16 23:46:43', 'sent', NULL),
(73, 7, 'Mise à jour demande #DEM-20260316-69b8848bb235a', 'marie.kabwe@ulpgl.cd', '2026-03-16 23:46:47', 'sent', NULL),
(74, 8, 'Mise à jour demande #DEM-20260316-69b8848bb235a', 'joseph.tshimanga@ulpgl.cd', '2026-03-16 23:46:52', 'sent', NULL),
(75, 9, 'Mise à jour demande #DEM-20260316-69b8848bb235a', 'paul.lubaki@ulpgl.cd', '2026-03-16 23:46:56', 'sent', NULL),
(76, 10, 'Mise à jour demande #DEM-20260316-69b8848bb235a', 'anne.tshibangu@ulpgl.cd', '2026-03-16 23:47:00', 'sent', NULL),
(77, 11, 'Mise à jour demande #DEM-20260316-69b8848bb235a', 'jp.kalonji@ulpgl.cd', '2026-03-16 23:47:04', 'sent', NULL),
(78, 12, 'Mise à jour demande #DEM-20260316-69b8848bb235a', 'joseph.mukendi@ulpgl.cd', '2026-03-16 23:47:08', 'sent', NULL),
(79, 2, 'Demande créée avec succès', 'davidmvunabo470@gmail.com', '2026-03-17 00:14:20', 'sent', NULL),
(80, 5, 'Nouvelle demande à traiter', 'pierre.mbaki@ulpgl.cd', '2026-03-17 00:14:25', 'sent', NULL),
(81, 6, 'Nouvelle demande à traiter', 'jeanne.lubala@ulpgl.cd', '2026-03-17 00:14:29', 'sent', NULL),
(82, 2, 'Demande #DEM-20260317-69b89cd8028da - Progression', 'davidmvunabo470@gmail.com', '2026-03-17 00:14:56', 'sent', NULL),
(83, 7, 'Nouvelle demande en attente', 'marie.kabwe@ulpgl.cd', '2026-03-17 00:15:02', 'sent', NULL),
(84, 8, 'Nouvelle demande en attente', 'joseph.tshimanga@ulpgl.cd', '2026-03-17 00:15:06', 'sent', NULL),
(85, 2, 'Demande #DEM-20260317-69b89cd8028da - Progression', 'davidmvunabo470@gmail.com', '2026-03-17 00:15:25', 'sent', NULL),
(86, 9, 'Nouvelle demande en attente', 'paul.lubaki@ulpgl.cd', '2026-03-17 00:15:36', 'sent', NULL),
(87, 2, 'Demande #DEM-20260317-69b89cd8028da - Progression', 'davidmvunabo470@gmail.com', '2026-03-17 00:15:58', 'sent', NULL),
(88, 10, 'Nouvelle demande en attente', 'anne.tshibangu@ulpgl.cd', '2026-03-17 00:16:02', 'sent', NULL),
(89, 2, 'Demande #DEM-20260317-69b89cd8028da - Document signé par le doyen', 'davidmvunabo470@gmail.com', '2026-03-17 00:17:40', 'sent', NULL),
(90, 12, 'Document à signer - Demande #DEM-20260317-69b89cd8028da', 'joseph.mukendi@ulpgl.cd', '2026-03-17 00:17:44', 'sent', NULL),
(91, 2, 'Demande #DEM-20260317-69b89cd8028da - Document finalisé', 'davidmvunabo470@gmail.com', '2026-03-17 00:18:29', 'sent', NULL),
(92, 5, 'Mise à jour demande #DEM-20260317-69b89cd8028da', 'pierre.mbaki@ulpgl.cd', '2026-03-17 00:18:34', 'sent', NULL),
(93, 6, 'Mise à jour demande #DEM-20260317-69b89cd8028da', 'jeanne.lubala@ulpgl.cd', '2026-03-17 00:18:38', 'sent', NULL),
(94, 7, 'Mise à jour demande #DEM-20260317-69b89cd8028da', 'marie.kabwe@ulpgl.cd', '2026-03-17 00:18:42', 'sent', NULL),
(95, 8, 'Mise à jour demande #DEM-20260317-69b89cd8028da', 'joseph.tshimanga@ulpgl.cd', '2026-03-17 00:18:47', 'sent', NULL),
(96, 9, 'Mise à jour demande #DEM-20260317-69b89cd8028da', 'paul.lubaki@ulpgl.cd', '2026-03-17 00:18:51', 'sent', NULL),
(97, 10, 'Mise à jour demande #DEM-20260317-69b89cd8028da', 'anne.tshibangu@ulpgl.cd', '2026-03-17 00:18:56', 'sent', NULL),
(98, 11, 'Mise à jour demande #DEM-20260317-69b89cd8028da', 'jp.kalonji@ulpgl.cd', '2026-03-17 00:19:01', 'sent', NULL),
(99, 12, 'Mise à jour demande #DEM-20260317-69b89cd8028da', 'joseph.mukendi@ulpgl.cd', '2026-03-17 00:19:05', 'sent', NULL),
(100, 2, 'Demande #DEM-20260317-69b89cd8028da - Rejetée', 'davidmvunabo470@gmail.com', '2026-03-17 00:19:09', 'sent', NULL),
(101, 11, 'Nouveau dossier honoraire à valider', 'jp.kalonji@ulpgl.cd', '2026-03-17 13:40:21', 'sent', NULL),
(102, 11, 'Nouveau dossier honoraire à valider', 'jp.kalonji@ulpgl.cd', '2026-03-17 13:40:25', 'sent', NULL),
(103, 5, 'Paiement effectué - Dossier HON-20260317-69B959C125F90', 'pierre.mbaki@ulpgl.cd', '2026-03-17 13:42:26', 'sent', NULL),
(104, 11, 'Paiement honoraires finalisé', 'jp.kalonji@ulpgl.cd', '2026-03-17 13:42:30', 'sent', NULL),
(105, 12, 'Paiement honoraires finalisé', 'joseph.mukendi@ulpgl.cd', '2026-03-17 13:42:33', 'sent', NULL),
(106, 1, 'Demande #DEM-20260316-69b8170ba2501 - Progression', 'admin@ulpgl.cd', '2026-03-17 22:11:55', 'sent', NULL),
(107, 7, 'Nouvelle demande en attente', 'marie.kabwe@ulpgl.cd', '2026-03-17 22:11:58', 'sent', NULL),
(108, 8, 'Nouvelle demande en attente', 'joseph.tshimanga@ulpgl.cd', '2026-03-17 22:12:02', 'sent', NULL),
(109, 2, 'Demande créée avec succès', 'davidmvunabo470@gmail.com', '2026-03-17 22:19:33', 'sent', NULL),
(110, 5, 'Nouvelle demande à traiter', 'pierre.mbaki@ulpgl.cd', '2026-03-17 22:19:37', 'sent', NULL),
(111, 6, 'Nouvelle demande à traiter', 'jeanne.lubala@ulpgl.cd', '2026-03-17 22:19:41', 'sent', NULL),
(112, 2, 'Demande #DEM-20260317-69b9d371e2553 - Progression', 'davidmvunabo470@gmail.com', '2026-03-17 22:20:26', 'sent', NULL),
(113, 7, 'Nouvelle demande en attente', 'marie.kabwe@ulpgl.cd', '2026-03-17 22:20:30', 'sent', NULL),
(114, 8, 'Nouvelle demande en attente', 'joseph.tshimanga@ulpgl.cd', '2026-03-17 22:20:33', 'sent', NULL),
(115, 2, 'Demande #DEM-20260317-69b9d371e2553 - Progression', 'davidmvunabo470@gmail.com', '2026-03-17 22:20:58', 'sent', NULL),
(116, 9, 'Nouvelle demande en attente', 'paul.lubaki@ulpgl.cd', '2026-03-17 22:21:01', 'sent', NULL),
(117, 2, 'Demande #DEM-20260317-69b9d371e2553 - Progression', 'davidmvunabo470@gmail.com', '2026-03-17 22:21:36', 'sent', NULL),
(118, 10, 'Nouvelle demande en attente', 'anne.tshibangu@ulpgl.cd', '2026-03-17 22:21:40', 'sent', NULL),
(119, 2, 'Demande #DEM-20260317-69b9d371e2553 - Document signé par le doyen', 'davidmvunabo470@gmail.com', '2026-03-17 22:23:06', 'sent', NULL),
(120, 12, 'Document à signer - Demande #DEM-20260317-69b9d371e2553', 'joseph.mukendi@ulpgl.cd', '2026-03-17 22:23:10', 'sent', NULL),
(121, 2, 'Demande #DEM-20260317-69b9d371e2553 - Document finalisé', 'davidmvunabo470@gmail.com', '2026-03-17 22:23:40', 'sent', NULL),
(122, 5, 'Mise à jour demande #DEM-20260317-69b9d371e2553', 'pierre.mbaki@ulpgl.cd', '2026-03-17 22:23:43', 'sent', NULL),
(123, 6, 'Mise à jour demande #DEM-20260317-69b9d371e2553', 'jeanne.lubala@ulpgl.cd', '2026-03-17 22:23:47', 'sent', NULL),
(124, 7, 'Mise à jour demande #DEM-20260317-69b9d371e2553', 'marie.kabwe@ulpgl.cd', '2026-03-17 22:23:51', 'sent', NULL),
(125, 8, 'Mise à jour demande #DEM-20260317-69b9d371e2553', 'joseph.tshimanga@ulpgl.cd', '2026-03-17 22:23:54', 'sent', NULL),
(126, 9, 'Mise à jour demande #DEM-20260317-69b9d371e2553', 'paul.lubaki@ulpgl.cd', '2026-03-17 22:23:57', 'sent', NULL),
(127, 10, 'Mise à jour demande #DEM-20260317-69b9d371e2553', 'anne.tshibangu@ulpgl.cd', '2026-03-17 22:24:01', 'sent', NULL),
(128, 11, 'Mise à jour demande #DEM-20260317-69b9d371e2553', 'jp.kalonji@ulpgl.cd', '2026-03-17 22:24:04', 'sent', NULL),
(129, 12, 'Mise à jour demande #DEM-20260317-69b9d371e2553', 'joseph.mukendi@ulpgl.cd', '2026-03-17 22:24:08', 'sent', NULL),
(130, 2, 'Demande #DEM-20260317-69b9d371e2553 - Rejetée', 'davidmvunabo470@gmail.com', '2026-03-17 22:24:11', 'sent', NULL),
(131, 11, 'Nouveau dossier honoraire à valider', 'jp.kalonji@ulpgl.cd', '2026-03-22 21:20:12', 'sent', NULL),
(132, 11, 'Nouveau dossier honoraire à valider', 'jp.kalonji@ulpgl.cd', '2026-03-22 21:20:16', 'sent', NULL),
(133, 5, 'Paiement effectué - Dossier HON-20260322-69C05D08F1D3A', 'pierre.mbaki@ulpgl.cd', '2026-03-22 21:31:38', 'sent', NULL),
(134, 11, 'Paiement honoraires finalisé', 'jp.kalonji@ulpgl.cd', '2026-03-22 21:31:42', 'sent', NULL),
(135, 12, 'Paiement honoraires finalisé', 'joseph.mukendi@ulpgl.cd', '2026-03-22 21:31:45', 'sent', NULL),
(136, 2, 'Demande créée avec succès', 'davidmvunabo470@gmail.com', '2026-03-30 15:50:04', 'sent', NULL),
(137, 5, 'Nouvelle demande à traiter', 'pierre.mbaki@ulpgl.cd', '2026-03-30 15:50:08', 'sent', NULL),
(138, 6, 'Nouvelle demande à traiter', 'jeanne.lubala@ulpgl.cd', '2026-03-30 15:50:28', 'sent', NULL),
(139, 7, 'Nouvelle demande en attente', 'marie.kabwe@ulpgl.cd', '2026-03-30 16:22:38', 'sent', NULL),
(140, 8, 'Nouvelle demande en attente', 'joseph.tshimanga@ulpgl.cd', '2026-03-30 16:22:42', 'sent', NULL),
(141, 1, 'Demande #DEM-20260316-69b816c2b186b - Rejetée', 'admin@ulpgl.cd', '2026-03-30 16:22:57', 'sent', NULL),
(142, 2, 'Demande #DEM-20260316-69b8132b7ba75 - Rejetée', 'davidmvunabo470@gmail.com', '2026-03-30 16:24:11', 'sent', NULL),
(143, 2, 'Demande #DEM-20260330-69ca9ba70c522 - Progression', 'davidmvunabo470@gmail.com', '2026-03-30 21:51:53', 'sent', NULL),
(144, 9, 'Nouvelle demande en attente', 'paul.lubaki@ulpgl.cd', '2026-03-30 21:51:58', 'sent', NULL),
(145, 2, 'Demande #DEM-20260330-69ca9ba70c522 - Progression', 'davidmvunabo470@gmail.com', '2026-03-30 21:53:12', 'sent', NULL),
(146, 10, 'Nouvelle demande en attente', 'anne.tshibangu@ulpgl.cd', '2026-03-30 21:53:16', 'sent', NULL),
(147, 16, 'Demande créée avec succès', 'mutabazirosalie@gmail.com', '2026-04-03 20:55:24', 'sent', NULL),
(148, 5, 'Nouvelle demande à traiter', 'pierre.mbaki@ulpgl.cd', '2026-04-03 20:55:29', 'sent', NULL),
(149, 6, 'Nouvelle demande à traiter', 'jeanne.lubala@ulpgl.cd', '2026-04-03 20:55:34', 'sent', NULL),
(150, 16, 'Demande créée avec succès', 'mutabazirosalie@gmail.com', '2026-04-03 20:59:08', 'sent', NULL),
(151, 5, 'Nouvelle demande à traiter', 'pierre.mbaki@ulpgl.cd', '2026-04-03 20:59:13', 'sent', NULL),
(152, 16, 'Demande #DEM-20260403-69d02a1700264 - Progression', 'mutabazirosalie@gmail.com', '2026-04-03 21:00:07', 'sent', NULL),
(153, 7, 'Nouvelle demande en attente', 'marie.kabwe@ulpgl.cd', '2026-04-03 21:00:12', 'sent', NULL),
(154, 8, 'Nouvelle demande en attente', 'joseph.tshimanga@ulpgl.cd', '2026-04-03 21:00:32', 'sent', NULL),
(155, 16, 'Demande #DEM-20260403-69d02a1700264 - Progression', 'mutabazirosalie@gmail.com', '2026-04-03 21:04:02', 'sent', NULL),
(156, 9, 'Nouvelle demande en attente', 'paul.lubaki@ulpgl.cd', '2026-04-03 21:04:06', 'sent', NULL),
(157, 16, 'Demande #DEM-20260403-69d02a1700264 - Progression', 'mutabazirosalie@gmail.com', '2026-04-03 21:04:27', 'sent', NULL),
(158, 10, 'Nouvelle demande en attente', 'anne.tshibangu@ulpgl.cd', '2026-04-03 21:04:31', 'sent', NULL),
(159, 16, 'Demande créée avec succès', 'mutabazirosalie@gmail.com', '2026-04-03 21:07:24', 'sent', NULL),
(160, 5, 'Nouvelle demande à traiter', 'pierre.mbaki@ulpgl.cd', '2026-04-03 21:07:29', 'sent', NULL),
(161, 6, 'Nouvelle demande à traiter', 'jeanne.lubala@ulpgl.cd', '2026-04-03 21:07:34', 'sent', NULL),
(162, 7, 'Nouvelle demande en attente', 'marie.kabwe@ulpgl.cd', '2026-04-03 21:10:06', 'sent', NULL),
(163, 8, 'Nouvelle demande en attente', 'joseph.tshimanga@ulpgl.cd', '2026-04-03 21:10:11', 'sent', NULL),
(164, 16, 'Demande #DEM-20260403-69d02c0817854 - Progression', 'mutabazirosalie@gmail.com', '2026-04-03 21:10:39', 'sent', NULL),
(165, 16, 'Demande #DEM-20260403-69d02c0817854 - Progression', 'mutabazirosalie@gmail.com', '2026-04-03 21:12:49', 'sent', NULL),
(166, 10, 'Nouvelle demande en attente', 'anne.tshibangu@ulpgl.cd', '2026-04-03 21:12:54', 'sent', NULL),
(167, 16, 'Demande #DEM-20260403-69d02c0817854 - Document signé par le doyen', 'mutabazirosalie@gmail.com', '2026-04-03 21:15:17', 'sent', NULL),
(168, 12, 'Document à signer - Demande #DEM-20260403-69d02c0817854', 'joseph.mukendi@ulpgl.cd', '2026-04-03 21:15:32', 'sent', NULL),
(169, 5, 'Mise à jour demande #DEM-20260403-69d02c0817854', 'pierre.mbaki@ulpgl.cd', '2026-04-03 21:16:42', 'sent', NULL),
(170, 6, 'Mise à jour demande #DEM-20260403-69d02c0817854', 'jeanne.lubala@ulpgl.cd', '2026-04-03 21:16:47', 'sent', NULL),
(171, 7, 'Mise à jour demande #DEM-20260403-69d02c0817854', 'marie.kabwe@ulpgl.cd', '2026-04-03 21:16:52', 'sent', NULL),
(172, 8, 'Mise à jour demande #DEM-20260403-69d02c0817854', 'joseph.tshimanga@ulpgl.cd', '2026-04-03 21:17:12', 'sent', NULL),
(173, 9, 'Mise à jour demande #DEM-20260403-69d02c0817854', 'paul.lubaki@ulpgl.cd', '2026-04-03 21:17:19', 'sent', NULL),
(174, 10, 'Mise à jour demande #DEM-20260403-69d02c0817854', 'anne.tshibangu@ulpgl.cd', '2026-04-03 21:17:33', 'sent', NULL),
(175, 11, 'Mise à jour demande #DEM-20260403-69d02c0817854', 'jp.kalonji@ulpgl.cd', '2026-04-03 21:17:37', 'sent', NULL),
(176, 12, 'Mise à jour demande #DEM-20260403-69d02c0817854', 'joseph.mukendi@ulpgl.cd', '2026-04-03 21:17:44', 'sent', NULL),
(177, 16, 'Demande #DEM-20260403-69d02c0817854 - Rejetée', 'mutabazirosalie@gmail.com', '2026-04-03 21:17:49', 'sent', NULL),
(178, 11, 'Nouveau dossier honoraire à valider', 'jp.kalonji@ulpgl.cd', '2026-04-03 21:25:32', 'sent', NULL),
(179, 11, 'Nouveau dossier honoraire à valider', 'jp.kalonji@ulpgl.cd', '2026-04-03 21:25:37', 'sent', NULL),
(180, 11, 'Nouveau dossier honoraire à valider', 'jp.kalonji@ulpgl.cd', '2026-04-03 21:28:35', 'sent', NULL),
(181, 11, 'Nouveau dossier honoraire à valider', 'jp.kalonji@ulpgl.cd', '2026-04-03 21:28:41', 'sent', NULL),
(182, 12, 'Nouveau dossier honoraire à traiter - HON-20260316-69B813362D5FF', 'joseph.mukendi@ulpgl.cd', '2026-04-03 21:30:11', 'sent', NULL),
(183, 12, 'Nouveau dossier honoraire à traiter - HON-20260316-69B813362D5FF', 'joseph.mukendi@ulpgl.cd', '2026-04-03 21:30:16', 'sent', NULL),
(184, 5, 'Évolution dossier HON-20260316-69B813362D5FF', 'pierre.mbaki@ulpgl.cd', '2026-04-03 21:30:21', 'sent', NULL),
(185, 6, 'Évolution dossier HON-20260316-69B813362D5FF', 'jeanne.lubala@ulpgl.cd', '2026-04-03 21:30:25', 'sent', NULL),
(186, 12, 'Évolution dossier HON-20260316-69B813362D5FF', 'joseph.mukendi@ulpgl.cd', '2026-04-03 21:30:32', 'sent', NULL),
(187, 13, 'Évolution dossier HON-20260316-69B813362D5FF', 'ab@gmail.com', '2026-04-03 21:30:36', 'sent', NULL),
(188, 14, 'Évolution dossier HON-20260316-69B813362D5FF', 'rec@gmail.com', '2026-04-03 21:30:49', 'sent', NULL),
(189, 13, 'Nouveau dossier honoraire à traiter - HON-20260316-69B813362D5FF', 'ab@gmail.com', '2026-04-03 21:31:22', 'sent', NULL),
(190, 13, 'Nouveau dossier honoraire à traiter - HON-20260316-69B813362D5FF', 'ab@gmail.com', '2026-04-03 21:31:26', 'sent', NULL),
(191, 5, 'Évolution dossier HON-20260316-69B813362D5FF', 'pierre.mbaki@ulpgl.cd', '2026-04-03 21:31:31', 'sent', NULL),
(192, 6, 'Évolution dossier HON-20260316-69B813362D5FF', 'jeanne.lubala@ulpgl.cd', '2026-04-03 21:31:35', 'sent', NULL),
(193, 11, 'Évolution dossier HON-20260316-69B813362D5FF', 'jp.kalonji@ulpgl.cd', '2026-04-03 21:31:40', 'sent', NULL),
(194, 14, 'Évolution dossier HON-20260316-69B813362D5FF', 'rec@gmail.com', '2026-04-03 21:32:05', 'sent', NULL),
(195, 14, 'Nouveau dossier honoraire à traiter - HON-20260316-69B813362D5FF', 'rec@gmail.com', '2026-04-03 21:33:17', 'sent', NULL),
(196, 5, 'Évolution dossier HON-20260316-69B813362D5FF', 'pierre.mbaki@ulpgl.cd', '2026-04-03 21:33:21', 'sent', NULL),
(197, 11, 'Évolution dossier HON-20260316-69B813362D5FF', 'jp.kalonji@ulpgl.cd', '2026-04-03 21:33:51', 'sent', NULL),
(198, 12, 'Évolution dossier HON-20260316-69B813362D5FF', 'joseph.mukendi@ulpgl.cd', '2026-04-03 21:33:57', 'sent', NULL),
(199, 14, 'Évolution dossier HON-20260316-69B813362D5FF', 'rec@gmail.com', '2026-04-03 21:34:01', 'sent', NULL),
(200, 7, 'Nouveau dossier honoraire à traiter - HON-20260316-69B813362D5FF', 'marie.kabwe@ulpgl.cd', '2026-04-03 21:34:37', 'sent', NULL),
(201, 7, 'Nouveau dossier honoraire à traiter - HON-20260316-69B813362D5FF', 'marie.kabwe@ulpgl.cd', '2026-04-03 21:34:41', 'sent', NULL),
(202, 8, 'Nouveau dossier honoraire à traiter - HON-20260316-69B813362D5FF', 'joseph.tshimanga@ulpgl.cd', '2026-04-03 21:35:07', 'sent', NULL),
(203, 5, 'Évolution dossier HON-20260316-69B813362D5FF', 'pierre.mbaki@ulpgl.cd', '2026-04-03 21:35:13', 'sent', NULL),
(204, 6, 'Évolution dossier HON-20260316-69B813362D5FF', 'jeanne.lubala@ulpgl.cd', '2026-04-03 21:35:18', 'sent', NULL),
(205, 11, 'Évolution dossier HON-20260316-69B813362D5FF', 'jp.kalonji@ulpgl.cd', '2026-04-03 21:35:22', 'sent', NULL),
(206, 12, 'Évolution dossier HON-20260316-69B813362D5FF', 'joseph.mukendi@ulpgl.cd', '2026-04-03 21:35:26', 'sent', NULL),
(207, 13, 'Évolution dossier HON-20260316-69B813362D5FF', 'ab@gmail.com', '2026-04-03 21:35:46', 'sent', NULL),
(208, 5, 'Paiement effectué - Dossier HON-20260316-69B813362D5FF', 'pierre.mbaki@ulpgl.cd', '2026-04-03 21:36:40', 'sent', NULL),
(209, 11, 'Paiement honoraires finalisé', 'jp.kalonji@ulpgl.cd', '2026-04-03 21:36:46', 'sent', NULL),
(210, 12, 'Paiement honoraires finalisé', 'joseph.mukendi@ulpgl.cd', '2026-04-03 21:37:06', 'sent', NULL),
(211, 13, 'Nouveau dossier honoraire à traiter - HON-2024-003', 'ab@gmail.com', '2026-04-04 12:25:49', 'sent', NULL),
(212, 13, 'Nouveau dossier honoraire à traiter - HON-2024-003', 'ab@gmail.com', '2026-04-04 12:26:01', 'sent', NULL),
(213, 5, 'Évolution dossier HON-2024-003', 'pierre.mbaki@ulpgl.cd', '2026-04-04 12:26:10', 'sent', NULL),
(214, 6, 'Évolution dossier HON-2024-003', 'jeanne.lubala@ulpgl.cd', '2026-04-04 12:26:21', 'sent', NULL),
(215, 11, 'Évolution dossier HON-2024-003', 'jp.kalonji@ulpgl.cd', '2026-04-04 12:26:28', 'sent', NULL),
(216, 13, 'Évolution dossier HON-2024-003', 'ab@gmail.com', '2026-04-04 12:26:40', 'sent', NULL),
(217, 14, 'Évolution dossier HON-2024-003', 'rec@gmail.com', '2026-04-04 12:26:51', 'sent', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `enseignants`
--

CREATE TABLE `enseignants` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `telephone` varchar(20) DEFAULT NULL,
  `grade` varchar(50) DEFAULT NULL,
  `specialite` varchar(100) DEFAULT NULL,
  `date_creation` timestamp NOT NULL DEFAULT current_timestamp(),
  `date_modif` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `enseignants`
--

INSERT INTO `enseignants` (`id`, `nom`, `prenom`, `email`, `telephone`, `grade`, `specialite`, `date_creation`, `date_modif`) VALUES
(1, 'Kazadi', 'Albert', 'albert.kazadi@ulpgl.cd', '+243812345678', 'Professeur', 'Mathématiques', '2026-03-16 14:02:33', '2026-03-16 14:02:33'),
(2, 'Mwamba', 'Béatrice', 'beatrice.mwamba@ulpgl.cd', '+243823456789', 'Chef de travaux', 'Physique', '2026-03-16 14:02:33', '2026-03-16 14:02:33'),
(3, 'Ilunga', 'Charles', 'charles.ilunga@ulpgl.cd', '+243834567890', 'Assistant', 'Informatique', '2026-03-16 14:02:33', '2026-03-16 14:02:33'),
(4, 'Ngoie', 'Denise', 'denise.ngoie@ulpgl.cd', '+243845678901', 'Professeur', 'Chimie', '2026-03-16 14:02:33', '2026-03-16 14:02:33'),
(5, 'Tshilombo', 'Eric', 'eric.tshilombo@ulpgl.cd', '+243856789012', 'Professeur ordinaire', 'Biologie', '2026-03-16 14:02:33', '2026-03-16 14:02:33'),
(6, 'Test', 'Enseignant', 'test.enseignant@ulpgl.cd', '+243812345678', 'Professeur', 'Informatique', '2026-03-16 14:27:02', '2026-03-16 14:27:02'),
(7, 'Doe', 'John', 'john.doe@ulpgl.cd', '+243 123 456 789', 'Professeur', 'Informatique', '2026-03-16 14:42:21', '2026-03-16 14:42:21'),
(8, 'Doe', 'John', 'john.doe@ulpgl.cd', '+243 123 456 789', 'Professeur', 'Informatique', '2026-03-16 14:43:32', '2026-03-16 14:43:32'),
(9, 'Mukamba', 'Jean', 'jean.mukamba@test.com', '+243999999999', 'Professeur', 'Informatique', '2026-03-17 00:23:01', '2026-03-17 00:23:01'),
(10, 'Kasongo', 'Marie', 'marie.kasongo@test.com', '+243888888888', 'Assistant', 'Mathématiques', '2026-03-17 00:23:01', '2026-03-17 00:23:01'),
(18, 'mvunabo', 'david', 'davidmvunabo470@gmail.com', '0977169897', 'Assistant', 'IR INFORMATIQUE', '2026-03-17 13:40:17', '2026-03-17 13:40:17'),
(19, 'mvunabo', 'david', 'davidakili470@gmail.com', '0977169897', 'Chef de travaux', 'IR INFORMATIQUE', '2026-03-17 14:11:19', '2026-03-17 14:11:19');

-- --------------------------------------------------------

--
-- Structure de la table `logs`
--

CREATE TABLE `logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `details` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`details`)),
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `date_log` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `logs`
--

INSERT INTO `logs` (`id`, `user_id`, `action`, `description`, `details`, `ip_address`, `user_agent`, `date_log`) VALUES
(1, 1, 'user_update', 'Modification utilisateur #2', '{\"matricule\":\"18979\",\"role_id\":\"2\",\"nom\":\"mvunabo\",\"prenom\":\"DAVID\",\"email\":\"davidmvunabo470@gmail.com\",\"telephone\":\"0977169897\",\"adresse\":\"\",\"est_actif\":\"1\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-16 15:12:48'),
(2, 1, 'user_password_reset', 'Réinitialisation mot de passe #2', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-16 15:13:43'),
(3, 1, 'user_password_reset', 'Réinitialisation mot de passe #11', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-16 15:25:39'),
(4, 1, 'user_password_reset', 'Réinitialisation mot de passe #5', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-16 15:26:31'),
(5, 1, 'user_password_reset', 'Réinitialisation mot de passe #7', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-16 15:42:30'),
(6, 7, 'Demande valider', NULL, '\"Demande #10\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-16 15:43:16'),
(7, 1, 'user_password_reset', 'Réinitialisation mot de passe #9', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-16 15:43:55'),
(8, 9, 'Demande valider', NULL, '\"Demande #10\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-16 15:44:39'),
(9, 1, 'user_password_reset', 'Réinitialisation mot de passe #10', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-16 15:45:01'),
(10, 10, 'Upload document', NULL, '\"Demande #10\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-03-16 15:55:09'),
(11, 1, 'user_password_reset', 'Réinitialisation mot de passe #11', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-16 15:56:01'),
(12, 1, 'user_password_reset', 'Réinitialisation mot de passe #12', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-16 16:00:22'),
(13, 1, 'user_password_reset', 'Réinitialisation mot de passe #2', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-16 16:02:05'),
(14, 11, 'Demande valider', NULL, '\"Demande #3\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 OPR/127.0.0.0', '2026-03-16 16:28:06'),
(15, 5, 'Demande valider', NULL, '\"Demande #11\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-16 21:20:42'),
(16, 5, 'Demande valider', NULL, '\"Demande #9\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-16 21:22:44'),
(17, 7, 'Demande valider', NULL, '\"Demande #11\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-16 21:23:32'),
(18, 9, 'Demande valider', NULL, '\"Demande #11\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-16 21:24:13'),
(19, 10, 'Upload document', NULL, '\"Demande #11\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-16 21:24:49'),
(20, 5, 'Demande valider', NULL, '\"Demande #12\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-16 21:36:37'),
(21, 7, 'Demande valider', NULL, '\"Demande #12\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-16 21:37:18'),
(22, 9, 'Demande valider', NULL, '\"Demande #12\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-16 21:37:42'),
(23, 10, 'Upload document', NULL, '\"Demande #12\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-16 21:38:29'),
(24, 5, 'Demande valider', NULL, '\"Demande #13\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-16 21:50:43'),
(25, 7, 'Demande valider', NULL, '\"Demande #13\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-16 21:51:02'),
(26, 9, 'Demande valider', NULL, '\"Demande #13\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-16 21:51:38'),
(27, 10, 'Upload document', NULL, '\"Demande #13\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-16 21:52:14'),
(28, 12, 'Demande valider', NULL, '\"Demande #13\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-16 21:53:29'),
(29, 5, 'Demande valider', NULL, '\"Demande #14\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-16 22:31:16'),
(30, 7, 'Demande valider', NULL, '\"Demande #14\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-16 22:32:06'),
(31, 9, 'Demande valider', NULL, '\"Demande #14\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-16 22:32:59'),
(32, 10, 'Upload document', NULL, '\"Demande #14\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-16 22:33:27'),
(33, 12, 'Demande valider', NULL, '\"Demande #14\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-16 23:33:56'),
(34, 5, 'Demande valider', NULL, '\"Demande #15\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-17 00:15:06'),
(35, 7, 'Demande valider', NULL, '\"Demande #15\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-17 00:15:36'),
(36, 9, 'Demande valider', NULL, '\"Demande #15\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-17 00:16:02'),
(37, 10, 'Upload document', NULL, '\"Demande #15\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-17 00:17:10'),
(38, 5, 'Demande valider', NULL, '\"Demande #16\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-17 14:05:29'),
(39, 7, 'Demande valider', NULL, '\"Demande #16\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-17 14:06:12'),
(40, 9, 'Demande valider', NULL, '\"Demande #16\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-17 14:06:43'),
(41, 10, 'Upload document', NULL, '\"Demande #16\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-17 14:07:57'),
(42, 5, 'Demande valider', NULL, '\"Demande #8\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-17 22:12:02'),
(43, 5, 'Demande valider', NULL, '\"Demande #17\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-17 22:20:33'),
(44, 7, 'Demande valider', NULL, '\"Demande #17\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-17 22:21:01'),
(45, 9, 'Demande valider', NULL, '\"Demande #17\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-17 22:21:40'),
(46, 10, 'Upload document', NULL, '\"Demande #17\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-17 22:22:22'),
(47, 1, 'user_create', 'Création utilisateur #13', '{\"matricule\":\"AB001\",\"email\":\"ab@gmail.com\",\"role_id\":\"9\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-22 20:57:31'),
(48, 1, 'user_create', 'Création utilisateur #14', '{\"matricule\":\"RE001\",\"email\":\"rec@gmail.com\",\"role_id\":\"10\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-22 20:58:34'),
(49, 5, 'Demande valider', NULL, '\"Demande #18\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-30 16:22:42'),
(50, 5, 'Demande rejeter', NULL, '\"Demande #7\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-30 16:22:57'),
(51, 5, 'Demande rejeter', NULL, '\"Demande #6\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-30 16:24:11'),
(52, 7, 'Demande valide', NULL, '\"Demande #18\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-30 21:51:58'),
(53, 9, 'Demande valide', NULL, '\"Demande #18\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-30 21:53:16'),
(54, 10, 'Upload document', NULL, '\"Demande #18\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-30 22:08:31'),
(55, 11, 'Demande rejete', NULL, '\"Demande #18\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-30 22:14:21'),
(56, 5, 'Demande valide', NULL, '\"Demande #19\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-30 22:17:57'),
(57, 7, 'Demande valide', NULL, '\"Demande #19\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-30 22:18:11'),
(58, 9, 'Demande valide', NULL, '\"Demande #19\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-30 22:18:25'),
(59, 10, 'Upload document', NULL, '\"Demande #19\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-03-30 22:19:09'),
(60, 1, 'user_create', 'Création utilisateur #15', '{\"matricule\":\"18827\",\"email\":\"muhyarosalie@gmail.com\",\"role_id\":\"2\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36 Edg/146.0.0.0', '2026-04-03 13:35:32'),
(61, 1, 'user_create', 'Création utilisateur #16', '{\"matricule\":\"18825\",\"email\":\"mutabazirosalie@gmail.com\",\"role_id\":\"2\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36 Edg/146.0.0.0', '2026-04-03 13:41:35'),
(62, 5, 'Demande valide', NULL, '\"Demande #23\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36 Edg/146.0.0.0', '2026-04-03 21:00:32'),
(63, 7, 'Demande valide', NULL, '\"Demande #23\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36 Edg/146.0.0.0', '2026-04-03 21:04:06'),
(64, 9, 'Demande valide', NULL, '\"Demande #23\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36 Edg/146.0.0.0', '2026-04-03 21:04:31'),
(65, 10, 'Upload document', NULL, '\"Demande #23\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36 Edg/146.0.0.0', '2026-04-03 21:05:59'),
(66, 5, 'Demande valide', NULL, '\"Demande #24\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36 Edg/146.0.0.0', '2026-04-03 21:10:11'),
(67, 7, 'Demande valide', NULL, '\"Demande #24\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36 Edg/146.0.0.0', '2026-04-03 21:11:00'),
(68, 9, 'Demande valide', NULL, '\"Demande #24\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36 Edg/146.0.0.0', '2026-04-03 21:12:54'),
(69, 10, 'Upload document', NULL, '\"Demande #24\"', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36 Edg/146.0.0.0', '2026-04-03 21:14:29');

-- --------------------------------------------------------

--
-- Structure de la table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `titre` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `type` enum('info','success','warning','danger') DEFAULT 'info',
  `est_lu` tinyint(1) DEFAULT 0,
  `date_creation` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `titre`, `message`, `type`, `est_lu`, `date_creation`) VALUES
(1, 5, 'Paiement effectué - Dossier HON-2024-002', 'Le paiement du dossier honoraire pour Béatrice Mwamba a été effectué.', 'success', 1, '2026-03-16 14:06:12'),
(2, 11, 'Paiement honoraires finalisé', 'Le dossier HON-2024-002 pour Béatrice Mwamba a été payé.', 'info', 0, '2026-03-16 14:06:15'),
(3, 12, 'Paiement honoraires finalisé', 'Le dossier HON-2024-002 pour Béatrice Mwamba a été payé.', 'info', 0, '2026-03-16 14:06:18'),
(4, 2, 'Demande créée avec succès', 'Votre demande #DEM-20260316-69b8132b7ba75 a été créée avec succès. \r\n                   Elle est maintenant en attente de validation par le SAF.', 'success', 1, '2026-03-16 14:26:51'),
(5, 5, 'Nouvelle demande à traiter', 'L\'étudiant Jean Dupont a soumis une demande (#DEM-20260316-69b8132b7ba75) \r\n                   qui nécessite votre validation.', 'info', 1, '2026-03-16 14:26:56'),
(6, 6, 'Nouvelle demande à traiter', 'L\'étudiant Jean Dupont a soumis une demande (#DEM-20260316-69b8132b7ba75) \r\n                   qui nécessite votre validation.', 'info', 0, '2026-03-16 14:26:59'),
(7, 11, 'Nouveau dossier honoraire à valider', 'Un dossier honoraire pour Enseignant Test \r\n                   (Réf: HON-20260316-69B813362D5FF) est en attente de votre validation.', 'info', 0, '2026-03-16 14:27:02'),
(8, 1, 'Demande créée avec succès', 'Votre demande #DEM-20260316-69b816c2b186b a été créée avec succès. \r\n                   Elle est maintenant en attente de validation par le SAF.', 'success', 0, '2026-03-16 14:42:10'),
(9, 5, 'Nouvelle demande à traiter', 'L\'étudiant System Admin a soumis une demande (#DEM-20260316-69b816c2b186b) \r\n                   qui nécessite votre validation.', 'info', 1, '2026-03-16 14:42:14'),
(10, 6, 'Nouvelle demande à traiter', 'L\'étudiant System Admin a soumis une demande (#DEM-20260316-69b816c2b186b) \r\n                   qui nécessite votre validation.', 'info', 0, '2026-03-16 14:42:18'),
(11, 1, 'Demande créée avec succès', 'Votre demande #DEM-20260316-69b8170ba2501 a été créée avec succès. \r\n                   Elle est maintenant en attente de validation par le SAF.', 'success', 0, '2026-03-16 14:43:23'),
(12, 5, 'Nouvelle demande à traiter', 'L\'étudiant System Admin a soumis une demande (#DEM-20260316-69b8170ba2501) \r\n                   qui nécessite votre validation.', 'info', 1, '2026-03-16 14:43:26'),
(13, 6, 'Nouvelle demande à traiter', 'L\'étudiant System Admin a soumis une demande (#DEM-20260316-69b8170ba2501) \r\n                   qui nécessite votre validation.', 'info', 0, '2026-03-16 14:43:30'),
(14, 1, 'Demande créée avec succès', 'Votre demande #DEM-20260316-69b8179ac8edd a été créée avec succès. \r\n                   Elle est maintenant en attente de validation par le SAF.', 'success', 0, '2026-03-16 14:45:46'),
(15, 5, 'Nouvelle demande à traiter', 'L\'étudiant System Admin a soumis une demande (#DEM-20260316-69b8179ac8edd) \r\n                   qui nécessite votre validation.', 'info', 1, '2026-03-16 14:45:49'),
(16, 6, 'Nouvelle demande à traiter', 'L\'étudiant System Admin a soumis une demande (#DEM-20260316-69b8179ac8edd) \r\n                   qui nécessite votre validation.', 'info', 0, '2026-03-16 14:45:53'),
(17, 11, 'Nouveau dossier honoraire à valider', 'Un dossier honoraire pour John Doe \r\n                   (Réf: HON-20260316-69B817A436A9E) est en attente de votre validation.', 'info', 0, '2026-03-16 14:45:56'),
(18, 2, 'Demande créée avec succès', 'Votre demande #DEM-20260316-69b81f3563b9f a été créée avec succès. \r\n                   Elle est maintenant en attente de validation par le SAF.', 'success', 1, '2026-03-16 15:18:13'),
(19, 5, 'Nouvelle demande à traiter', 'L\'étudiant DAVID mvunabo a soumis une demande (#DEM-20260316-69b81f3563b9f) \r\n                   qui nécessite votre validation.', 'info', 1, '2026-03-16 15:18:16'),
(20, 6, 'Nouvelle demande à traiter', 'L\'étudiant DAVID mvunabo a soumis une demande (#DEM-20260316-69b81f3563b9f) \r\n                   qui nécessite votre validation.', 'info', 0, '2026-03-16 15:18:18'),
(21, 2, 'Demande #DEM-20260316-69b81f3563b9f - Progression', 'Votre demande a été validée par Pierre Mbaki (saf).', 'success', 1, '2026-03-16 15:39:37'),
(22, 7, 'Nouvelle demande en attente', 'Une demande (#DEM-20260316-69b81f3563b9f) est en attente de votre validation.', 'warning', 0, '2026-03-16 15:39:40'),
(23, 8, 'Nouvelle demande en attente', 'Une demande (#DEM-20260316-69b81f3563b9f) est en attente de votre validation.', 'warning', 0, '2026-03-16 15:39:42'),
(24, 2, 'Demande #DEM-20260316-69b81f3563b9f - Progression', 'Votre demande a été validée par Marie Kabwe (comptable).', 'success', 1, '2026-03-16 15:43:11'),
(25, 9, 'Nouvelle demande en attente', 'Une demande (#DEM-20260316-69b81f3563b9f) est en attente de votre validation.', 'warning', 0, '2026-03-16 15:43:13'),
(26, 2, 'Demande #DEM-20260316-69b81f3563b9f - Progression', 'Votre demande a été validée par Paul Lubaki (bibliotheque).', 'success', 1, '2026-03-16 15:44:34'),
(27, 10, 'Nouvelle demande en attente', 'Une demande (#DEM-20260316-69b81f3563b9f) est en attente de votre validation.', 'warning', 1, '2026-03-16 15:44:37'),
(28, 2, 'Demande #DEM-20260316-69b81f3563b9f - Document signé par le doyen', 'Le doyen a signé votre relevé de notes. \r\n                       Il est maintenant en attente de la signature finale du SGA.', 'success', 1, '2026-03-16 15:59:33'),
(29, 12, 'Document à signer - Demande #DEM-20260316-69b81f3563b9f', 'Le document a été signé par le doyen et est en attente de votre signature finale.', 'warning', 0, '2026-03-16 15:59:37'),
(30, 2, 'Demande #DEM-20260316-69b81f3563b9f - Document finalisé', 'Félicitations ! Votre relevé de notes a été signé par toutes les parties et \r\n                       est maintenant disponible en téléchargement dans votre espace.', 'success', 1, '2026-03-16 16:00:49'),
(31, 5, 'Mise à jour demande #DEM-20260316-69b81f3563b9f', 'La demande #DEM-20260316-69b81f3563b9f a été finalisée avec succès.', 'info', 1, '2026-03-16 16:00:52'),
(32, 6, 'Mise à jour demande #DEM-20260316-69b81f3563b9f', 'La demande #DEM-20260316-69b81f3563b9f a été finalisée avec succès.', 'info', 0, '2026-03-16 16:00:56'),
(33, 7, 'Mise à jour demande #DEM-20260316-69b81f3563b9f', 'La demande #DEM-20260316-69b81f3563b9f a été finalisée avec succès.', 'info', 0, '2026-03-16 16:00:58'),
(34, 8, 'Mise à jour demande #DEM-20260316-69b81f3563b9f', 'La demande #DEM-20260316-69b81f3563b9f a été finalisée avec succès.', 'info', 0, '2026-03-16 16:01:02'),
(35, 9, 'Mise à jour demande #DEM-20260316-69b81f3563b9f', 'La demande #DEM-20260316-69b81f3563b9f a été finalisée avec succès.', 'info', 0, '2026-03-16 16:01:05'),
(36, 10, 'Mise à jour demande #DEM-20260316-69b81f3563b9f', 'La demande #DEM-20260316-69b81f3563b9f a été finalisée avec succès.', 'info', 0, '2026-03-16 16:01:08'),
(37, 11, 'Mise à jour demande #DEM-20260316-69b81f3563b9f', 'La demande #DEM-20260316-69b81f3563b9f a été finalisée avec succès.', 'info', 0, '2026-03-16 16:01:11'),
(38, 12, 'Mise à jour demande #DEM-20260316-69b81f3563b9f', 'La demande #DEM-20260316-69b81f3563b9f a été finalisée avec succès.', 'info', 0, '2026-03-16 16:01:16'),
(39, 2, 'Demande #DEM-20260316-69b81f3563b9f - Rejetée', 'Votre demande a été rejetée par Joseph Mukendi (sga). \r\n                       Veuillez vérifier les commentaires et soumettre une nouvelle demande.', 'danger', 1, '2026-03-16 16:01:19'),
(40, 4, 'Demande #DEM-2024-003 - Progression', 'Votre demande a été validée par Jean-Pierre Kalonji (doyen).', 'success', 0, '2026-03-16 16:27:58'),
(41, 12, 'Nouvelle demande en attente', 'Une demande (#DEM-2024-003) est en attente de votre validation.', 'warning', 0, '2026-03-16 16:28:03'),
(42, 2, 'Demande créée avec succès', 'Votre demande #DEM-20260316-69b8731a014a4 a été créée avec succès. \r\n                   Elle est maintenant en attente de validation par le SAF.', 'success', 1, '2026-03-16 21:16:10'),
(43, 5, 'Nouvelle demande à traiter', 'L\'étudiant DAVID mvunabo a soumis une demande (#DEM-20260316-69b8731a014a4) \r\n                   qui nécessite votre validation.', 'info', 1, '2026-03-16 21:16:12'),
(44, 6, 'Nouvelle demande à traiter', 'L\'étudiant DAVID mvunabo a soumis une demande (#DEM-20260316-69b8731a014a4) \r\n                   qui nécessite votre validation.', 'info', 0, '2026-03-16 21:16:15'),
(45, 2, 'Demande #DEM-20260316-69b8731a014a4 - Progression', 'Votre demande a été validée par Pierre Mbaki (saf).', 'success', 1, '2026-03-16 21:20:35'),
(46, 7, 'Nouvelle demande en attente', 'Une demande (#DEM-20260316-69b8731a014a4) est en attente de votre validation.', 'warning', 0, '2026-03-16 21:20:37'),
(47, 8, 'Nouvelle demande en attente', 'Une demande (#DEM-20260316-69b8731a014a4) est en attente de votre validation.', 'warning', 0, '2026-03-16 21:20:39'),
(48, 1, 'Demande #DEM-20260316-69b8179ac8edd - Progression', 'Votre demande a été validée par Pierre Mbaki (saf).', 'success', 0, '2026-03-16 21:22:33'),
(49, 7, 'Nouvelle demande en attente', 'Une demande (#DEM-20260316-69b8179ac8edd) est en attente de votre validation.', 'warning', 0, '2026-03-16 21:22:37'),
(50, 8, 'Nouvelle demande en attente', 'Une demande (#DEM-20260316-69b8179ac8edd) est en attente de votre validation.', 'warning', 0, '2026-03-16 21:22:41'),
(51, 2, 'Demande #DEM-20260316-69b8731a014a4 - Progression', 'Votre demande a été validée par Marie Kabwe (comptable).', 'success', 1, '2026-03-16 21:23:25'),
(52, 9, 'Nouvelle demande en attente', 'Une demande (#DEM-20260316-69b8731a014a4) est en attente de votre validation.', 'warning', 0, '2026-03-16 21:23:28'),
(53, 2, 'Demande #DEM-20260316-69b8731a014a4 - Progression', 'Votre demande a été validée par Paul Lubaki (bibliotheque).', 'success', 1, '2026-03-16 21:24:06'),
(54, 10, 'Nouvelle demande en attente', 'Une demande (#DEM-20260316-69b8731a014a4) est en attente de votre validation.', 'warning', 0, '2026-03-16 21:24:10'),
(55, 2, 'Demande #DEM-20260316-69b8731a014a4 - Document signé par le doyen', 'Le doyen a signé votre relevé de notes. \r\n                       Il est maintenant en attente de la signature finale du SGA.', 'success', 1, '2026-03-16 21:33:09'),
(56, 12, 'Document à signer - Demande #DEM-20260316-69b8731a014a4', 'Le document a été signé par le doyen et est en attente de votre signature finale.', 'warning', 0, '2026-03-16 21:33:13'),
(57, 2, 'Demande #DEM-20260316-69b8731a014a4 - Document finalisé', 'Félicitations ! Votre relevé de notes a été signé par toutes les parties et \r\n                       est maintenant disponible en téléchargement dans votre espace.', 'success', 1, '2026-03-16 21:33:51'),
(58, 5, 'Mise à jour demande #DEM-20260316-69b8731a014a4', 'La demande #DEM-20260316-69b8731a014a4 a été finalisée avec succès.', 'info', 1, '2026-03-16 21:33:55'),
(59, 6, 'Mise à jour demande #DEM-20260316-69b8731a014a4', 'La demande #DEM-20260316-69b8731a014a4 a été finalisée avec succès.', 'info', 0, '2026-03-16 21:33:59'),
(60, 7, 'Mise à jour demande #DEM-20260316-69b8731a014a4', 'La demande #DEM-20260316-69b8731a014a4 a été finalisée avec succès.', 'info', 0, '2026-03-16 21:34:03'),
(61, 8, 'Mise à jour demande #DEM-20260316-69b8731a014a4', 'La demande #DEM-20260316-69b8731a014a4 a été finalisée avec succès.', 'info', 0, '2026-03-16 21:34:06'),
(62, 9, 'Mise à jour demande #DEM-20260316-69b8731a014a4', 'La demande #DEM-20260316-69b8731a014a4 a été finalisée avec succès.', 'info', 0, '2026-03-16 21:34:10'),
(63, 10, 'Mise à jour demande #DEM-20260316-69b8731a014a4', 'La demande #DEM-20260316-69b8731a014a4 a été finalisée avec succès.', 'info', 0, '2026-03-16 21:34:15'),
(64, 11, 'Mise à jour demande #DEM-20260316-69b8731a014a4', 'La demande #DEM-20260316-69b8731a014a4 a été finalisée avec succès.', 'info', 0, '2026-03-16 21:34:18'),
(65, 12, 'Mise à jour demande #DEM-20260316-69b8731a014a4', 'La demande #DEM-20260316-69b8731a014a4 a été finalisée avec succès.', 'info', 0, '2026-03-16 21:34:22'),
(66, 2, 'Demande #DEM-20260316-69b8731a014a4 - Rejetée', 'Votre demande a été rejetée par Joseph Mukendi (sga). \r\n                       Veuillez vérifier les commentaires et soumettre une nouvelle demande.', 'danger', 1, '2026-03-16 21:34:26'),
(67, 2, 'Demande créée avec succès', 'Votre demande #DEM-20260316-69b877bc2e4cd a été créée avec succès. \r\n                   Elle est maintenant en attente de validation par le SAF.', 'success', 1, '2026-03-16 21:35:56'),
(68, 5, 'Nouvelle demande à traiter', 'L\'étudiant DAVID mvunabo a soumis une demande (#DEM-20260316-69b877bc2e4cd) \r\n                   qui nécessite votre validation.', 'info', 1, '2026-03-16 21:35:59'),
(69, 6, 'Nouvelle demande à traiter', 'L\'étudiant DAVID mvunabo a soumis une demande (#DEM-20260316-69b877bc2e4cd) \r\n                   qui nécessite votre validation.', 'info', 0, '2026-03-16 21:36:03'),
(70, 2, 'Demande #DEM-20260316-69b877bc2e4cd - Progression', 'Votre demande a été validée par Pierre Mbaki (saf).', 'success', 1, '2026-03-16 21:36:26'),
(71, 7, 'Nouvelle demande en attente', 'Une demande (#DEM-20260316-69b877bc2e4cd) est en attente de votre validation.', 'warning', 0, '2026-03-16 21:36:29'),
(72, 8, 'Nouvelle demande en attente', 'Une demande (#DEM-20260316-69b877bc2e4cd) est en attente de votre validation.', 'warning', 0, '2026-03-16 21:36:33'),
(73, 2, 'Demande #DEM-20260316-69b877bc2e4cd - Progression', 'Votre demande a été validée par Marie Kabwe (comptable).', 'success', 1, '2026-03-16 21:37:10'),
(74, 9, 'Nouvelle demande en attente', 'Une demande (#DEM-20260316-69b877bc2e4cd) est en attente de votre validation.', 'warning', 0, '2026-03-16 21:37:14'),
(75, 2, 'Demande #DEM-20260316-69b877bc2e4cd - Progression', 'Votre demande a été validée par Paul Lubaki (bibliotheque).', 'success', 1, '2026-03-16 21:37:35'),
(76, 10, 'Nouvelle demande en attente', 'Une demande (#DEM-20260316-69b877bc2e4cd) est en attente de votre validation.', 'warning', 0, '2026-03-16 21:37:39'),
(77, 2, 'Demande #DEM-20260316-69b877bc2e4cd - Document signé par le doyen', 'Le doyen a signé votre relevé de notes. \r\n                       Il est maintenant en attente de la signature finale du SGA.', 'success', 1, '2026-03-16 21:39:09'),
(78, 12, 'Document à signer - Demande #DEM-20260316-69b877bc2e4cd', 'Le document a été signé par le doyen et est en attente de votre signature finale.', 'warning', 0, '2026-03-16 21:39:12'),
(79, 2, 'Demande #DEM-20260316-69b877bc2e4cd - Document finalisé', 'Félicitations ! Votre relevé de notes a été signé par toutes les parties et \r\n                       est maintenant disponible en téléchargement dans votre espace.', 'success', 1, '2026-03-16 21:40:03'),
(80, 5, 'Mise à jour demande #DEM-20260316-69b877bc2e4cd', 'La demande #DEM-20260316-69b877bc2e4cd a été finalisée avec succès.', 'info', 1, '2026-03-16 21:40:07'),
(81, 6, 'Mise à jour demande #DEM-20260316-69b877bc2e4cd', 'La demande #DEM-20260316-69b877bc2e4cd a été finalisée avec succès.', 'info', 0, '2026-03-16 21:40:11'),
(82, 7, 'Mise à jour demande #DEM-20260316-69b877bc2e4cd', 'La demande #DEM-20260316-69b877bc2e4cd a été finalisée avec succès.', 'info', 0, '2026-03-16 21:40:14'),
(83, 8, 'Mise à jour demande #DEM-20260316-69b877bc2e4cd', 'La demande #DEM-20260316-69b877bc2e4cd a été finalisée avec succès.', 'info', 0, '2026-03-16 21:40:18'),
(84, 9, 'Mise à jour demande #DEM-20260316-69b877bc2e4cd', 'La demande #DEM-20260316-69b877bc2e4cd a été finalisée avec succès.', 'info', 0, '2026-03-16 21:40:22'),
(85, 10, 'Mise à jour demande #DEM-20260316-69b877bc2e4cd', 'La demande #DEM-20260316-69b877bc2e4cd a été finalisée avec succès.', 'info', 0, '2026-03-16 21:40:25'),
(86, 11, 'Mise à jour demande #DEM-20260316-69b877bc2e4cd', 'La demande #DEM-20260316-69b877bc2e4cd a été finalisée avec succès.', 'info', 0, '2026-03-16 21:40:30'),
(87, 12, 'Mise à jour demande #DEM-20260316-69b877bc2e4cd', 'La demande #DEM-20260316-69b877bc2e4cd a été finalisée avec succès.', 'info', 0, '2026-03-16 21:40:33'),
(88, 2, 'Demande #DEM-20260316-69b877bc2e4cd - Rejetée', 'Votre demande a été rejetée par Joseph Mukendi (sga). \r\n                       Veuillez vérifier les commentaires et soumettre une nouvelle demande.', 'danger', 1, '2026-03-16 21:40:37'),
(89, 2, 'Demande créée avec succès', 'Votre demande #DEM-20260316-69b87b0ac3153 a été créée avec succès. \r\n                   Elle est maintenant en attente de validation par le SAF.', 'success', 1, '2026-03-16 21:50:02'),
(90, 5, 'Nouvelle demande à traiter', 'L\'étudiant DAVID mvunabo a soumis une demande (#DEM-20260316-69b87b0ac3153) \r\n                   qui nécessite votre validation.', 'info', 1, '2026-03-16 21:50:06'),
(91, 6, 'Nouvelle demande à traiter', 'L\'étudiant DAVID mvunabo a soumis une demande (#DEM-20260316-69b87b0ac3153) \r\n                   qui nécessite votre validation.', 'info', 0, '2026-03-16 21:50:10'),
(92, 2, 'Demande #DEM-20260316-69b87b0ac3153 - Progression', 'Votre demande a été validée par Pierre Mbaki (saf).', 'success', 1, '2026-03-16 21:50:29'),
(93, 7, 'Nouvelle demande en attente', 'Une demande (#DEM-20260316-69b87b0ac3153) est en attente de votre validation.', 'warning', 0, '2026-03-16 21:50:36'),
(94, 8, 'Nouvelle demande en attente', 'Une demande (#DEM-20260316-69b87b0ac3153) est en attente de votre validation.', 'warning', 0, '2026-03-16 21:50:39'),
(95, 2, 'Demande #DEM-20260316-69b87b0ac3153 - Progression', 'Votre demande a été validée par Marie Kabwe (comptable).', 'success', 1, '2026-03-16 21:50:55'),
(96, 9, 'Nouvelle demande en attente', 'Une demande (#DEM-20260316-69b87b0ac3153) est en attente de votre validation.', 'warning', 0, '2026-03-16 21:50:58'),
(97, 2, 'Demande #DEM-20260316-69b87b0ac3153 - Progression', 'Votre demande a été validée par Paul Lubaki (bibliotheque).', 'success', 1, '2026-03-16 21:51:24'),
(98, 10, 'Nouvelle demande en attente', 'Une demande (#DEM-20260316-69b87b0ac3153) est en attente de votre validation.', 'warning', 0, '2026-03-16 21:51:34'),
(99, 2, 'Demande #DEM-20260316-69b87b0ac3153 - Document signé par le doyen', 'Le doyen a signé votre relevé de notes. \r\n                       Il est maintenant en attente de la signature finale du SGA.', 'success', 1, '2026-03-16 21:52:45'),
(100, 12, 'Document à signer - Demande #DEM-20260316-69b87b0ac3153', 'Le document a été signé par le doyen et est en attente de votre signature finale.', 'warning', 0, '2026-03-16 21:52:49'),
(101, 2, 'Demande #DEM-20260316-69b87b0ac3153 - Progression', 'Votre demande a été validée par Joseph Mukendi (sga).', 'success', 1, '2026-03-16 21:53:26'),
(102, 2, 'Demande créée avec succès', 'Votre demande #DEM-20260316-69b8848bb235a a été créée avec succès. \r\n                   Elle est maintenant en attente de validation par le SAF.', 'success', 1, '2026-03-16 22:30:35'),
(103, 5, 'Nouvelle demande à traiter', 'L\'étudiant DAVID mvunabo a soumis une demande (#DEM-20260316-69b8848bb235a) \r\n                   qui nécessite votre validation.', 'info', 1, '2026-03-16 22:30:40'),
(104, 6, 'Nouvelle demande à traiter', 'L\'étudiant DAVID mvunabo a soumis une demande (#DEM-20260316-69b8848bb235a) \r\n                   qui nécessite votre validation.', 'info', 0, '2026-03-16 22:30:44'),
(105, 2, 'Demande #DEM-20260316-69b8848bb235a - Progression', 'Votre demande a été validée par Pierre Mbaki (saf).', 'success', 1, '2026-03-16 22:31:04'),
(106, 7, 'Nouvelle demande en attente', 'Une demande (#DEM-20260316-69b8848bb235a) est en attente de votre validation.', 'warning', 0, '2026-03-16 22:31:08'),
(107, 8, 'Nouvelle demande en attente', 'Une demande (#DEM-20260316-69b8848bb235a) est en attente de votre validation.', 'warning', 0, '2026-03-16 22:31:12'),
(108, 2, 'Demande #DEM-20260316-69b8848bb235a - Progression', 'Votre demande a été validée par Marie Kabwe (comptable).', 'success', 1, '2026-03-16 22:31:58'),
(109, 9, 'Nouvelle demande en attente', 'Une demande (#DEM-20260316-69b8848bb235a) est en attente de votre validation.', 'warning', 0, '2026-03-16 22:32:03'),
(110, 2, 'Demande #DEM-20260316-69b8848bb235a - Progression', 'Votre demande a été validée par Paul Lubaki (bibliotheque).', 'success', 1, '2026-03-16 22:32:51'),
(111, 10, 'Nouvelle demande en attente', 'Une demande (#DEM-20260316-69b8848bb235a) est en attente de votre validation.', 'warning', 0, '2026-03-16 22:32:55'),
(112, 2, 'Demande #DEM-20260316-69b8848bb235a - Document signé par le doyen', 'Le doyen a signé votre relevé de notes. \r\n                       Il est maintenant en attente de la signature finale du SGA.', 'success', 1, '2026-03-16 23:20:51'),
(113, 12, 'Document à signer - Demande #DEM-20260316-69b8848bb235a', 'Le document a été signé par le doyen et est en attente de votre signature finale.', 'warning', 0, '2026-03-16 23:20:59'),
(114, 2, 'Demande #DEM-20260316-69b8848bb235a - Progression', 'Votre demande a été validée par Joseph Mukendi (sga).', 'success', 1, '2026-03-16 23:33:52'),
(115, 2, 'Demande #DEM-20260316-69b8848bb235a - Document signé par le doyen', 'Le doyen a signé votre relevé de notes. \r\n                       Il est maintenant en attente de la signature finale du SGA.', 'success', 1, '2026-03-16 23:37:38'),
(116, 12, 'Document à signer - Demande #DEM-20260316-69b8848bb235a', 'Le document a été signé par le doyen et est en attente de votre signature finale.', 'warning', 0, '2026-03-16 23:37:44'),
(117, 2, 'Demande #DEM-20260316-69b8848bb235a - Document finalisé', 'Félicitations ! Votre relevé de notes a été signé par toutes les parties et \r\n                       est maintenant disponible en téléchargement dans votre espace.', 'success', 1, '2026-03-16 23:46:30'),
(118, 5, 'Mise à jour demande #DEM-20260316-69b8848bb235a', 'La demande #DEM-20260316-69b8848bb235a a été finalisée avec succès.', 'info', 1, '2026-03-16 23:46:35'),
(119, 6, 'Mise à jour demande #DEM-20260316-69b8848bb235a', 'La demande #DEM-20260316-69b8848bb235a a été finalisée avec succès.', 'info', 0, '2026-03-16 23:46:39'),
(120, 7, 'Mise à jour demande #DEM-20260316-69b8848bb235a', 'La demande #DEM-20260316-69b8848bb235a a été finalisée avec succès.', 'info', 0, '2026-03-16 23:46:43'),
(121, 8, 'Mise à jour demande #DEM-20260316-69b8848bb235a', 'La demande #DEM-20260316-69b8848bb235a a été finalisée avec succès.', 'info', 0, '2026-03-16 23:46:47'),
(122, 9, 'Mise à jour demande #DEM-20260316-69b8848bb235a', 'La demande #DEM-20260316-69b8848bb235a a été finalisée avec succès.', 'info', 0, '2026-03-16 23:46:52'),
(123, 10, 'Mise à jour demande #DEM-20260316-69b8848bb235a', 'La demande #DEM-20260316-69b8848bb235a a été finalisée avec succès.', 'info', 0, '2026-03-16 23:46:56'),
(124, 11, 'Mise à jour demande #DEM-20260316-69b8848bb235a', 'La demande #DEM-20260316-69b8848bb235a a été finalisée avec succès.', 'info', 0, '2026-03-16 23:47:00'),
(125, 12, 'Mise à jour demande #DEM-20260316-69b8848bb235a', 'La demande #DEM-20260316-69b8848bb235a a été finalisée avec succès.', 'info', 0, '2026-03-16 23:47:04'),
(126, 2, 'Demande créée avec succès', 'Votre demande #DEM-20260317-69b89cd8028da a été créée avec succès. \r\n                   Elle est maintenant en attente de validation par le SAF.', 'success', 1, '2026-03-17 00:14:16'),
(127, 5, 'Nouvelle demande à traiter', 'L\'étudiant DAVID mvunabo a soumis une demande (#DEM-20260317-69b89cd8028da) \r\n                   qui nécessite votre validation.', 'info', 1, '2026-03-17 00:14:20'),
(128, 6, 'Nouvelle demande à traiter', 'L\'étudiant DAVID mvunabo a soumis une demande (#DEM-20260317-69b89cd8028da) \r\n                   qui nécessite votre validation.', 'info', 0, '2026-03-17 00:14:25'),
(129, 2, 'Demande #DEM-20260317-69b89cd8028da - Progression', 'Votre demande a été validée par Pierre Mbaki (saf).', 'success', 1, '2026-03-17 00:14:52'),
(130, 7, 'Nouvelle demande en attente', 'Une demande (#DEM-20260317-69b89cd8028da) est en attente de votre validation.', 'warning', 0, '2026-03-17 00:14:56'),
(131, 8, 'Nouvelle demande en attente', 'Une demande (#DEM-20260317-69b89cd8028da) est en attente de votre validation.', 'warning', 0, '2026-03-17 00:15:02'),
(132, 2, 'Demande #DEM-20260317-69b89cd8028da - Progression', 'Votre demande a été validée par Marie Kabwe (comptable).', 'success', 1, '2026-03-17 00:15:21'),
(133, 9, 'Nouvelle demande en attente', 'Une demande (#DEM-20260317-69b89cd8028da) est en attente de votre validation.', 'warning', 0, '2026-03-17 00:15:25'),
(134, 2, 'Demande #DEM-20260317-69b89cd8028da - Progression', 'Votre demande a été validée par Paul Lubaki (bibliotheque).', 'success', 1, '2026-03-17 00:15:53'),
(135, 10, 'Nouvelle demande en attente', 'Une demande (#DEM-20260317-69b89cd8028da) est en attente de votre validation.', 'warning', 0, '2026-03-17 00:15:58'),
(136, 2, 'Demande #DEM-20260317-69b89cd8028da - Document signé par le doyen', 'Le doyen a signé votre relevé de notes. \r\n                       Il est maintenant en attente de la signature finale du SGA.', 'success', 1, '2026-03-17 00:17:35'),
(137, 12, 'Document à signer - Demande #DEM-20260317-69b89cd8028da', 'Le document a été signé par le doyen et est en attente de votre signature finale.', 'warning', 0, '2026-03-17 00:17:40'),
(138, 2, 'Demande #DEM-20260317-69b89cd8028da - Document finalisé', 'Félicitations ! Votre relevé de notes a été signé par toutes les parties et \r\n                       est maintenant disponible en téléchargement dans votre espace.', 'success', 1, '2026-03-17 00:18:24'),
(139, 5, 'Mise à jour demande #DEM-20260317-69b89cd8028da', 'La demande #DEM-20260317-69b89cd8028da a été finalisée avec succès.', 'info', 1, '2026-03-17 00:18:29'),
(140, 6, 'Mise à jour demande #DEM-20260317-69b89cd8028da', 'La demande #DEM-20260317-69b89cd8028da a été finalisée avec succès.', 'info', 0, '2026-03-17 00:18:34'),
(141, 7, 'Mise à jour demande #DEM-20260317-69b89cd8028da', 'La demande #DEM-20260317-69b89cd8028da a été finalisée avec succès.', 'info', 0, '2026-03-17 00:18:38'),
(142, 8, 'Mise à jour demande #DEM-20260317-69b89cd8028da', 'La demande #DEM-20260317-69b89cd8028da a été finalisée avec succès.', 'info', 0, '2026-03-17 00:18:42'),
(143, 9, 'Mise à jour demande #DEM-20260317-69b89cd8028da', 'La demande #DEM-20260317-69b89cd8028da a été finalisée avec succès.', 'info', 0, '2026-03-17 00:18:47'),
(144, 10, 'Mise à jour demande #DEM-20260317-69b89cd8028da', 'La demande #DEM-20260317-69b89cd8028da a été finalisée avec succès.', 'info', 0, '2026-03-17 00:18:51'),
(145, 11, 'Mise à jour demande #DEM-20260317-69b89cd8028da', 'La demande #DEM-20260317-69b89cd8028da a été finalisée avec succès.', 'info', 0, '2026-03-17 00:18:56'),
(146, 12, 'Mise à jour demande #DEM-20260317-69b89cd8028da', 'La demande #DEM-20260317-69b89cd8028da a été finalisée avec succès.', 'info', 0, '2026-03-17 00:19:01'),
(147, 2, 'Demande #DEM-20260317-69b89cd8028da - Rejetée', 'Votre demande a été rejetée par Joseph Mukendi (sga). \r\n                       Veuillez vérifier les commentaires et soumettre une nouvelle demande.', 'danger', 1, '2026-03-17 00:19:05'),
(148, 11, 'Nouveau dossier honoraire à valider', 'Un dossier honoraire pour david mvunabo \r\n                   (Réf: HON-20260317-69B959C125F90) est en attente de votre validation.', 'info', 0, '2026-03-17 13:40:17'),
(149, 5, 'Paiement effectué - Dossier HON-20260317-69B959C125F90', 'Le paiement du dossier honoraire pour david mvunabo a été effectué.', 'success', 1, '2026-03-17 13:42:21'),
(150, 11, 'Paiement honoraires finalisé', 'Le dossier HON-20260317-69B959C125F90 pour david mvunabo a été payé.', 'info', 0, '2026-03-17 13:42:26'),
(151, 12, 'Paiement honoraires finalisé', 'Le dossier HON-20260317-69B959C125F90 pour david mvunabo a été payé.', 'info', 0, '2026-03-17 13:42:30'),
(152, 2, 'Demande créée avec succès', 'Votre demande #DEM-20260317-69b95e027f731 a été créée avec succès. \r\n                   Elle est maintenant en attente de validation par le SAF.', 'success', 1, '2026-03-17 13:58:26'),
(153, 5, 'Nouvelle demande à traiter', 'L\'étudiant DAVID mvunabo a soumis une demande (#DEM-20260317-69b95e027f731) \r\n                   qui nécessite votre validation.', 'info', 1, '2026-03-17 13:58:26'),
(154, 6, 'Nouvelle demande à traiter', 'L\'étudiant DAVID mvunabo a soumis une demande (#DEM-20260317-69b95e027f731) \r\n                   qui nécessite votre validation.', 'info', 0, '2026-03-17 13:58:26'),
(155, 2, 'Demande #DEM-20260317-69b95e027f731 - Progression', 'Votre demande a été validée par Pierre Mbaki (saf).', 'success', 1, '2026-03-17 14:05:29'),
(156, 7, 'Nouvelle demande en attente', 'Une demande (#DEM-20260317-69b95e027f731) est en attente de votre validation.', 'warning', 0, '2026-03-17 14:05:29'),
(157, 8, 'Nouvelle demande en attente', 'Une demande (#DEM-20260317-69b95e027f731) est en attente de votre validation.', 'warning', 0, '2026-03-17 14:05:29'),
(158, 2, 'Demande #DEM-20260317-69b95e027f731 - Progression', 'Votre demande a été validée par Marie Kabwe (comptable).', 'success', 1, '2026-03-17 14:06:12'),
(159, 9, 'Nouvelle demande en attente', 'Une demande (#DEM-20260317-69b95e027f731) est en attente de votre validation.', 'warning', 0, '2026-03-17 14:06:12'),
(160, 2, 'Demande #DEM-20260317-69b95e027f731 - Progression', 'Votre demande a été validée par Paul Lubaki (bibliotheque).', 'success', 1, '2026-03-17 14:06:43'),
(161, 10, 'Nouvelle demande en attente', 'Une demande (#DEM-20260317-69b95e027f731) est en attente de votre validation.', 'warning', 0, '2026-03-17 14:06:43'),
(162, 2, 'Demande #DEM-20260317-69b95e027f731 - Document signé par le doyen', 'Le doyen a signé votre relevé de notes. \r\n                       Il est maintenant en attente de la signature finale du SGA.', 'success', 1, '2026-03-17 14:08:21'),
(163, 12, 'Document à signer - Demande #DEM-20260317-69b95e027f731', 'Le document a été signé par le doyen et est en attente de votre signature finale.', 'warning', 0, '2026-03-17 14:08:21'),
(164, 2, 'Demande #DEM-20260317-69b95e027f731 - Document finalisé', 'Félicitations ! Votre relevé de notes a été signé par toutes les parties et \r\n                       est maintenant disponible en téléchargement dans votre espace.', 'success', 1, '2026-03-17 14:09:15'),
(165, 5, 'Mise à jour demande #DEM-20260317-69b95e027f731', 'La demande #DEM-20260317-69b95e027f731 a été finalisée avec succès.', 'info', 1, '2026-03-17 14:09:15'),
(166, 6, 'Mise à jour demande #DEM-20260317-69b95e027f731', 'La demande #DEM-20260317-69b95e027f731 a été finalisée avec succès.', 'info', 0, '2026-03-17 14:09:15'),
(167, 7, 'Mise à jour demande #DEM-20260317-69b95e027f731', 'La demande #DEM-20260317-69b95e027f731 a été finalisée avec succès.', 'info', 0, '2026-03-17 14:09:15'),
(168, 8, 'Mise à jour demande #DEM-20260317-69b95e027f731', 'La demande #DEM-20260317-69b95e027f731 a été finalisée avec succès.', 'info', 0, '2026-03-17 14:09:15'),
(169, 9, 'Mise à jour demande #DEM-20260317-69b95e027f731', 'La demande #DEM-20260317-69b95e027f731 a été finalisée avec succès.', 'info', 0, '2026-03-17 14:09:15'),
(170, 10, 'Mise à jour demande #DEM-20260317-69b95e027f731', 'La demande #DEM-20260317-69b95e027f731 a été finalisée avec succès.', 'info', 0, '2026-03-17 14:09:15'),
(171, 11, 'Mise à jour demande #DEM-20260317-69b95e027f731', 'La demande #DEM-20260317-69b95e027f731 a été finalisée avec succès.', 'info', 0, '2026-03-17 14:09:15'),
(172, 12, 'Mise à jour demande #DEM-20260317-69b95e027f731', 'La demande #DEM-20260317-69b95e027f731 a été finalisée avec succès.', 'info', 0, '2026-03-17 14:09:15'),
(173, 2, 'Demande #DEM-20260317-69b95e027f731 - Rejetée', 'Votre demande a été rejetée par Joseph Mukendi (sga). \r\n                       Veuillez vérifier les commentaires et soumettre une nouvelle demande.', 'danger', 1, '2026-03-17 14:09:15'),
(174, 11, 'Nouveau dossier honoraire à valider', 'Un dossier honoraire pour david mvunabo \r\n                   (Réf: HON-20260317-69B961079A391) est en attente de votre validation.', 'info', 0, '2026-03-17 14:11:19'),
(175, 5, 'Paiement effectué - Dossier HON-20260317-69B961079A391', 'Le paiement du dossier honoraire pour david mvunabo a été effectué.', 'success', 1, '2026-03-17 14:14:26'),
(176, 11, 'Paiement honoraires finalisé', 'Le dossier HON-20260317-69B961079A391 pour david mvunabo a été payé.', 'info', 0, '2026-03-17 14:14:26'),
(177, 12, 'Paiement honoraires finalisé', 'Le dossier HON-20260317-69B961079A391 pour david mvunabo a été payé.', 'info', 0, '2026-03-17 14:14:26'),
(178, 1, 'Demande #DEM-20260316-69b8170ba2501 - Progression', 'Votre demande a été validée par Pierre Mbaki (saf).', 'success', 0, '2026-03-17 22:11:51'),
(179, 7, 'Nouvelle demande en attente', 'Une demande (#DEM-20260316-69b8170ba2501) est en attente de votre validation.', 'warning', 0, '2026-03-17 22:11:55'),
(180, 8, 'Nouvelle demande en attente', 'Une demande (#DEM-20260316-69b8170ba2501) est en attente de votre validation.', 'warning', 0, '2026-03-17 22:11:58'),
(181, 2, 'Demande créée avec succès', 'Votre demande #DEM-20260317-69b9d371e2553 a été créée avec succès. \r\n                   Elle est maintenant en attente de validation par le SAF.', 'success', 1, '2026-03-17 22:19:29'),
(182, 5, 'Nouvelle demande à traiter', 'L\'étudiant DAVID mvunabo a soumis une demande (#DEM-20260317-69b9d371e2553) \r\n                   qui nécessite votre validation.', 'info', 0, '2026-03-17 22:19:33'),
(183, 6, 'Nouvelle demande à traiter', 'L\'étudiant DAVID mvunabo a soumis une demande (#DEM-20260317-69b9d371e2553) \r\n                   qui nécessite votre validation.', 'info', 0, '2026-03-17 22:19:37'),
(184, 2, 'Demande #DEM-20260317-69b9d371e2553 - Progression', 'Votre demande a été validée par Pierre Mbaki (saf).', 'success', 1, '2026-03-17 22:20:23'),
(185, 7, 'Nouvelle demande en attente', 'Une demande (#DEM-20260317-69b9d371e2553) est en attente de votre validation.', 'warning', 0, '2026-03-17 22:20:26'),
(186, 8, 'Nouvelle demande en attente', 'Une demande (#DEM-20260317-69b9d371e2553) est en attente de votre validation.', 'warning', 0, '2026-03-17 22:20:30'),
(187, 2, 'Demande #DEM-20260317-69b9d371e2553 - Progression', 'Votre demande a été validée par Marie Kabwe (comptable).', 'success', 1, '2026-03-17 22:20:54'),
(188, 9, 'Nouvelle demande en attente', 'Une demande (#DEM-20260317-69b9d371e2553) est en attente de votre validation.', 'warning', 0, '2026-03-17 22:20:58'),
(189, 2, 'Demande #DEM-20260317-69b9d371e2553 - Progression', 'Votre demande a été validée par Paul Lubaki (bibliotheque).', 'success', 1, '2026-03-17 22:21:33'),
(190, 10, 'Nouvelle demande en attente', 'Une demande (#DEM-20260317-69b9d371e2553) est en attente de votre validation.', 'warning', 0, '2026-03-17 22:21:36'),
(191, 2, 'Demande #DEM-20260317-69b9d371e2553 - Document signé par le doyen', 'Le doyen a signé votre relevé de notes. \r\n                       Il est maintenant en attente de la signature finale du SGA.', 'success', 1, '2026-03-17 22:23:02'),
(192, 12, 'Document à signer - Demande #DEM-20260317-69b9d371e2553', 'Le document a été signé par le doyen et est en attente de votre signature finale.', 'warning', 0, '2026-03-17 22:23:06'),
(193, 2, 'Demande #DEM-20260317-69b9d371e2553 - Document finalisé', 'Félicitations ! Votre relevé de notes a été signé par toutes les parties et \r\n                       est maintenant disponible en téléchargement dans votre espace.', 'success', 1, '2026-03-17 22:23:36'),
(194, 5, 'Mise à jour demande #DEM-20260317-69b9d371e2553', 'La demande #DEM-20260317-69b9d371e2553 a été finalisée avec succès.', 'info', 0, '2026-03-17 22:23:40'),
(195, 6, 'Mise à jour demande #DEM-20260317-69b9d371e2553', 'La demande #DEM-20260317-69b9d371e2553 a été finalisée avec succès.', 'info', 0, '2026-03-17 22:23:43'),
(196, 7, 'Mise à jour demande #DEM-20260317-69b9d371e2553', 'La demande #DEM-20260317-69b9d371e2553 a été finalisée avec succès.', 'info', 0, '2026-03-17 22:23:47'),
(197, 8, 'Mise à jour demande #DEM-20260317-69b9d371e2553', 'La demande #DEM-20260317-69b9d371e2553 a été finalisée avec succès.', 'info', 0, '2026-03-17 22:23:51'),
(198, 9, 'Mise à jour demande #DEM-20260317-69b9d371e2553', 'La demande #DEM-20260317-69b9d371e2553 a été finalisée avec succès.', 'info', 0, '2026-03-17 22:23:54'),
(199, 10, 'Mise à jour demande #DEM-20260317-69b9d371e2553', 'La demande #DEM-20260317-69b9d371e2553 a été finalisée avec succès.', 'info', 0, '2026-03-17 22:23:58'),
(200, 11, 'Mise à jour demande #DEM-20260317-69b9d371e2553', 'La demande #DEM-20260317-69b9d371e2553 a été finalisée avec succès.', 'info', 0, '2026-03-17 22:24:01'),
(201, 12, 'Mise à jour demande #DEM-20260317-69b9d371e2553', 'La demande #DEM-20260317-69b9d371e2553 a été finalisée avec succès.', 'info', 0, '2026-03-17 22:24:04'),
(202, 2, 'Demande #DEM-20260317-69b9d371e2553 - Rejetée', 'Votre demande a été rejetée par Joseph Mukendi (sga). \r\n                       Veuillez vérifier les commentaires et soumettre une nouvelle demande.', 'danger', 1, '2026-03-17 22:24:08'),
(203, 11, 'Nouveau dossier honoraire à valider', 'Un dossier honoraire pour davidK mvunabooO \r\n                   (Réf: HON-20260322-69C05D08F1D3A) est en attente de votre validation.', 'info', 0, '2026-03-22 21:20:09'),
(204, 5, 'Paiement effectué - Dossier HON-20260322-69C05D08F1D3A', 'Le paiement du dossier honoraire pour david mvunabo a été effectué.', 'success', 0, '2026-03-22 21:31:34'),
(205, 11, 'Paiement honoraires finalisé', 'Le dossier HON-20260322-69C05D08F1D3A pour david mvunabo a été payé.', 'info', 0, '2026-03-22 21:31:38'),
(206, 12, 'Paiement honoraires finalisé', 'Le dossier HON-20260322-69C05D08F1D3A pour david mvunabo a été payé.', 'info', 0, '2026-03-22 21:31:42'),
(207, 2, 'Demande créée avec succès', 'Votre demande #DEM-20260330-69ca9ba70c522 a été créée avec succès. \r\n                   Elle est maintenant en attente de validation par le SAF.', 'success', 1, '2026-03-30 15:49:59'),
(208, 5, 'Nouvelle demande à traiter', 'L\'étudiant DAVID mvunabo a soumis une demande (#DEM-20260330-69ca9ba70c522) \r\n                   qui nécessite votre validation.', 'info', 0, '2026-03-30 15:50:04'),
(209, 6, 'Nouvelle demande à traiter', 'L\'étudiant DAVID mvunabo a soumis une demande (#DEM-20260330-69ca9ba70c522) \r\n                   qui nécessite votre validation.', 'info', 0, '2026-03-30 15:50:08'),
(210, 2, 'Demande #DEM-20260330-69ca9ba70c522 - Progression', 'Votre demande a été validée par Pierre Mbaki (saf).', 'success', 1, '2026-03-30 16:22:32'),
(211, 7, 'Nouvelle demande en attente', 'Une demande (#DEM-20260330-69ca9ba70c522) est en attente de votre validation.', 'warning', 0, '2026-03-30 16:22:33'),
(212, 8, 'Nouvelle demande en attente', 'Une demande (#DEM-20260330-69ca9ba70c522) est en attente de votre validation.', 'warning', 0, '2026-03-30 16:22:38'),
(213, 1, 'Demande #DEM-20260316-69b816c2b186b - Rejetée', 'Votre demande a été rejetée par Pierre Mbaki (saf). \r\n                       Veuillez vérifier les commentaires et soumettre une nouvelle demande.', 'danger', 0, '2026-03-30 16:22:52'),
(214, 2, 'Demande #DEM-20260316-69b8132b7ba75 - Rejetée', 'Votre demande a été rejetée par Pierre Mbaki (saf). \r\n                       Veuillez vérifier les commentaires et soumettre une nouvelle demande.', 'danger', 1, '2026-03-30 16:24:06'),
(215, 2, 'Demande #DEM-20260330-69ca9ba70c522 - Progression', 'Votre demande a été validée par Marie Kabwe (comptable).', 'success', 0, '2026-03-30 21:51:49'),
(216, 9, 'Nouvelle demande en attente', 'Une demande (#DEM-20260330-69ca9ba70c522) est en attente de votre validation.', 'warning', 0, '2026-03-30 21:51:53'),
(217, 2, 'Demande #DEM-20260330-69ca9ba70c522 - Progression', 'Votre demande a été validée par Paul Lubaki (bibliotheque).', 'success', 0, '2026-03-30 21:53:07'),
(218, 10, 'Nouvelle demande en attente', 'Une demande (#DEM-20260330-69ca9ba70c522) est en attente de votre validation.', 'warning', 0, '2026-03-30 21:53:12'),
(219, 2, 'Demande #DEM-20260330-69ca9ba70c522 - Rejetée', 'Votre demande a été rejetée par Jean-Pierre Kalonji (doyen). Motif: perimé', 'danger', 0, '2026-03-30 22:14:21'),
(220, 2, 'Demande créée avec succès', 'Votre demande #DEM-20260331-69caf64095a50 a été créée avec succès. \r\n                   Elle est maintenant en attente de validation par le SAF.', 'success', 0, '2026-03-30 22:16:32'),
(221, 5, 'Nouvelle demande à traiter', 'L\'étudiant DAVID mvunabo a soumis une demande (#DEM-20260331-69caf64095a50) \r\n                   qui nécessite votre validation.', 'info', 0, '2026-03-30 22:16:32'),
(222, 6, 'Nouvelle demande à traiter', 'L\'étudiant DAVID mvunabo a soumis une demande (#DEM-20260331-69caf64095a50) \r\n                   qui nécessite votre validation.', 'info', 0, '2026-03-30 22:16:32'),
(223, 2, 'Demande #DEM-20260331-69caf64095a50 - Progression', 'Votre demande a été validée par Pierre Mbaki (saf).', 'success', 0, '2026-03-30 22:17:57'),
(224, 7, 'Nouvelle demande en attente', 'Une demande (#DEM-20260331-69caf64095a50) est en attente de votre validation.', 'warning', 0, '2026-03-30 22:17:57'),
(225, 8, 'Nouvelle demande en attente', 'Une demande (#DEM-20260331-69caf64095a50) est en attente de votre validation.', 'warning', 0, '2026-03-30 22:17:57'),
(226, 2, 'Demande #DEM-20260331-69caf64095a50 - Progression', 'Votre demande a été validée par Marie Kabwe (comptable).', 'success', 0, '2026-03-30 22:18:11'),
(227, 9, 'Nouvelle demande en attente', 'Une demande (#DEM-20260331-69caf64095a50) est en attente de votre validation.', 'warning', 0, '2026-03-30 22:18:11'),
(228, 2, 'Demande #DEM-20260331-69caf64095a50 - Progression', 'Votre demande a été validée par Paul Lubaki (bibliotheque).', 'success', 0, '2026-03-30 22:18:25'),
(229, 10, 'Nouvelle demande en attente', 'Une demande (#DEM-20260331-69caf64095a50) est en attente de votre validation.', 'warning', 0, '2026-03-30 22:18:25'),
(230, 2, 'Demande #DEM-20260331-69caf64095a50 - Document signé par le doyen', 'Le doyen a signé votre relevé de notes. \r\n                       Il est maintenant en attente de la signature finale du SGA.', 'success', 0, '2026-03-30 22:20:34'),
(231, 12, 'Document à signer - Demande #DEM-20260331-69caf64095a50', 'Le document a été signé par le doyen et est en attente de votre signature finale.', 'warning', 0, '2026-03-30 22:20:34'),
(232, 2, 'Demande #DEM-20260331-69caf64095a50 - Document finalisé', 'Félicitations ! Votre relevé de notes a été signé par toutes les parties et \r\n                       est maintenant disponible en téléchargement dans votre espace.', 'success', 0, '2026-03-30 22:21:41'),
(233, 5, 'Mise à jour demande #DEM-20260331-69caf64095a50', 'La demande #DEM-20260331-69caf64095a50 a été finalisée avec succès.', 'info', 0, '2026-03-30 22:21:41'),
(234, 6, 'Mise à jour demande #DEM-20260331-69caf64095a50', 'La demande #DEM-20260331-69caf64095a50 a été finalisée avec succès.', 'info', 0, '2026-03-30 22:21:41'),
(235, 7, 'Mise à jour demande #DEM-20260331-69caf64095a50', 'La demande #DEM-20260331-69caf64095a50 a été finalisée avec succès.', 'info', 0, '2026-03-30 22:21:41'),
(236, 8, 'Mise à jour demande #DEM-20260331-69caf64095a50', 'La demande #DEM-20260331-69caf64095a50 a été finalisée avec succès.', 'info', 0, '2026-03-30 22:21:41'),
(237, 9, 'Mise à jour demande #DEM-20260331-69caf64095a50', 'La demande #DEM-20260331-69caf64095a50 a été finalisée avec succès.', 'info', 0, '2026-03-30 22:21:41'),
(238, 10, 'Mise à jour demande #DEM-20260331-69caf64095a50', 'La demande #DEM-20260331-69caf64095a50 a été finalisée avec succès.', 'info', 0, '2026-03-30 22:21:41'),
(239, 11, 'Mise à jour demande #DEM-20260331-69caf64095a50', 'La demande #DEM-20260331-69caf64095a50 a été finalisée avec succès.', 'info', 0, '2026-03-30 22:21:41'),
(240, 12, 'Mise à jour demande #DEM-20260331-69caf64095a50', 'La demande #DEM-20260331-69caf64095a50 a été finalisée avec succès.', 'info', 0, '2026-03-30 22:21:41'),
(241, 2, 'Demande #DEM-20260331-69caf64095a50 - Rejetée', 'Votre demande a été rejetée par Joseph Mukendi (sga). Motif: Document finalisé et signé', 'danger', 0, '2026-03-30 22:21:41'),
(242, 11, 'Nouveau dossier honoraire à valider', 'Un dossier honoraire pour davidK mvunabooO \r\n                   (Réf: HON-20260331-69CAF8269D3EC) est en attente de votre validation.', 'info', 0, '2026-03-30 22:24:38'),
(243, 12, 'Nouveau dossier honoraire à traiter - HON-20260331-69CAF8269D3EC', 'Un dossier honoraire (Réf: HON-20260331-69CAF8269D3EC) pour david mvunabo a été validé par le Doyen et est en attente de votre validation.', 'warning', 0, '2026-03-30 22:26:55'),
(244, 5, 'Évolution dossier HON-20260331-69CAF8269D3EC', 'Le dossier honoraire (Réf: HON-20260331-69CAF8269D3EC) pour david mvunabo a été validé par Doyen. Nouveau statut: En attente de validation du SGA', 'info', 0, '2026-03-30 22:26:55'),
(245, 6, 'Évolution dossier HON-20260331-69CAF8269D3EC', 'Le dossier honoraire (Réf: HON-20260331-69CAF8269D3EC) pour david mvunabo a été validé par Doyen. Nouveau statut: En attente de validation du SGA', 'info', 0, '2026-03-30 22:26:55'),
(246, 12, 'Évolution dossier HON-20260331-69CAF8269D3EC', 'Le dossier honoraire (Réf: HON-20260331-69CAF8269D3EC) pour david mvunabo a été validé par Doyen. Nouveau statut: En attente de validation du SGA', 'info', 0, '2026-03-30 22:26:55'),
(247, 13, 'Évolution dossier HON-20260331-69CAF8269D3EC', 'Le dossier honoraire (Réf: HON-20260331-69CAF8269D3EC) pour david mvunabo a été validé par Doyen. Nouveau statut: En attente de validation du SGA', 'info', 0, '2026-03-30 22:26:55'),
(248, 14, 'Évolution dossier HON-20260331-69CAF8269D3EC', 'Le dossier honoraire (Réf: HON-20260331-69CAF8269D3EC) pour david mvunabo a été validé par Doyen. Nouveau statut: En attente de validation du SGA', 'info', 0, '2026-03-30 22:26:55'),
(249, 13, 'Nouveau dossier honoraire à traiter - HON-20260331-69CAF8269D3EC', 'Un dossier honoraire (Réf: HON-20260331-69CAF8269D3EC) pour david mvunabo a été validé par le SGA et nécessite votre validation budgétaire.', 'warning', 0, '2026-03-30 22:27:25'),
(250, 5, 'Évolution dossier HON-20260331-69CAF8269D3EC', 'Le dossier honoraire (Réf: HON-20260331-69CAF8269D3EC) pour david mvunabo a été validé par Secrétaire Général Académique (SGA). Nouveau statut: En attente de validation de l\'Administrateur du Budget', 'info', 0, '2026-03-30 22:27:25'),
(251, 6, 'Évolution dossier HON-20260331-69CAF8269D3EC', 'Le dossier honoraire (Réf: HON-20260331-69CAF8269D3EC) pour david mvunabo a été validé par Secrétaire Général Académique (SGA). Nouveau statut: En attente de validation de l\'Administrateur du Budget', 'info', 0, '2026-03-30 22:27:25'),
(252, 11, 'Évolution dossier HON-20260331-69CAF8269D3EC', 'Le dossier honoraire (Réf: HON-20260331-69CAF8269D3EC) pour david mvunabo a été validé par Secrétaire Général Académique (SGA). Nouveau statut: En attente de validation de l\'Administrateur du Budget', 'info', 0, '2026-03-30 22:27:25'),
(253, 13, 'Évolution dossier HON-20260331-69CAF8269D3EC', 'Le dossier honoraire (Réf: HON-20260331-69CAF8269D3EC) pour david mvunabo a été validé par Secrétaire Général Académique (SGA). Nouveau statut: En attente de validation de l\'Administrateur du Budget', 'info', 0, '2026-03-30 22:27:25'),
(254, 14, 'Évolution dossier HON-20260331-69CAF8269D3EC', 'Le dossier honoraire (Réf: HON-20260331-69CAF8269D3EC) pour david mvunabo a été validé par Secrétaire Général Académique (SGA). Nouveau statut: En attente de validation de l\'Administrateur du Budget', 'info', 0, '2026-03-30 22:27:25'),
(255, 14, 'Nouveau dossier honoraire à traiter - HON-20260331-69CAF8269D3EC', 'Un dossier honoraire (Réf: HON-20260331-69CAF8269D3EC) pour david mvunabo, validé par l\'Administrateur du Budget, est en attente de votre validation finale.', 'warning', 0, '2026-03-30 22:27:48'),
(256, 5, 'Évolution dossier HON-20260331-69CAF8269D3EC', 'Le dossier honoraire (Réf: HON-20260331-69CAF8269D3EC) pour david mvunabo a été validé par Administrateur du Budget. Nouveau statut: En attente de validation du Recteur', 'info', 0, '2026-03-30 22:27:48'),
(257, 6, 'Évolution dossier HON-20260331-69CAF8269D3EC', 'Le dossier honoraire (Réf: HON-20260331-69CAF8269D3EC) pour david mvunabo a été validé par Administrateur du Budget. Nouveau statut: En attente de validation du Recteur', 'info', 0, '2026-03-30 22:27:48'),
(258, 11, 'Évolution dossier HON-20260331-69CAF8269D3EC', 'Le dossier honoraire (Réf: HON-20260331-69CAF8269D3EC) pour david mvunabo a été validé par Administrateur du Budget. Nouveau statut: En attente de validation du Recteur', 'info', 0, '2026-03-30 22:27:48'),
(259, 12, 'Évolution dossier HON-20260331-69CAF8269D3EC', 'Le dossier honoraire (Réf: HON-20260331-69CAF8269D3EC) pour david mvunabo a été validé par Administrateur du Budget. Nouveau statut: En attente de validation du Recteur', 'info', 0, '2026-03-30 22:27:48'),
(260, 14, 'Évolution dossier HON-20260331-69CAF8269D3EC', 'Le dossier honoraire (Réf: HON-20260331-69CAF8269D3EC) pour david mvunabo a été validé par Administrateur du Budget. Nouveau statut: En attente de validation du Recteur', 'info', 0, '2026-03-30 22:27:48'),
(261, 7, 'Nouveau dossier honoraire à traiter - HON-20260331-69CAF8269D3EC', 'Un dossier honoraire (Réf: HON-20260331-69CAF8269D3EC) pour david mvunabo a été validé par le Recteur et est prêt pour le paiement.', 'warning', 0, '2026-03-30 22:28:10'),
(262, 8, 'Nouveau dossier honoraire à traiter - HON-20260331-69CAF8269D3EC', 'Un dossier honoraire (Réf: HON-20260331-69CAF8269D3EC) pour david mvunabo a été validé par le Recteur et est prêt pour le paiement.', 'warning', 0, '2026-03-30 22:28:10'),
(263, 5, 'Évolution dossier HON-20260331-69CAF8269D3EC', 'Le dossier honoraire (Réf: HON-20260331-69CAF8269D3EC) pour david mvunabo a été validé par Recteur. Nouveau statut: En attente de paiement', 'info', 0, '2026-03-30 22:28:10'),
(264, 6, 'Évolution dossier HON-20260331-69CAF8269D3EC', 'Le dossier honoraire (Réf: HON-20260331-69CAF8269D3EC) pour david mvunabo a été validé par Recteur. Nouveau statut: En attente de paiement', 'info', 0, '2026-03-30 22:28:10'),
(265, 11, 'Évolution dossier HON-20260331-69CAF8269D3EC', 'Le dossier honoraire (Réf: HON-20260331-69CAF8269D3EC) pour david mvunabo a été validé par Recteur. Nouveau statut: En attente de paiement', 'info', 0, '2026-03-30 22:28:10');
INSERT INTO `notifications` (`id`, `user_id`, `titre`, `message`, `type`, `est_lu`, `date_creation`) VALUES
(266, 12, 'Évolution dossier HON-20260331-69CAF8269D3EC', 'Le dossier honoraire (Réf: HON-20260331-69CAF8269D3EC) pour david mvunabo a été validé par Recteur. Nouveau statut: En attente de paiement', 'info', 0, '2026-03-30 22:28:10'),
(267, 13, 'Évolution dossier HON-20260331-69CAF8269D3EC', 'Le dossier honoraire (Réf: HON-20260331-69CAF8269D3EC) pour david mvunabo a été validé par Recteur. Nouveau statut: En attente de paiement', 'info', 0, '2026-03-30 22:28:11'),
(268, 5, 'Paiement effectué - Dossier HON-20260331-69CAF8269D3EC', 'Le paiement du dossier honoraire pour david mvunabo a été effectué.', 'success', 0, '2026-03-30 22:29:14'),
(269, 11, 'Paiement honoraires finalisé', 'Le dossier HON-20260331-69CAF8269D3EC pour david mvunabo a été payé.', 'info', 0, '2026-03-30 22:29:14'),
(270, 12, 'Paiement honoraires finalisé', 'Le dossier HON-20260331-69CAF8269D3EC pour david mvunabo a été payé.', 'info', 0, '2026-03-30 22:29:14'),
(271, 2, 'Demande créée avec succès', 'Votre demande #DEM-20260403-69cfc151a93ba a été créée avec succès. \r\n                   Elle est maintenant en attente de validation par le SAF.', 'success', 0, '2026-04-03 13:32:01'),
(272, 5, 'Nouvelle demande à traiter', 'L\'étudiant DAVID mvunabo a soumis une demande (#DEM-20260403-69cfc151a93ba) \r\n                   qui nécessite votre validation.', 'info', 0, '2026-04-03 13:32:02'),
(273, 6, 'Nouvelle demande à traiter', 'L\'étudiant DAVID mvunabo a soumis une demande (#DEM-20260403-69cfc151a93ba) \r\n                   qui nécessite votre validation.', 'info', 0, '2026-04-03 13:32:02'),
(274, 2, 'Demande créée avec succès', 'Votre demande #DEM-20260403-69d0278fcdba9 a été créée avec succès. \r\n                   Elle est maintenant en attente de validation par le SAF.', 'success', 0, '2026-04-03 20:48:15'),
(275, 5, 'Nouvelle demande à traiter', 'L\'étudiant DAVID mvunabo a soumis une demande (#DEM-20260403-69d0278fcdba9) \r\n                   qui nécessite votre validation.', 'info', 0, '2026-04-03 20:48:15'),
(276, 6, 'Nouvelle demande à traiter', 'L\'étudiant DAVID mvunabo a soumis une demande (#DEM-20260403-69d0278fcdba9) \r\n                   qui nécessite votre validation.', 'info', 0, '2026-04-03 20:48:15'),
(277, 16, 'Demande créée avec succès', 'Votre demande #DEM-20260403-69d0293728303 a été créée avec succès. \r\n                   Elle est maintenant en attente de validation par le SAF.', 'success', 0, '2026-04-03 20:55:19'),
(278, 5, 'Nouvelle demande à traiter', 'L\'étudiant rosalie muhya a soumis une demande (#DEM-20260403-69d0293728303) \r\n                   qui nécessite votre validation.', 'info', 0, '2026-04-03 20:55:24'),
(279, 6, 'Nouvelle demande à traiter', 'L\'étudiant rosalie muhya a soumis une demande (#DEM-20260403-69d0293728303) \r\n                   qui nécessite votre validation.', 'info', 0, '2026-04-03 20:55:29'),
(280, 16, 'Demande créée avec succès', 'Votre demande #DEM-20260403-69d02a1700264 a été créée avec succès. \r\n                   Elle est maintenant en attente de validation par le SAF.', 'success', 0, '2026-04-03 20:59:03'),
(281, 5, 'Nouvelle demande à traiter', 'L\'étudiant rosalie muhya a soumis une demande (#DEM-20260403-69d02a1700264) \r\n                   qui nécessite votre validation.', 'info', 0, '2026-04-03 20:59:08'),
(282, 6, 'Nouvelle demande à traiter', 'L\'étudiant rosalie muhya a soumis une demande (#DEM-20260403-69d02a1700264) \r\n                   qui nécessite votre validation.', 'info', 0, '2026-04-03 20:59:13'),
(283, 16, 'Demande #DEM-20260403-69d02a1700264 - Progression', 'Votre demande a été validée par Pierre Mbaki (saf).', 'success', 0, '2026-04-03 21:00:02'),
(284, 7, 'Nouvelle demande en attente', 'Une demande (#DEM-20260403-69d02a1700264) est en attente de votre validation.', 'warning', 0, '2026-04-03 21:00:07'),
(285, 8, 'Nouvelle demande en attente', 'Une demande (#DEM-20260403-69d02a1700264) est en attente de votre validation.', 'warning', 0, '2026-04-03 21:00:12'),
(286, 16, 'Demande #DEM-20260403-69d02a1700264 - Progression', 'Votre demande a été validée par Marie Kabwe (comptable).', 'success', 0, '2026-04-03 21:03:57'),
(287, 9, 'Nouvelle demande en attente', 'Une demande (#DEM-20260403-69d02a1700264) est en attente de votre validation.', 'warning', 0, '2026-04-03 21:04:02'),
(288, 16, 'Demande #DEM-20260403-69d02a1700264 - Progression', 'Votre demande a été validée par Paul Lubaki (bibliotheque).', 'success', 0, '2026-04-03 21:04:22'),
(289, 10, 'Nouvelle demande en attente', 'Une demande (#DEM-20260403-69d02a1700264) est en attente de votre validation.', 'warning', 0, '2026-04-03 21:04:27'),
(290, 16, 'Demande créée avec succès', 'Votre demande #DEM-20260403-69d02c0817854 a été créée avec succès. \r\n                   Elle est maintenant en attente de validation par le SAF.', 'success', 0, '2026-04-03 21:07:20'),
(291, 5, 'Nouvelle demande à traiter', 'L\'étudiant rosalie muhya a soumis une demande (#DEM-20260403-69d02c0817854) \r\n                   qui nécessite votre validation.', 'info', 0, '2026-04-03 21:07:24'),
(292, 6, 'Nouvelle demande à traiter', 'L\'étudiant rosalie muhya a soumis une demande (#DEM-20260403-69d02c0817854) \r\n                   qui nécessite votre validation.', 'info', 0, '2026-04-03 21:07:29'),
(293, 16, 'Demande #DEM-20260403-69d02c0817854 - Progression', 'Votre demande a été validée par Pierre Mbaki (saf).', 'success', 0, '2026-04-03 21:09:40'),
(294, 7, 'Nouvelle demande en attente', 'Une demande (#DEM-20260403-69d02c0817854) est en attente de votre validation.', 'warning', 0, '2026-04-03 21:10:01'),
(295, 8, 'Nouvelle demande en attente', 'Une demande (#DEM-20260403-69d02c0817854) est en attente de votre validation.', 'warning', 0, '2026-04-03 21:10:06'),
(296, 16, 'Demande #DEM-20260403-69d02c0817854 - Progression', 'Votre demande a été validée par Marie Kabwe (comptable).', 'success', 0, '2026-04-03 21:10:33'),
(297, 9, 'Nouvelle demande en attente', 'Une demande (#DEM-20260403-69d02c0817854) est en attente de votre validation.', 'warning', 0, '2026-04-03 21:10:39'),
(298, 16, 'Demande #DEM-20260403-69d02c0817854 - Progression', 'Votre demande a été validée par Paul Lubaki (bibliotheque).', 'success', 0, '2026-04-03 21:12:44'),
(299, 10, 'Nouvelle demande en attente', 'Une demande (#DEM-20260403-69d02c0817854) est en attente de votre validation.', 'warning', 0, '2026-04-03 21:12:49'),
(300, 16, 'Demande #DEM-20260403-69d02c0817854 - Document signé par le doyen', 'Le doyen a signé votre relevé de notes. \r\n                       Il est maintenant en attente de la signature finale du SGA.', 'success', 0, '2026-04-03 21:15:12'),
(301, 12, 'Document à signer - Demande #DEM-20260403-69d02c0817854', 'Le document a été signé par le doyen et est en attente de votre signature finale.', 'warning', 0, '2026-04-03 21:15:17'),
(302, 16, 'Demande #DEM-20260403-69d02c0817854 - Document finalisé', 'Félicitations ! Votre relevé de notes a été signé par toutes les parties et \r\n                       est maintenant disponible en téléchargement dans votre espace.', 'success', 0, '2026-04-03 21:16:16'),
(303, 5, 'Mise à jour demande #DEM-20260403-69d02c0817854', 'La demande #DEM-20260403-69d02c0817854 a été finalisée avec succès.', 'info', 0, '2026-04-03 21:16:37'),
(304, 6, 'Mise à jour demande #DEM-20260403-69d02c0817854', 'La demande #DEM-20260403-69d02c0817854 a été finalisée avec succès.', 'info', 0, '2026-04-03 21:16:42'),
(305, 7, 'Mise à jour demande #DEM-20260403-69d02c0817854', 'La demande #DEM-20260403-69d02c0817854 a été finalisée avec succès.', 'info', 0, '2026-04-03 21:16:47'),
(306, 8, 'Mise à jour demande #DEM-20260403-69d02c0817854', 'La demande #DEM-20260403-69d02c0817854 a été finalisée avec succès.', 'info', 0, '2026-04-03 21:16:52'),
(307, 9, 'Mise à jour demande #DEM-20260403-69d02c0817854', 'La demande #DEM-20260403-69d02c0817854 a été finalisée avec succès.', 'info', 0, '2026-04-03 21:17:12'),
(308, 10, 'Mise à jour demande #DEM-20260403-69d02c0817854', 'La demande #DEM-20260403-69d02c0817854 a été finalisée avec succès.', 'info', 0, '2026-04-03 21:17:19'),
(309, 11, 'Mise à jour demande #DEM-20260403-69d02c0817854', 'La demande #DEM-20260403-69d02c0817854 a été finalisée avec succès.', 'info', 0, '2026-04-03 21:17:33'),
(310, 12, 'Mise à jour demande #DEM-20260403-69d02c0817854', 'La demande #DEM-20260403-69d02c0817854 a été finalisée avec succès.', 'info', 0, '2026-04-03 21:17:37'),
(311, 16, 'Demande #DEM-20260403-69d02c0817854 - Rejetée', 'Votre demande a été rejetée par Joseph Mukendi (sga). Motif: Document finalisé et signé', 'danger', 0, '2026-04-03 21:17:44'),
(312, 11, 'Nouveau dossier honoraire à valider', 'Un dossier honoraire pour MUTABAZI MUHHYA \r\n                   (Réf: HON-20260403-69D03047CA799) est en attente de votre validation.', 'info', 0, '2026-04-03 21:25:27'),
(313, 11, 'Nouveau dossier honoraire à valider', 'Un dossier honoraire pour MUTABAZI MUHHYA \r\n                   (Réf: HON-20260403-69D030FF29F97) est en attente de votre validation.', 'info', 0, '2026-04-03 21:28:31'),
(314, 12, 'Nouveau dossier honoraire à traiter - HON-20260316-69B813362D5FF', 'Un dossier honoraire (Réf: HON-20260316-69B813362D5FF) pour Enseignant Test a été validé par le Doyen et est en attente de votre validation.', 'warning', 0, '2026-04-03 21:30:06'),
(315, 5, 'Évolution dossier HON-20260316-69B813362D5FF', 'Le dossier honoraire (Réf: HON-20260316-69B813362D5FF) pour Enseignant Test a été validé par Doyen. Nouveau statut: En attente de validation du SGA', 'info', 0, '2026-04-03 21:30:16'),
(316, 6, 'Évolution dossier HON-20260316-69B813362D5FF', 'Le dossier honoraire (Réf: HON-20260316-69B813362D5FF) pour Enseignant Test a été validé par Doyen. Nouveau statut: En attente de validation du SGA', 'info', 0, '2026-04-03 21:30:21'),
(317, 12, 'Évolution dossier HON-20260316-69B813362D5FF', 'Le dossier honoraire (Réf: HON-20260316-69B813362D5FF) pour Enseignant Test a été validé par Doyen. Nouveau statut: En attente de validation du SGA', 'info', 0, '2026-04-03 21:30:25'),
(318, 13, 'Évolution dossier HON-20260316-69B813362D5FF', 'Le dossier honoraire (Réf: HON-20260316-69B813362D5FF) pour Enseignant Test a été validé par Doyen. Nouveau statut: En attente de validation du SGA', 'info', 0, '2026-04-03 21:30:32'),
(319, 14, 'Évolution dossier HON-20260316-69B813362D5FF', 'Le dossier honoraire (Réf: HON-20260316-69B813362D5FF) pour Enseignant Test a été validé par Doyen. Nouveau statut: En attente de validation du SGA', 'info', 0, '2026-04-03 21:30:36'),
(320, 13, 'Nouveau dossier honoraire à traiter - HON-20260316-69B813362D5FF', 'Un dossier honoraire (Réf: HON-20260316-69B813362D5FF) pour Enseignant Test a été validé par le SGA et nécessite votre validation budgétaire.', 'warning', 0, '2026-04-03 21:31:17'),
(321, 5, 'Évolution dossier HON-20260316-69B813362D5FF', 'Le dossier honoraire (Réf: HON-20260316-69B813362D5FF) pour Enseignant Test a été validé par Secrétaire Général Académique (SGA). Nouveau statut: En attente de validation de l\'Administrateur du Budget', 'info', 0, '2026-04-03 21:31:26'),
(322, 6, 'Évolution dossier HON-20260316-69B813362D5FF', 'Le dossier honoraire (Réf: HON-20260316-69B813362D5FF) pour Enseignant Test a été validé par Secrétaire Général Académique (SGA). Nouveau statut: En attente de validation de l\'Administrateur du Budget', 'info', 0, '2026-04-03 21:31:31'),
(323, 11, 'Évolution dossier HON-20260316-69B813362D5FF', 'Le dossier honoraire (Réf: HON-20260316-69B813362D5FF) pour Enseignant Test a été validé par Secrétaire Général Académique (SGA). Nouveau statut: En attente de validation de l\'Administrateur du Budget', 'info', 0, '2026-04-03 21:31:35'),
(324, 13, 'Évolution dossier HON-20260316-69B813362D5FF', 'Le dossier honoraire (Réf: HON-20260316-69B813362D5FF) pour Enseignant Test a été validé par Secrétaire Général Académique (SGA). Nouveau statut: En attente de validation de l\'Administrateur du Budget', 'info', 0, '2026-04-03 21:31:40'),
(325, 14, 'Évolution dossier HON-20260316-69B813362D5FF', 'Le dossier honoraire (Réf: HON-20260316-69B813362D5FF) pour Enseignant Test a été validé par Secrétaire Général Académique (SGA). Nouveau statut: En attente de validation de l\'Administrateur du Budget', 'info', 0, '2026-04-03 21:32:01'),
(326, 14, 'Nouveau dossier honoraire à traiter - HON-20260316-69B813362D5FF', 'Un dossier honoraire (Réf: HON-20260316-69B813362D5FF) pour Enseignant Test, validé par l\'Administrateur du Budget, est en attente de votre validation finale.', 'warning', 0, '2026-04-03 21:32:49'),
(327, 5, 'Évolution dossier HON-20260316-69B813362D5FF', 'Le dossier honoraire (Réf: HON-20260316-69B813362D5FF) pour Enseignant Test a été validé par Administrateur du Budget. Nouveau statut: En attente de validation du Recteur', 'info', 0, '2026-04-03 21:33:17'),
(328, 6, 'Évolution dossier HON-20260316-69B813362D5FF', 'Le dossier honoraire (Réf: HON-20260316-69B813362D5FF) pour Enseignant Test a été validé par Administrateur du Budget. Nouveau statut: En attente de validation du Recteur', 'info', 0, '2026-04-03 21:33:21'),
(329, 11, 'Évolution dossier HON-20260316-69B813362D5FF', 'Le dossier honoraire (Réf: HON-20260316-69B813362D5FF) pour Enseignant Test a été validé par Administrateur du Budget. Nouveau statut: En attente de validation du Recteur', 'info', 0, '2026-04-03 21:33:42'),
(330, 12, 'Évolution dossier HON-20260316-69B813362D5FF', 'Le dossier honoraire (Réf: HON-20260316-69B813362D5FF) pour Enseignant Test a été validé par Administrateur du Budget. Nouveau statut: En attente de validation du Recteur', 'info', 0, '2026-04-03 21:33:51'),
(331, 14, 'Évolution dossier HON-20260316-69B813362D5FF', 'Le dossier honoraire (Réf: HON-20260316-69B813362D5FF) pour Enseignant Test a été validé par Administrateur du Budget. Nouveau statut: En attente de validation du Recteur', 'info', 0, '2026-04-03 21:33:57'),
(332, 7, 'Nouveau dossier honoraire à traiter - HON-20260316-69B813362D5FF', 'Un dossier honoraire (Réf: HON-20260316-69B813362D5FF) pour Enseignant Test a été validé par le Recteur et est prêt pour le paiement.', 'warning', 0, '2026-04-03 21:34:32'),
(333, 8, 'Nouveau dossier honoraire à traiter - HON-20260316-69B813362D5FF', 'Un dossier honoraire (Réf: HON-20260316-69B813362D5FF) pour Enseignant Test a été validé par le Recteur et est prêt pour le paiement.', 'warning', 0, '2026-04-03 21:34:41'),
(334, 5, 'Évolution dossier HON-20260316-69B813362D5FF', 'Le dossier honoraire (Réf: HON-20260316-69B813362D5FF) pour Enseignant Test a été validé par Recteur. Nouveau statut: En attente de paiement', 'info', 0, '2026-04-03 21:35:07'),
(335, 6, 'Évolution dossier HON-20260316-69B813362D5FF', 'Le dossier honoraire (Réf: HON-20260316-69B813362D5FF) pour Enseignant Test a été validé par Recteur. Nouveau statut: En attente de paiement', 'info', 0, '2026-04-03 21:35:13'),
(336, 11, 'Évolution dossier HON-20260316-69B813362D5FF', 'Le dossier honoraire (Réf: HON-20260316-69B813362D5FF) pour Enseignant Test a été validé par Recteur. Nouveau statut: En attente de paiement', 'info', 0, '2026-04-03 21:35:18'),
(337, 12, 'Évolution dossier HON-20260316-69B813362D5FF', 'Le dossier honoraire (Réf: HON-20260316-69B813362D5FF) pour Enseignant Test a été validé par Recteur. Nouveau statut: En attente de paiement', 'info', 0, '2026-04-03 21:35:22'),
(338, 13, 'Évolution dossier HON-20260316-69B813362D5FF', 'Le dossier honoraire (Réf: HON-20260316-69B813362D5FF) pour Enseignant Test a été validé par Recteur. Nouveau statut: En attente de paiement', 'info', 0, '2026-04-03 21:35:26'),
(339, 5, 'Paiement effectué - Dossier HON-20260316-69B813362D5FF', 'Le paiement du dossier honoraire pour Enseignant Test a été effectué.', 'success', 0, '2026-04-03 21:36:34'),
(340, 11, 'Paiement honoraires finalisé', 'Le dossier HON-20260316-69B813362D5FF pour Enseignant Test a été payé.', 'info', 0, '2026-04-03 21:36:40'),
(341, 12, 'Paiement honoraires finalisé', 'Le dossier HON-20260316-69B813362D5FF pour Enseignant Test a été payé.', 'info', 0, '2026-04-03 21:36:46'),
(342, 13, 'Nouveau dossier honoraire à traiter - HON-2024-003', 'Un dossier honoraire (Réf: HON-2024-003) pour Charles Ilunga a été validé par le SGA et nécessite votre validation budgétaire.', 'warning', 0, '2026-04-04 12:25:39'),
(343, 5, 'Évolution dossier HON-2024-003', 'Le dossier honoraire (Réf: HON-2024-003) pour Charles Ilunga a été validé par Secrétaire Général Académique (SGA). Nouveau statut: En attente de validation de l\'Administrateur du Budget', 'info', 0, '2026-04-04 12:26:01'),
(344, 6, 'Évolution dossier HON-2024-003', 'Le dossier honoraire (Réf: HON-2024-003) pour Charles Ilunga a été validé par Secrétaire Général Académique (SGA). Nouveau statut: En attente de validation de l\'Administrateur du Budget', 'info', 0, '2026-04-04 12:26:10'),
(345, 11, 'Évolution dossier HON-2024-003', 'Le dossier honoraire (Réf: HON-2024-003) pour Charles Ilunga a été validé par Secrétaire Général Académique (SGA). Nouveau statut: En attente de validation de l\'Administrateur du Budget', 'info', 0, '2026-04-04 12:26:21'),
(346, 13, 'Évolution dossier HON-2024-003', 'Le dossier honoraire (Réf: HON-2024-003) pour Charles Ilunga a été validé par Secrétaire Général Académique (SGA). Nouveau statut: En attente de validation de l\'Administrateur du Budget', 'info', 0, '2026-04-04 12:26:28'),
(347, 14, 'Évolution dossier HON-2024-003', 'Le dossier honoraire (Réf: HON-2024-003) pour Charles Ilunga a été validé par Secrétaire Général Académique (SGA). Nouveau statut: En attente de validation de l\'Administrateur du Budget', 'info', 0, '2026-04-04 12:26:40');

-- --------------------------------------------------------

--
-- Structure de la table `paiements_honoraires`
--

CREATE TABLE `paiements_honoraires` (
  `id` int(11) NOT NULL,
  `dossier_id` int(11) NOT NULL,
  `montant` decimal(10,2) NOT NULL,
  `mode_paiement` enum('especes','cheque','virement','mobile_money') NOT NULL,
  `reference_paiement` varchar(100) DEFAULT NULL,
  `date_paiement` date NOT NULL,
  `comptable_id` int(11) NOT NULL,
  `quittance_fichier` varchar(500) DEFAULT NULL,
  `statut` enum('effectue','attente','echoue') DEFAULT 'effectue',
  `notes` text DEFAULT NULL,
  `date_operation` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `paiements_honoraires`
--

INSERT INTO `paiements_honoraires` (`id`, `dossier_id`, `montant`, `mode_paiement`, `reference_paiement`, `date_paiement`, `comptable_id`, `quittance_fichier`, `statut`, `notes`, `date_operation`) VALUES
(1, 1, 150000.00, 'virement', 'VIR-2024-001', '2026-03-11', 7, NULL, 'effectue', NULL, '2026-03-16 14:02:33'),
(3, 2, 137500.00, 'especes', NULL, '2026-03-16', 7, NULL, 'effectue', NULL, '2026-03-16 14:06:09'),
(4, 8, 630000.00, 'especes', NULL, '2026-03-17', 7, NULL, 'effectue', NULL, '2026-03-17 13:42:17'),
(5, 9, 4500.00, 'especes', NULL, '2026-03-17', 7, NULL, 'effectue', NULL, '2026-03-17 14:14:26'),
(6, 10, 455000.00, 'especes', NULL, '2026-03-22', 7, NULL, 'effectue', NULL, '2026-03-22 21:31:31'),
(7, 11, 455000.00, 'especes', NULL, '2026-03-31', 7, NULL, 'effectue', NULL, '2026-03-30 22:29:14'),
(8, 6, 100000.00, 'especes', NULL, '2026-04-03', 7, NULL, 'effectue', NULL, '2026-04-03 21:36:13');

-- --------------------------------------------------------

--
-- Structure de la table `parametres`
--

CREATE TABLE `parametres` (
  `id` int(11) NOT NULL,
  `cle` varchar(100) NOT NULL,
  `valeur` text DEFAULT NULL,
  `type` enum('text','number','boolean','json','file') DEFAULT 'text',
  `description` text DEFAULT NULL,
  `modifiable` tinyint(1) DEFAULT 1,
  `date_modif` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `parametres`
--

INSERT INTO `parametres` (`id`, `cle`, `valeur`, `type`, `description`, `modifiable`, `date_modif`) VALUES
(1, 'site.nom', 'ADUL', 'text', 'Nom du site', 1, '2026-03-17 14:20:57'),
(2, 'site.email', 'contact@ulpgl.cd', 'text', 'Email de contact', 1, '2026-03-16 14:02:33'),
(3, 'site.telephone', '+243 123 456 789', 'text', 'Téléphone de contact', 1, '2026-03-16 14:02:33'),
(4, 'site.logo', '/assets/img/logo.png', 'text', 'Chemin du logo', 1, '2026-03-16 14:02:33'),
(5, 'securite.tentatives_max', '5', 'number', 'Nombre maximum de tentatives de connexion', 1, '2026-03-16 14:02:33'),
(6, 'securite.blocage_duree', '30', 'number', 'Durée de blocage en minutes', 1, '2026-03-16 14:02:33'),
(7, 'securite.session_duree', '7200', 'number', 'Durée de session en secondes', 1, '2026-03-16 14:02:33'),
(8, 'securite.hash_cost', '12', 'number', 'Coût du hash bcrypt', 1, '2026-03-16 14:02:33'),
(9, 'notifications.email_actif', 'true', 'boolean', 'Activer les notifications par email', 1, '2026-03-16 14:02:33'),
(10, 'notifications.sms_actif', 'false', 'boolean', 'Activer les notifications SMS', 1, '2026-03-16 14:02:33'),
(11, 'notifications.rappel_demandes', '48', 'number', 'Délai de rappel en heures', 1, '2026-03-16 14:02:33'),
(12, 'backup.auto_frequence', 'daily', 'text', 'Fréquence des sauvegardes automatiques', 1, '2026-03-16 14:02:33'),
(13, 'backup.auto_conserver', '30', 'number', 'Nombre de sauvegardes à conserver', 1, '2026-03-16 14:02:33'),
(14, 'backup.chemin', '/backups/', 'text', 'Chemin des sauvegardes', 1, '2026-03-16 14:02:33'),
(15, 'documents.taille_max', '5242880', 'number', 'Taille maximale des documents en octets', 1, '2026-03-16 14:02:33'),
(16, 'documents.types_autorises', '[\"pdf\",\"doc\",\"docx\",\"jpg\",\"png\"]', 'json', 'Types de fichiers autorisés', 1, '2026-03-16 14:02:33'),
(17, 'documents.upload_dir', '/uploads/', 'text', 'Dossier d\'upload', 1, '2026-03-16 14:02:33'),
(18, 'email.smtp_host', 'smtp.gmail.com', 'text', 'Serveur SMTP', 1, '2026-03-16 14:02:33'),
(19, 'email.smtp_port', '587', 'number', 'Port SMTP', 1, '2026-03-16 14:02:33'),
(20, 'email.smtp_secure', 'tls', 'text', 'Type de sécurité SMTP', 1, '2026-03-16 14:02:33'),
(21, 'email.smtp_user', 'davidmvunabo470@gmail.com', 'text', 'Utilisateur SMTP', 1, '2026-03-16 21:21:57'),
(22, 'email.smtp_pass', 'jodo rsfj xfsu apin', 'text', 'Mot de passe SMTP', 1, '2026-03-16 21:21:57'),
(23, 'email.from_name', 'ULPGL-Goma', 'text', 'Nom de l\'expéditeur', 1, '2026-03-16 14:02:33'),
(24, 'annee_academique.courante', '2024-2025', 'text', 'Année académique courante', 1, '2026-03-16 14:02:33'),
(25, 'delai_traitement_default', '7', 'number', 'Délai de traitement par défaut en jours', 1, '2026-03-16 14:02:33');

-- --------------------------------------------------------

--
-- Structure de la table `permissions`
--

CREATE TABLE `permissions` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `module` varchar(50) DEFAULT NULL,
  `date_creation` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `permissions`
--

INSERT INTO `permissions` (`id`, `nom`, `description`, `module`, `date_creation`) VALUES
(1, 'users.view', 'Voir la liste des utilisateurs', 'users', '2026-03-16 14:02:32'),
(2, 'users.create', 'Créer des utilisateurs', 'users', '2026-03-16 14:02:32'),
(3, 'users.edit', 'Modifier les utilisateurs', 'users', '2026-03-16 14:02:32'),
(4, 'users.delete', 'Supprimer des utilisateurs', 'users', '2026-03-16 14:02:32'),
(5, 'users.block', 'Bloquer/Débloquer des utilisateurs', 'users', '2026-03-16 14:02:32'),
(6, 'users.roles', 'Gérer les rôles des utilisateurs', 'users', '2026-03-16 14:02:32'),
(7, 'roles.view', 'Voir les rôles', 'roles', '2026-03-16 14:02:32'),
(8, 'roles.create', 'Créer des rôles', 'roles', '2026-03-16 14:02:32'),
(9, 'roles.edit', 'Modifier les rôles', 'roles', '2026-03-16 14:02:32'),
(10, 'roles.delete', 'Supprimer des rôles', 'roles', '2026-03-16 14:02:32'),
(11, 'roles.permissions', 'Gérer les permissions des rôles', 'roles', '2026-03-16 14:02:32'),
(12, 'demandes.view', 'Voir toutes les demandes', 'demandes', '2026-03-16 14:02:32'),
(13, 'demandes.create', 'Créer des demandes', 'demandes', '2026-03-16 14:02:32'),
(14, 'demandes.process', 'Traiter les demandes', 'demandes', '2026-03-16 14:02:32'),
(15, 'demandes.assign', 'Assigner des demandes', 'demandes', '2026-03-16 14:02:32'),
(16, 'demandes.delete', 'Supprimer des demandes', 'demandes', '2026-03-16 14:02:32'),
(17, 'demandes.sign', 'Signer les documents', 'demandes', '2026-03-16 14:02:32'),
(18, 'honoraires.view', 'Voir les dossiers honoraires', 'honoraires', '2026-03-16 14:02:32'),
(19, 'honoraires.create', 'Créer des dossiers honoraires', 'honoraires', '2026-03-16 14:02:32'),
(20, 'honoraires.process', 'Traiter les dossiers honoraires', 'honoraires', '2026-03-16 14:02:32'),
(21, 'honoraires.payment', 'Gérer les paiements', 'honoraires', '2026-03-16 14:02:32'),
(22, 'honoraires.validate', 'Valider les dossiers', 'honoraires', '2026-03-16 14:02:32'),
(23, 'logs.view', 'Voir les logs', 'logs', '2026-03-16 14:02:32'),
(24, 'logs.export', 'Exporter les logs', 'logs', '2026-03-16 14:02:32'),
(25, 'backup.create', 'Créer des sauvegardes', 'backup', '2026-03-16 14:02:32'),
(26, 'backup.restore', 'Restaurer des sauvegardes', 'backup', '2026-03-16 14:02:32'),
(27, 'backup.delete', 'Supprimer des sauvegardes', 'backup', '2026-03-16 14:02:32'),
(28, 'settings.view', 'Voir les paramètres', 'settings', '2026-03-16 14:02:32'),
(29, 'settings.edit', 'Modifier les paramètres', 'settings', '2026-03-16 14:02:32'),
(30, 'reports.view', 'Voir les rapports', 'reports', '2026-03-16 14:02:32'),
(31, 'reports.export', 'Exporter les rapports', 'reports', '2026-03-16 14:02:32');

-- --------------------------------------------------------

--
-- Structure de la table `roles`
--

CREATE TABLE `roles` (
  `id` int(11) NOT NULL,
  `nom` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  `date_creation` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `roles`
--

INSERT INTO `roles` (`id`, `nom`, `description`, `date_creation`) VALUES
(1, 'admin', 'Administrateur système - accès complet', '2026-03-16 14:02:32'),
(2, 'etudiant', 'Étudiant - peut soumettre des demandes', '2026-03-16 14:02:32'),
(3, 'saf', 'Service Administratif et Financier', '2026-03-16 14:02:32'),
(4, 'comptable', 'Service Comptable - gère les paiements', '2026-03-16 14:02:32'),
(5, 'bibliotheque', 'Service Bibliothèque', '2026-03-16 14:02:32'),
(6, 'direction_scolarite', 'Direction de la Scolarité', '2026-03-16 14:02:32'),
(7, 'doyen', 'Doyen de faculté - signe les documents', '2026-03-16 14:02:32'),
(8, 'sga', 'Secrétaire Général Académique - signature finale', '2026-03-16 14:02:32'),
(9, 'admin_budget', 'Administrateur du Budget - validation budgétaire', '2026-03-22 20:56:02'),
(10, 'recteur', 'Recteur - validation finale', '2026-03-22 20:56:02');

-- --------------------------------------------------------

--
-- Structure de la table `role_permissions`
--

CREATE TABLE `role_permissions` (
  `role_id` int(11) NOT NULL,
  `permission_id` int(11) NOT NULL,
  `date_attribution` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `role_permissions`
--

INSERT INTO `role_permissions` (`role_id`, `permission_id`, `date_attribution`) VALUES
(1, 1, '2026-03-16 14:02:32'),
(1, 2, '2026-03-16 14:02:32'),
(1, 3, '2026-03-16 14:02:32'),
(1, 4, '2026-03-16 14:02:32'),
(1, 5, '2026-03-16 14:02:32'),
(1, 6, '2026-03-16 14:02:32'),
(1, 7, '2026-03-16 14:02:32'),
(1, 8, '2026-03-16 14:02:32'),
(1, 9, '2026-03-16 14:02:32'),
(1, 10, '2026-03-16 14:02:32'),
(1, 11, '2026-03-16 14:02:32'),
(1, 12, '2026-03-16 14:02:32'),
(1, 13, '2026-03-16 14:02:32'),
(1, 14, '2026-03-16 14:02:32'),
(1, 15, '2026-03-16 14:02:32'),
(1, 16, '2026-03-16 14:02:32'),
(1, 17, '2026-03-16 14:02:32'),
(1, 18, '2026-03-16 14:02:32'),
(1, 19, '2026-03-16 14:02:32'),
(1, 20, '2026-03-16 14:02:32'),
(1, 21, '2026-03-16 14:02:32'),
(1, 22, '2026-03-16 14:02:32'),
(1, 23, '2026-03-16 14:02:32'),
(1, 24, '2026-03-16 14:02:32'),
(1, 25, '2026-03-16 14:02:32'),
(1, 26, '2026-03-16 14:02:32'),
(1, 27, '2026-03-16 14:02:32'),
(1, 28, '2026-03-16 14:02:32'),
(1, 29, '2026-03-16 14:02:32'),
(1, 30, '2026-03-16 14:02:32'),
(1, 31, '2026-03-16 14:02:32'),
(3, 12, '2026-03-16 14:02:33'),
(3, 14, '2026-03-16 14:02:33'),
(3, 18, '2026-03-16 14:02:33'),
(3, 19, '2026-03-16 14:02:33'),
(3, 20, '2026-03-16 14:02:33'),
(4, 12, '2026-03-16 14:02:33'),
(4, 14, '2026-03-16 14:02:33'),
(4, 18, '2026-03-16 14:02:33'),
(4, 21, '2026-03-16 14:02:33'),
(7, 12, '2026-03-16 14:02:33'),
(7, 14, '2026-03-16 14:02:33'),
(7, 17, '2026-03-16 14:02:33'),
(7, 18, '2026-03-16 14:02:33'),
(7, 22, '2026-03-16 14:02:33'),
(8, 12, '2026-03-16 14:02:33'),
(8, 14, '2026-03-16 14:02:33'),
(8, 17, '2026-03-16 14:02:33'),
(8, 18, '2026-03-16 14:02:33'),
(8, 22, '2026-03-16 14:02:33'),
(9, 18, '2026-03-22 20:56:02'),
(9, 22, '2026-03-22 20:56:02'),
(10, 18, '2026-03-22 20:56:02'),
(10, 22, '2026-03-22 20:56:02');

-- --------------------------------------------------------

--
-- Structure de la table `sauvegardes`
--

CREATE TABLE `sauvegardes` (
  `id` int(11) NOT NULL,
  `nom_fichier` varchar(255) NOT NULL,
  `chemin` varchar(500) NOT NULL,
  `taille` bigint(20) DEFAULT NULL,
  `type` enum('manuelle','automatique') DEFAULT 'automatique',
  `statut` enum('en_cours','termine','echoue') DEFAULT 'termine',
  `commentaire` text DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `date_creation` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `templates_documents`
--

CREATE TABLE `templates_documents` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `type` enum('releve','attestation','diplome','contrat') NOT NULL,
  `contenu` text DEFAULT NULL,
  `chemin_fichier` varchar(500) DEFAULT NULL,
  `variables` text DEFAULT NULL,
  `est_defaut` tinyint(1) DEFAULT 0,
  `date_creation` timestamp NOT NULL DEFAULT current_timestamp(),
  `date_modif` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `utilisateurs`
--

CREATE TABLE `utilisateurs` (
  `id` int(11) NOT NULL,
  `matricule` varchar(20) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `telephone` varchar(20) DEFAULT NULL,
  `adresse` text DEFAULT NULL,
  `photo_profil` varchar(500) DEFAULT NULL,
  `role_id` int(11) NOT NULL,
  `est_actif` tinyint(1) DEFAULT 1,
  `derniere_connexion` datetime DEFAULT NULL,
  `tentative_connexion` int(11) DEFAULT 0,
  `bloque_jusqua` datetime DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `date_activation` datetime DEFAULT NULL,
  `date_creation` timestamp NOT NULL DEFAULT current_timestamp(),
  `date_modif` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `utilisateurs`
--

INSERT INTO `utilisateurs` (`id`, `matricule`, `nom`, `prenom`, `email`, `password`, `telephone`, `adresse`, `photo_profil`, `role_id`, `est_actif`, `derniere_connexion`, `tentative_connexion`, `bloque_jusqua`, `created_by`, `date_activation`, `date_creation`, `date_modif`) VALUES
(1, 'ADMIN001', 'Admin', 'System', 'admin@ulpgl.cd', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NULL, NULL, NULL, 1, 1, '2026-04-03 22:53:26', 0, NULL, NULL, '2026-03-16 16:02:33', '2026-03-16 14:02:33', '2026-04-03 20:53:26'),
(2, 'ETU2024001', 'mvunabo', 'DAVID', 'davidmvunabo470@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0977169897', '', NULL, 2, 1, '2026-04-03 22:45:51', 0, NULL, NULL, '2026-03-16 16:02:33', '2026-03-16 14:02:33', '2026-04-03 20:45:51'),
(3, 'ETU2024002', 'Mbala', 'Marie', 'marie.mbala@etudiant.ulpgl.cd', '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewdBPj2NifjsdKve', NULL, NULL, NULL, 2, 1, NULL, 0, NULL, NULL, '2026-03-16 16:02:33', '2026-03-16 14:02:33', '2026-03-16 14:02:33'),
(4, 'ETU2024003', 'Kabasele', 'Paul', 'paul.kabasele@etudiant.ulpgl.cd', '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewdBPj2NifjsdKve', NULL, NULL, NULL, 2, 1, NULL, 0, NULL, NULL, '2026-03-16 16:02:33', '2026-03-16 14:02:33', '2026-03-16 14:02:33'),
(5, 'SAF001', 'Mbaki', 'Pierre', 'pierre.mbaki@ulpgl.cd', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NULL, NULL, NULL, 3, 1, '2026-04-03 23:27:22', 0, NULL, NULL, '2026-03-16 16:02:33', '2026-03-16 14:02:33', '2026-04-03 21:27:22'),
(6, 'SAF002', 'Lubala', 'Jeanne', 'jeanne.lubala@ulpgl.cd', '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewdBPj2NifjsdKve', NULL, NULL, NULL, 3, 1, NULL, 0, NULL, NULL, '2026-03-16 16:02:33', '2026-03-16 14:02:33', '2026-03-16 14:02:33'),
(7, 'COMP001', 'Kabwe', 'Marie', 'marie.kabwe@ulpgl.cd', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NULL, NULL, NULL, 4, 1, '2026-04-03 23:36:02', 0, NULL, NULL, '2026-03-16 16:02:33', '2026-03-16 14:02:33', '2026-04-03 21:36:02'),
(8, 'COMP002', 'Tshimanga', 'Joseph', 'joseph.tshimanga@ulpgl.cd', '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewdBPj2NifjsdKve', NULL, NULL, NULL, 4, 1, NULL, 0, NULL, NULL, '2026-03-16 16:02:33', '2026-03-16 14:02:33', '2026-03-16 14:02:33'),
(9, 'BIB001', 'Lubaki', 'Paul', 'paul.lubaki@ulpgl.cd', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NULL, NULL, NULL, 5, 1, '2026-04-04 14:24:40', 0, NULL, NULL, '2026-03-16 16:02:33', '2026-03-16 14:02:33', '2026-04-04 12:24:40'),
(10, 'DS001', 'Tshibangu', 'Anne', 'anne.tshibangu@ulpgl.cd', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NULL, NULL, NULL, 6, 1, '2026-04-04 14:24:16', 0, NULL, NULL, '2026-03-16 16:02:33', '2026-03-16 14:02:33', '2026-04-04 12:24:16'),
(11, 'DOY001', 'Kalonji', 'Jean-Pierre', 'jp.kalonji@ulpgl.cd', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NULL, NULL, NULL, 7, 1, '2026-04-03 23:29:40', 0, NULL, NULL, '2026-03-16 16:02:33', '2026-03-16 14:02:33', '2026-04-03 21:29:40'),
(12, 'SGA001', 'Mukendi', 'Joseph', 'joseph.mukendi@ulpgl.cd', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NULL, NULL, NULL, 8, 1, '2026-04-04 14:24:51', 0, NULL, NULL, '2026-03-16 16:02:33', '2026-03-16 14:02:33', '2026-04-04 12:24:51'),
(13, 'AB001', 'mvunabo', 'david', 'ab@gmail.com', '$2y$12$iT49evPXGXj3FhHfzcvGnO9mim30r8QUdpj4OanFmUaVUCBQP3GSG', '0977169897', 'ugo', NULL, 9, 1, '2026-04-03 23:32:20', 0, NULL, 1, '2026-03-22 22:57:31', '2026-03-22 20:57:31', '2026-04-03 21:32:20'),
(14, 'RE001', 'mvunaboo', 'davidi', 'rec@gmail.com', '$2y$12$lWoOeornmVFAbeET9hblX.TlTFi.vOwWxvMsD/R8M8gXceKRQWG7q', '0977169897', '', NULL, 10, 1, '2026-04-03 23:34:16', 0, NULL, 1, '2026-03-22 22:58:34', '2026-03-22 20:58:34', '2026-04-03 21:34:16'),
(15, '18827', 'muhya', 'rosalie', 'muhyarosalie@gmail.com', '$2y$12$8SH4/c7j8WgeKJ6qbmVPe.nQzrahAaP1pk9yCbKRsHVeF0slL7IE2', '0977696265', '64\r\nkeshero\r\ngoma', NULL, 2, 1, NULL, 0, NULL, 1, '2026-04-03 15:35:32', '2026-04-03 13:35:32', '2026-04-03 13:35:32'),
(16, '18825', 'muhya', 'rosalie', 'mutabazirosalie@gmail.com', '$2y$12$u810YBe2a95LrIpS1lhwp.vutszgefLOIfFg/zM9GCqgMUz/0JcAa', '0977696265', '', NULL, 2, 1, '2026-04-03 23:21:09', 0, NULL, 1, '2026-04-03 15:41:35', '2026-04-03 13:41:35', '2026-04-03 21:21:09');

-- --------------------------------------------------------

--
-- Structure de la table `validations`
--

CREATE TABLE `validations` (
  `id` int(11) NOT NULL,
  `demande_id` int(11) NOT NULL,
  `validateur_id` int(11) NOT NULL,
  `role_validateur` varchar(50) DEFAULT NULL,
  `action` enum('valide','rejete','traite','signature') NOT NULL,
  `commentaire` text DEFAULT NULL,
  `date_action` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `validations`
--

INSERT INTO `validations` (`id`, `demande_id`, `validateur_id`, `role_validateur`, `action`, `commentaire`, `date_action`) VALUES
(1, 4, 5, 'saf', 'valide', 'Dossier complet', '2026-03-07 14:02:33'),
(2, 4, 7, 'comptable', 'valide', 'Paiement vérifié', '2026-03-08 14:02:33'),
(3, 4, 8, 'bibliotheque', 'valide', 'Pas de livres en retard', '2026-03-09 14:02:33'),
(4, 4, 9, 'direction_scolarite', 'traite', 'Document généré', '2026-03-10 14:02:33'),
(5, 4, 10, 'doyen', 'signature', 'Signé', '2026-03-11 14:02:33'),
(6, 4, 11, 'sga', 'signature', 'Signature finale apposée', '2026-03-12 14:02:33'),
(7, 5, 5, 'saf', 'rejete', 'Document manquant', '2026-03-10 14:02:33'),
(8, 10, 5, 'saf', 'valide', 'ok', '2026-03-16 15:39:37'),
(9, 10, 7, 'comptable', 'valide', 'TOUT OK', '2026-03-16 15:43:11'),
(10, 10, 9, 'bibliotheque', 'valide', 'BIEN', '2026-03-16 15:44:34'),
(11, 10, 11, 'doyen', 'signature', 'Document signé électroniquement', '2026-03-16 15:59:33'),
(12, 10, 12, 'sga', 'signature', 'Document signé électroniquement', '2026-03-16 16:00:49'),
(13, 10, 12, 'sga', '', 'Document finalisé et signé', '2026-03-16 16:01:19'),
(14, 3, 11, 'doyen', 'valide', '', '2026-03-16 16:27:58'),
(15, 11, 5, 'saf', 'valide', 'ok', '2026-03-16 21:20:35'),
(16, 9, 5, 'saf', 'valide', 'ok', '2026-03-16 21:22:33'),
(17, 11, 7, 'comptable', 'valide', 'BIEN', '2026-03-16 21:23:25'),
(18, 11, 9, 'bibliotheque', 'valide', 'BIEN', '2026-03-16 21:24:06'),
(19, 11, 11, 'doyen', 'signature', 'Document signé électroniquement', '2026-03-16 21:33:09'),
(20, 11, 12, 'sga', 'signature', 'Document signé électroniquement', '2026-03-16 21:33:51'),
(21, 11, 12, 'sga', '', 'Document finalisé et signé', '2026-03-16 21:34:26'),
(22, 12, 5, 'saf', 'valide', 'OK', '2026-03-16 21:36:26'),
(23, 12, 7, 'comptable', 'valide', 'OK', '2026-03-16 21:37:10'),
(24, 12, 9, 'bibliotheque', 'valide', '', '2026-03-16 21:37:35'),
(25, 12, 11, 'doyen', 'signature', 'Document signé électroniquement', '2026-03-16 21:39:09'),
(26, 12, 12, 'sga', 'signature', 'Document signé électroniquement', '2026-03-16 21:40:03'),
(27, 12, 12, 'sga', '', 'Document finalisé et signé', '2026-03-16 21:40:37'),
(28, 13, 5, 'saf', 'valide', '', '2026-03-16 21:50:29'),
(29, 13, 7, 'comptable', 'valide', '', '2026-03-16 21:50:55'),
(30, 13, 9, 'bibliotheque', 'valide', 'good', '2026-03-16 21:51:24'),
(31, 13, 11, 'doyen', 'signature', 'Document signé électroniquement', '2026-03-16 21:52:45'),
(32, 13, 12, 'sga', 'valide', '', '2026-03-16 21:53:26'),
(33, 14, 5, 'saf', 'valide', '', '2026-03-16 22:31:04'),
(34, 14, 7, 'comptable', 'valide', '', '2026-03-16 22:31:58'),
(35, 14, 9, 'bibliotheque', 'valide', '', '2026-03-16 22:32:51'),
(36, 14, 1, 'doyen', 'signature', 'Document signé électroniquement', '2026-03-16 23:20:51'),
(37, 14, 12, 'sga', 'valide', '', '2026-03-16 23:33:52'),
(38, 14, 1, 'doyen', 'signature', 'Document signé électroniquement', '2026-03-16 23:37:38'),
(39, 14, 2, 'sga', 'signature', 'Document signé électroniquement', '2026-03-16 23:46:30'),
(40, 15, 5, 'saf', 'valide', '', '2026-03-17 00:14:52'),
(41, 15, 7, 'comptable', 'valide', '', '2026-03-17 00:15:21'),
(42, 15, 9, 'bibliotheque', 'valide', '', '2026-03-17 00:15:53'),
(43, 15, 11, 'doyen', 'signature', 'Document signé électroniquement', '2026-03-17 00:17:35'),
(44, 15, 12, 'sga', 'signature', 'Document signé électroniquement', '2026-03-17 00:18:24'),
(45, 15, 12, 'sga', '', 'Document finalisé et signé', '2026-03-17 00:19:05'),
(46, 16, 5, 'saf', 'valide', '', '2026-03-17 14:05:29'),
(47, 16, 7, 'comptable', 'valide', '', '2026-03-17 14:06:12'),
(48, 16, 9, 'bibliotheque', 'valide', '', '2026-03-17 14:06:43'),
(49, 16, 11, 'doyen', 'signature', 'Document signé électroniquement', '2026-03-17 14:08:21'),
(50, 16, 12, 'sga', 'signature', 'Document signé électroniquement', '2026-03-17 14:09:15'),
(51, 16, 12, 'sga', '', 'Document finalisé et signé', '2026-03-17 14:09:15'),
(52, 8, 5, 'saf', 'valide', '', '2026-03-17 22:11:51'),
(53, 17, 5, 'saf', 'valide', '', '2026-03-17 22:20:23'),
(54, 17, 7, 'comptable', 'valide', '', '2026-03-17 22:20:54'),
(55, 17, 9, 'bibliotheque', 'valide', '', '2026-03-17 22:21:33'),
(56, 17, 11, 'doyen', 'signature', 'Document signé électroniquement', '2026-03-17 22:23:02'),
(57, 17, 12, 'sga', 'signature', 'Document signé électroniquement', '2026-03-17 22:23:36'),
(58, 17, 12, 'sga', '', 'Document finalisé et signé', '2026-03-17 22:24:08'),
(59, 18, 5, 'saf', 'valide', '', '2026-03-30 16:22:32'),
(60, 7, 5, 'saf', 'rejete', '', '2026-03-30 16:22:52'),
(61, 6, 5, 'saf', 'rejete', 'mauvais', '2026-03-30 16:24:06'),
(62, 18, 7, 'comptable', 'valide', '', '2026-03-30 21:51:49'),
(63, 18, 9, 'bibliotheque', 'valide', '', '2026-03-30 21:53:07'),
(64, 18, 11, 'doyen', 'rejete', 'perimé', '2026-03-30 22:14:21'),
(65, 19, 5, 'saf', 'valide', '', '2026-03-30 22:17:57'),
(66, 19, 7, 'comptable', 'valide', '', '2026-03-30 22:18:11'),
(67, 19, 9, 'bibliotheque', 'valide', '', '2026-03-30 22:18:25'),
(68, 19, 11, 'doyen', 'signature', 'Document signé électroniquement', '2026-03-30 22:20:34'),
(69, 19, 12, 'sga', 'signature', 'Document signé électroniquement', '2026-03-30 22:21:41'),
(70, 19, 12, 'sga', '', 'Document finalisé et signé', '2026-03-30 22:21:41'),
(71, 23, 5, 'saf', 'valide', '', '2026-04-03 21:00:02'),
(72, 23, 7, 'comptable', 'valide', '', '2026-04-03 21:03:57'),
(73, 23, 9, 'bibliotheque', 'valide', '', '2026-04-03 21:04:22'),
(74, 24, 5, 'saf', 'valide', '', '2026-04-03 21:09:40'),
(75, 24, 7, 'comptable', 'valide', '', '2026-04-03 21:10:33'),
(76, 24, 9, 'bibliotheque', 'valide', '', '2026-04-03 21:12:44'),
(77, 24, 11, 'doyen', 'signature', 'Document signé électroniquement', '2026-04-03 21:15:12'),
(78, 24, 12, 'sga', 'signature', 'Document signé électroniquement', '2026-04-03 21:16:16'),
(79, 24, 12, 'sga', '', 'Document finalisé et signé', '2026-04-03 21:17:44');

-- --------------------------------------------------------

--
-- Structure de la table `validations_honoraires`
--

CREATE TABLE `validations_honoraires` (
  `id` int(11) NOT NULL,
  `dossier_id` int(11) NOT NULL,
  `validateur_id` int(11) NOT NULL,
  `role_validateur` varchar(50) DEFAULT NULL,
  `action` enum('valide','rejete','transmis') NOT NULL,
  `commentaire` text DEFAULT NULL,
  `date_action` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `validations_honoraires`
--

INSERT INTO `validations_honoraires` (`id`, `dossier_id`, `validateur_id`, `role_validateur`, `action`, `commentaire`, `date_action`) VALUES
(1, 1, 10, 'doyen', 'valide', 'Conforme', '2026-03-04 14:02:33'),
(2, 1, 11, 'sga', 'valide', 'Approuvé', '2026-03-06 14:02:33'),
(3, 2, 10, 'doyen', 'valide', 'OK', '2026-03-08 14:02:33'),
(4, 2, 11, 'sga', 'valide', 'Transmis à comptabilité', '2026-03-09 14:02:33'),
(5, 3, 10, 'doyen', 'valide', 'Validé', '2026-03-12 14:02:33'),
(6, 8, 11, 'doyen', '', '', '2026-03-17 13:41:08'),
(7, 8, 12, 'sga', '', '', '2026-03-17 13:41:46'),
(8, 9, 11, 'doyen', '', '', '2026-03-17 14:12:13'),
(9, 9, 12, 'sga', '', '', '2026-03-17 14:13:11'),
(10, 7, 11, 'doyen', '', '', '2026-03-17 22:12:31'),
(11, 7, 12, 'sga', '', '', '2026-03-17 22:13:14'),
(12, 10, 11, 'doyen', '', 'good', '2026-03-22 21:23:15'),
(13, 10, 12, 'sga', '', 'OK', '2026-03-22 21:24:52'),
(14, 10, 13, 'admin_budget', '', 'biien', '2026-03-22 21:30:35'),
(15, 10, 14, 'recteur', '', 'OK', '2026-03-22 21:31:01'),
(16, 11, 11, 'doyen', 'valide', '', '2026-03-30 22:26:55'),
(17, 11, 12, 'sga', 'valide', '', '2026-03-30 22:27:25'),
(18, 11, 13, 'admin_budget', 'valide', '', '2026-03-30 22:27:48'),
(19, 11, 14, 'recteur', 'valide', '', '2026-03-30 22:28:10'),
(20, 6, 11, 'doyen', 'valide', '', '2026-04-03 21:30:00'),
(21, 6, 12, 'sga', 'valide', '', '2026-04-03 21:31:13'),
(22, 6, 13, 'admin_budget', 'valide', '', '2026-04-03 21:32:29'),
(23, 6, 14, 'recteur', 'valide', '', '2026-04-03 21:34:27'),
(24, 3, 12, 'sga', 'valide', '', '2026-04-04 12:25:28');

-- --------------------------------------------------------

--
-- Doublure de structure pour la vue `v_demandes_completes`
-- (Voir ci-dessous la vue réelle)
--
CREATE TABLE `v_demandes_completes` (
`id` int(11)
,`reference` varchar(50)
,`etudiant_id` int(11)
,`type_document` enum('releve_notes','attestation','diplome','autres')
,`description` text
,`statut` enum('en_attente_saf','en_attente_comptable','en_attente_bibliotheque','en_attente_scolarite','en_attente_doyen','en_attente_sga','valide','rejete','finalise')
,`commentaire` text
,`priorite` enum('basse','normale','haute','urgente')
,`annee_academique_id` int(11)
,`date_traitement_prevu` date
,`temps_traitement` int(11)
,`date_soumission` timestamp
,`date_mise_a_jour` timestamp
,`etudiant_nom` varchar(100)
,`etudiant_prenom` varchar(100)
,`etudiant_matricule` varchar(20)
,`etudiant_email` varchar(100)
,`annee_academique` varchar(100)
,`nb_validations` bigint(21)
,`nb_documents` bigint(21)
,`statut_libelle` varchar(23)
);

-- --------------------------------------------------------

--
-- Doublure de structure pour la vue `v_honoraires_complets`
-- (Voir ci-dessous la vue réelle)
--
CREATE TABLE `v_honoraires_complets` (
`id` int(11)
,`reference` varchar(50)
,`enseignant_id` int(11)
,`unite_enseignement` varchar(200)
,`prix_horaire` decimal(10,2)
,`nombre_heures` int(11)
,`prix_total` decimal(10,2)
,`description` text
,`statut` enum('brouillon','en_attente_doyen','en_attente_sga','en_attente_ab','en_attente_recteur','en_attente_comptable','valide','rejete','paye')
,`commentaire` text
,`cree_par` int(11)
,`date_creation` timestamp
,`date_mise_a_jour` timestamp
,`enseignant_nom` varchar(100)
,`enseignant_prenom` varchar(100)
,`enseignant_email` varchar(100)
,`grade` varchar(50)
,`createur_nom` varchar(100)
,`createur_prenom` varchar(100)
,`montant_paye` decimal(10,2)
,`date_paiement` date
,`mode_paiement` enum('especes','cheque','virement','mobile_money')
,`reference_paiement` varchar(100)
,`nb_validations` bigint(21)
);

-- --------------------------------------------------------

--
-- Doublure de structure pour la vue `v_stats_utilisateurs`
-- (Voir ci-dessous la vue réelle)
--
CREATE TABLE `v_stats_utilisateurs` (
`role_nom` varchar(50)
,`total` bigint(21)
,`actifs` decimal(22,0)
,`inactifs` decimal(22,0)
,`dernier_ajout` timestamp
);

-- --------------------------------------------------------

--
-- Structure de la vue `v_demandes_completes`
--
DROP TABLE IF EXISTS `v_demandes_completes`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_demandes_completes`  AS SELECT `d`.`id` AS `id`, `d`.`reference` AS `reference`, `d`.`etudiant_id` AS `etudiant_id`, `d`.`type_document` AS `type_document`, `d`.`description` AS `description`, `d`.`statut` AS `statut`, `d`.`commentaire` AS `commentaire`, `d`.`priorite` AS `priorite`, `d`.`annee_academique_id` AS `annee_academique_id`, `d`.`date_traitement_prevu` AS `date_traitement_prevu`, `d`.`temps_traitement` AS `temps_traitement`, `d`.`date_soumission` AS `date_soumission`, `d`.`date_mise_a_jour` AS `date_mise_a_jour`, `e`.`nom` AS `etudiant_nom`, `e`.`prenom` AS `etudiant_prenom`, `e`.`matricule` AS `etudiant_matricule`, `e`.`email` AS `etudiant_email`, `a`.`libelle` AS `annee_academique`, (select count(0) from `validations` `v` where `v`.`demande_id` = `d`.`id`) AS `nb_validations`, (select count(0) from `documents` `doc` where `doc`.`demande_id` = `d`.`id`) AS `nb_documents`, CASE WHEN `d`.`statut` = 'finalise' THEN 'Terminé' WHEN `d`.`statut` like 'en_attente_%' THEN 'En cours' WHEN `d`.`statut` = 'rejete' THEN 'Rejeté' ELSE `d`.`statut` END AS `statut_libelle` FROM ((`demandes` `d` join `utilisateurs` `e` on(`d`.`etudiant_id` = `e`.`id`)) left join `annees_academiques` `a` on(`d`.`annee_academique_id` = `a`.`id`)) ;

-- --------------------------------------------------------

--
-- Structure de la vue `v_honoraires_complets`
--
DROP TABLE IF EXISTS `v_honoraires_complets`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_honoraires_complets`  AS SELECT `h`.`id` AS `id`, `h`.`reference` AS `reference`, `h`.`enseignant_id` AS `enseignant_id`, `h`.`unite_enseignement` AS `unite_enseignement`, `h`.`prix_horaire` AS `prix_horaire`, `h`.`nombre_heures` AS `nombre_heures`, `h`.`prix_total` AS `prix_total`, `h`.`description` AS `description`, `h`.`statut` AS `statut`, `h`.`commentaire` AS `commentaire`, `h`.`cree_par` AS `cree_par`, `h`.`date_creation` AS `date_creation`, `h`.`date_mise_a_jour` AS `date_mise_a_jour`, `e`.`nom` AS `enseignant_nom`, `e`.`prenom` AS `enseignant_prenom`, `e`.`email` AS `enseignant_email`, `e`.`grade` AS `grade`, `u`.`nom` AS `createur_nom`, `u`.`prenom` AS `createur_prenom`, `p`.`montant` AS `montant_paye`, `p`.`date_paiement` AS `date_paiement`, `p`.`mode_paiement` AS `mode_paiement`, `p`.`reference_paiement` AS `reference_paiement`, (select count(0) from `validations_honoraires` `v` where `v`.`dossier_id` = `h`.`id`) AS `nb_validations` FROM (((`dossiers_honoraires` `h` join `enseignants` `e` on(`h`.`enseignant_id` = `e`.`id`)) join `utilisateurs` `u` on(`h`.`cree_par` = `u`.`id`)) left join `paiements_honoraires` `p` on(`h`.`id` = `p`.`dossier_id`)) ;

-- --------------------------------------------------------

--
-- Structure de la vue `v_stats_utilisateurs`
--
DROP TABLE IF EXISTS `v_stats_utilisateurs`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_stats_utilisateurs`  AS SELECT `r`.`nom` AS `role_nom`, count(`u`.`id`) AS `total`, sum(case when `u`.`est_actif` = 1 then 1 else 0 end) AS `actifs`, sum(case when `u`.`est_actif` = 0 then 1 else 0 end) AS `inactifs`, max(`u`.`date_creation`) AS `dernier_ajout` FROM (`roles` `r` left join `utilisateurs` `u` on(`r`.`id` = `u`.`role_id`)) GROUP BY `r`.`id`, `r`.`nom` ;

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `annees_academiques`
--
ALTER TABLE `annees_academiques`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`),
  ADD KEY `idx_active` (`est_active`);

--
-- Index pour la table `demandes`
--
ALTER TABLE `demandes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `reference` (`reference`),
  ADD KEY `annee_academique_id` (`annee_academique_id`),
  ADD KEY `idx_etudiant` (`etudiant_id`),
  ADD KEY `idx_statut` (`statut`),
  ADD KEY `idx_reference` (`reference`),
  ADD KEY `idx_date_soumission` (`date_soumission`),
  ADD KEY `idx_demandes_statut_date` (`statut`,`date_soumission`),
  ADD KEY `idx_demandes_etudiant_statut` (`etudiant_id`,`statut`),
  ADD KEY `idx_demandes_preuve` (`preuve_fichier`);

--
-- Index pour la table `documents`
--
ALTER TABLE `documents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_demande` (`demande_id`);

--
-- Index pour la table `documents_honoraires`
--
ALTER TABLE `documents_honoraires`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_dossier` (`dossier_id`);

--
-- Index pour la table `dossiers_honoraires`
--
ALTER TABLE `dossiers_honoraires`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `reference` (`reference`),
  ADD KEY `idx_enseignant` (`enseignant_id`),
  ADD KEY `idx_statut` (`statut`),
  ADD KEY `idx_reference` (`reference`),
  ADD KEY `idx_cree_par` (`cree_par`),
  ADD KEY `idx_honoraires_statut_date` (`statut`,`date_creation`),
  ADD KEY `idx_honoraires_enseignant` (`enseignant_id`);

--
-- Index pour la table `email_logs`
--
ALTER TABLE `email_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `idx_email` (`recipient_email`),
  ADD KEY `idx_date` (`sent_at`);

--
-- Index pour la table `enseignants`
--
ALTER TABLE `enseignants`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_email` (`email`),
  ADD KEY `idx_nom` (`nom`,`prenom`);

--
-- Index pour la table `logs`
--
ALTER TABLE `logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user` (`user_id`),
  ADD KEY `idx_action` (`action`),
  ADD KEY `idx_date` (`date_log`),
  ADD KEY `idx_logs_user_date` (`user_id`,`date_log`),
  ADD KEY `idx_logs_action_date` (`action`,`date_log`);

--
-- Index pour la table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user` (`user_id`,`est_lu`),
  ADD KEY `idx_date` (`date_creation`),
  ADD KEY `idx_notifications_user_lu` (`user_id`,`est_lu`,`date_creation`);

--
-- Index pour la table `paiements_honoraires`
--
ALTER TABLE `paiements_honoraires`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `dossier_id` (`dossier_id`),
  ADD KEY `comptable_id` (`comptable_id`),
  ADD KEY `idx_dossier` (`dossier_id`),
  ADD KEY `idx_date` (`date_paiement`);

--
-- Index pour la table `parametres`
--
ALTER TABLE `parametres`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cle` (`cle`),
  ADD KEY `idx_cle` (`cle`);

--
-- Index pour la table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nom` (`nom`);

--
-- Index pour la table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nom` (`nom`);

--
-- Index pour la table `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD PRIMARY KEY (`role_id`,`permission_id`),
  ADD KEY `permission_id` (`permission_id`);

--
-- Index pour la table `sauvegardes`
--
ALTER TABLE `sauvegardes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `created_by` (`created_by`),
  ADD KEY `idx_date` (`date_creation`);

--
-- Index pour la table `templates_documents`
--
ALTER TABLE `templates_documents`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `matricule` (`matricule`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `created_by` (`created_by`),
  ADD KEY `idx_email` (`email`),
  ADD KEY `idx_matricule` (`matricule`),
  ADD KEY `idx_role` (`role_id`),
  ADD KEY `idx_actif` (`est_actif`);

--
-- Index pour la table `validations`
--
ALTER TABLE `validations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_demande` (`demande_id`),
  ADD KEY `idx_validateur` (`validateur_id`),
  ADD KEY `idx_validations_demande_date` (`demande_id`,`date_action`);

--
-- Index pour la table `validations_honoraires`
--
ALTER TABLE `validations_honoraires`
  ADD PRIMARY KEY (`id`),
  ADD KEY `validateur_id` (`validateur_id`),
  ADD KEY `idx_dossier` (`dossier_id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `annees_academiques`
--
ALTER TABLE `annees_academiques`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `demandes`
--
ALTER TABLE `demandes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT pour la table `documents`
--
ALTER TABLE `documents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT pour la table `documents_honoraires`
--
ALTER TABLE `documents_honoraires`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `dossiers_honoraires`
--
ALTER TABLE `dossiers_honoraires`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT pour la table `email_logs`
--
ALTER TABLE `email_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=218;

--
-- AUTO_INCREMENT pour la table `enseignants`
--
ALTER TABLE `enseignants`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT pour la table `logs`
--
ALTER TABLE `logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=70;

--
-- AUTO_INCREMENT pour la table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=348;

--
-- AUTO_INCREMENT pour la table `paiements_honoraires`
--
ALTER TABLE `paiements_honoraires`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT pour la table `parametres`
--
ALTER TABLE `parametres`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT pour la table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT pour la table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT pour la table `sauvegardes`
--
ALTER TABLE `sauvegardes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `templates_documents`
--
ALTER TABLE `templates_documents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT pour la table `validations`
--
ALTER TABLE `validations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=80;

--
-- AUTO_INCREMENT pour la table `validations_honoraires`
--
ALTER TABLE `validations_honoraires`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `demandes`
--
ALTER TABLE `demandes`
  ADD CONSTRAINT `demandes_ibfk_1` FOREIGN KEY (`etudiant_id`) REFERENCES `utilisateurs` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `demandes_ibfk_2` FOREIGN KEY (`annee_academique_id`) REFERENCES `annees_academiques` (`id`) ON DELETE SET NULL;

--
-- Contraintes pour la table `documents`
--
ALTER TABLE `documents`
  ADD CONSTRAINT `documents_ibfk_1` FOREIGN KEY (`demande_id`) REFERENCES `demandes` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `documents_honoraires`
--
ALTER TABLE `documents_honoraires`
  ADD CONSTRAINT `documents_honoraires_ibfk_1` FOREIGN KEY (`dossier_id`) REFERENCES `dossiers_honoraires` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `dossiers_honoraires`
--
ALTER TABLE `dossiers_honoraires`
  ADD CONSTRAINT `dossiers_honoraires_ibfk_1` FOREIGN KEY (`enseignant_id`) REFERENCES `enseignants` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `dossiers_honoraires_ibfk_2` FOREIGN KEY (`cree_par`) REFERENCES `utilisateurs` (`id`);

--
-- Contraintes pour la table `email_logs`
--
ALTER TABLE `email_logs`
  ADD CONSTRAINT `email_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `utilisateurs` (`id`) ON DELETE SET NULL;

--
-- Contraintes pour la table `logs`
--
ALTER TABLE `logs`
  ADD CONSTRAINT `logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `utilisateurs` (`id`) ON DELETE SET NULL;

--
-- Contraintes pour la table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `utilisateurs` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `paiements_honoraires`
--
ALTER TABLE `paiements_honoraires`
  ADD CONSTRAINT `paiements_honoraires_ibfk_1` FOREIGN KEY (`dossier_id`) REFERENCES `dossiers_honoraires` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `paiements_honoraires_ibfk_2` FOREIGN KEY (`comptable_id`) REFERENCES `utilisateurs` (`id`);

--
-- Contraintes pour la table `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD CONSTRAINT `role_permissions_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_permissions_ibfk_2` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `sauvegardes`
--
ALTER TABLE `sauvegardes`
  ADD CONSTRAINT `sauvegardes_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `utilisateurs` (`id`) ON DELETE SET NULL;

--
-- Contraintes pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  ADD CONSTRAINT `utilisateurs_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`),
  ADD CONSTRAINT `utilisateurs_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `utilisateurs` (`id`) ON DELETE SET NULL;

--
-- Contraintes pour la table `validations`
--
ALTER TABLE `validations`
  ADD CONSTRAINT `validations_ibfk_1` FOREIGN KEY (`demande_id`) REFERENCES `demandes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `validations_ibfk_2` FOREIGN KEY (`validateur_id`) REFERENCES `utilisateurs` (`id`);

--
-- Contraintes pour la table `validations_honoraires`
--
ALTER TABLE `validations_honoraires`
  ADD CONSTRAINT `validations_honoraires_ibfk_1` FOREIGN KEY (`dossier_id`) REFERENCES `dossiers_honoraires` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `validations_honoraires_ibfk_2` FOREIGN KEY (`validateur_id`) REFERENCES `utilisateurs` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
