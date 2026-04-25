-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : sam. 25 avr. 2026 à 22:00
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `gestion_reservations`
--

-- --------------------------------------------------------

--
-- Structure de la table `creneaux`
--

CREATE TABLE `creneaux` (
  `id` int(11) NOT NULL,
  `heure_debut` time NOT NULL,
  `heure_fin` time NOT NULL,
  `libelle` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `creneaux`
--

INSERT INTO `creneaux` (`id`, `heure_debut`, `heure_fin`, `libelle`) VALUES
(1, '08:00:00', '10:00:00', 'Matin 1'),
(2, '10:00:00', '12:00:00', 'Matin 2'),
(3, '13:00:00', '15:00:00', 'Après-midi 1'),
(4, '15:00:00', '17:00:00', 'Après-midi 2'),
(5, '17:00:00', '19:00:00', 'Soir');

-- --------------------------------------------------------

--
-- Structure de la table `employes`
--

CREATE TABLE `employes` (
  `id` int(11) NOT NULL,
  `utilisateur_id` int(11) NOT NULL,
  `departement` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `employes`
--

INSERT INTO `employes` (`id`, `utilisateur_id`, `departement`) VALUES
(3, 10, 'informatique');

-- --------------------------------------------------------

--
-- Structure de la table `reservations`
--

CREATE TABLE `reservations` (
  `id` int(11) NOT NULL,
  `salle_id` int(11) NOT NULL,
  `utilisateur_id` int(11) NOT NULL,
  `date_reservation` date NOT NULL,
  `creneau_id` int(11) NOT NULL,
  `statut` enum('confirmee','annulee','encour','fini') DEFAULT 'confirmee'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `reservations`
--

INSERT INTO `reservations` (`id`, `salle_id`, `utilisateur_id`, `date_reservation`, `creneau_id`, `statut`) VALUES
(16, 2, 10, '2026-04-26', 2, 'confirmee'),
(17, 4, 10, '2026-04-29', 2, 'confirmee'),
(18, 5, 10, '2026-04-28', 1, 'annulee'),
(19, 2, 11, '2026-04-30', 4, 'confirmee'),
(20, 5, 11, '2026-04-16', 1, 'fini'),
(21, 2, 11, '2026-04-26', 1, 'confirmee'),
(23, 4, 10, '2026-04-30', 2, 'confirmee');

-- --------------------------------------------------------

--
-- Structure de la table `salles`
--

CREATE TABLE `salles` (
  `id` int(11) NOT NULL,
  `nom` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `capacite` int(11) NOT NULL,
  `type_salle` varchar(50) NOT NULL,
  `equipements` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `salles`
--

INSERT INTO `salles` (`id`, `nom`, `description`, `capacite`, `type_salle`, `equipements`) VALUES
(1, 'Salle A - Réunion', 'Salle de réunion moderne avec vue sur la ville, idéale pour les réunions d\'équipe et les présentations client.', 12, 'Réunion', 'Projecteur, Tableau blanc, WiFi, Climatisation, Vidéo projecteur'),
(2, 'Salle B - Coworking', 'Espace de coworking ouvert avec postes de travail flexibles, zones de repos et kitchenette.', 25, 'Coworking', 'WiFi, Prises électriques, Imprimante, Machine à café, Casiers'),
(3, 'Salle C - Conférence', 'Grande salle de conférence avec système audiovisuel professionnel, parfaite pour les événements d\'entreprise.', 50, 'Salle de conférence', 'Système son, Micros, Projecteur 4K, Webcam, Tableau interactif'),
(4, 'Salle D - Bureau', 'Bureau individuel calme et isolé, idéal pour le travail concentré ou les réunions privées.', 4, 'Bureau individuel', 'WiFi, Écran, Téléphone, Climatisation'),
(5, 'Salle E - Formation', 'Salle de formation équipée pour les sessions de formation et les ateliers pratiques.', 20, 'Réunion', 'Tableau blanc, Projecteur, WiFi, Tables modulables, Ordinateurs'),
(6, 'arena', 'societe de E-Commerce ...................................................l', 25, 'Salle de conférence', 'projecteur');

-- --------------------------------------------------------

--
-- Structure de la table `utilisateurs`
--

CREATE TABLE `utilisateurs` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `login` varchar(50) NOT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `role` enum('administrateur','employe','membre') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `utilisateurs`
--

INSERT INTO `utilisateurs` (`id`, `nom`, `email`, `login`, `mot_de_passe`, `role`) VALUES
(1, 'kammoun khadija', 'kammounkhadija44@gmail.com', 'khadija', '$2y$10$Xo1KbiAzoZ1qNznHgUvSfuiRBTCg9Fa6LZNcGIDPb7Z3p1k/69.By', 'administrateur'),
(10, 'mohamed', 'mohamedben@fsegs.tn', 'moh', '$2y$10$xfqnbuNIkpTuVZGDl202ZOk.uLM.sixEE49RaH0ZimJyNosvKS7ei', 'employe'),
(11, 'mariem', 'mariemkam@gmail.tn', 'mariem', '$2y$10$SuTKDKcg7pfDMLGJxT92eeyRv/0EDiCweRGmMf1QC7AK8/WWphZHC', 'membre');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `creneaux`
--
ALTER TABLE `creneaux`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `employes`
--
ALTER TABLE `employes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `utilisateur_id` (`utilisateur_id`);

--
-- Index pour la table `reservations`
--
ALTER TABLE `reservations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_slot` (`salle_id`,`date_reservation`,`creneau_id`),
  ADD KEY `creneau_id` (`creneau_id`),
  ADD KEY `idx_reservations_date` (`date_reservation`),
  ADD KEY `idx_reservations_user` (`utilisateur_id`),
  ADD KEY `idx_reservations_salle` (`salle_id`),
  ADD KEY `idx_reservations_statut` (`statut`);

--
-- Index pour la table `salles`
--
ALTER TABLE `salles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nom` (`nom`);

--
-- Index pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `login` (`login`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `creneaux`
--
ALTER TABLE `creneaux`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `employes`
--
ALTER TABLE `employes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `reservations`
--
ALTER TABLE `reservations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT pour la table `salles`
--
ALTER TABLE `salles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `employes`
--
ALTER TABLE `employes`
  ADD CONSTRAINT `employes_ibfk_1` FOREIGN KEY (`utilisateur_id`) REFERENCES `utilisateurs` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `reservations`
--
ALTER TABLE `reservations`
  ADD CONSTRAINT `reservations_ibfk_1` FOREIGN KEY (`salle_id`) REFERENCES `salles` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reservations_ibfk_2` FOREIGN KEY (`utilisateur_id`) REFERENCES `utilisateurs` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reservations_ibfk_3` FOREIGN KEY (`creneau_id`) REFERENCES `creneaux` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
