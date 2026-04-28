-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : mer. 25 mars 2026 à 13:21
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.2.12
create database isbeauty;
use database isbeauty;
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `isbeauty`
--

-- --------------------------------------------------------

--
-- Structure de la table `produits`
--

CREATE TABLE `produits` (
  `id` int(11) NOT NULL,
  `nom` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `prix` decimal(10,2) NOT NULL,
  `categorie` varchar(100) NOT NULL,
  `image` varchar(500) NOT NULL,
  `badge` varchar(50) NOT NULL,
  `sous_categorie` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `produits`
--

INSERT INTO `produits` (`id`, `nom`, `description`, `prix`, `categorie`, `image`, `badge`, `sous_categorie`) VALUES
(1, 'Palette Yeux Nude ', '12 teintes naturelles et satinées', 55.00, 'Maquillage', 'https://images.unsplash.com/photo-1512496015851-a90fb38ba796?w=400&h=400&fit=crop', 'new', 'Yeux'),
(2, 'Blush Lumineux', 'Effet bonne mine instantané', 32.00, 'Maquillage', 'https://images.unsplash.com/photo-1583241800698-c68b28f2b5e7?w=400&h=400&fit=crop', '', 'Joues'),
(3, 'Eyeliner Précision', 'Trait ultra fin et intense', 22.00, 'Maquillage', 'https://images.unsplash.com/photo-1598443721013-86ff8e90d3c6?w=400&h=400&fit=crop', '', 'Yeux'),
(4, 'Gloss Brillance Miroir', 'Brillance intense non collante', 24.00, 'Maquillage', 'https://images.unsplash.com/photo-1596462502278-27bfdc403348?w=400&h=400&fit=crop', 'bestseller', 'Lèvres'),
(5, 'Poudre Compacte', 'Matifie et fixe le maquillage', 30.00, 'Maquillage', 'https://images.unsplash.com/photo-1590393629132-4f5e2e26d1bb?w=400&h=400&fit=crop', '', 'Teint'),
(6, 'Set de Pinceaux Pro', '10 pinceaux essentiels', 72.50, 'Maquillage', 'https://images.unsplash.com/photo-1512496015674-b8b47f3f2e4b?w=400&h=400&fit=crop', 'sale', 'Pinceaux'),
(7, 'Après-Shampooing Réparateu', 'Démêle et répare les cheveux abîmés', 18.90, 'Soins Cheveux', 'https://images.unsplash.com/photo-1535585209827-a15fcdbc4c2d?w=400&h=400&fit=crop', '', 'Après-shampoings'),
(8, 'Sérum Anti-Frisottis', 'Contrôle les frisottis et apporte brillance', 13.60, 'Soins Cheveux', 'https://images.unsplash.com/photo-1571875257727-256c39da42af?w=400&h=400&fit=crop', 'bestseller', 'Sérums'),
(9, 'Traitement Fortifiant', 'Renforce et stimule la croissance', 47.10, 'Soins Cheveux', 'https://images.unsplash.com/photo-1598440947619-2c35fc9aa908?w=400&h=400&fit=crop', 'sale', 'Traitements'),
(10, 'Shampooing Volume', 'Apporte volume et légèreté', 16.30, 'Soins Cheveux', 'https://images.unsplash.com/photo-1620916566398-39f1143ab7be?w=400&h=400&fit=crop', '', 'Shampoings'),
(11, 'Masque Éclat Couleur', 'Préserve l\'éclat des cheveux colorés', 44.00, 'Soins Cheveux', 'https://images.unsplash.com/photo-1556228578-8c89e6adf883?w=400&h=400&fit=crop', 'new', 'Masques'),
(12, 'Cèdre Royal EDP', 'Cèdre, Santal, Vetiver', 110.00, 'Parfums', 'https://images.unsplash.com/photo-1594035910387-fea47794261f?w=400&h=400&fit=crop', 'new', 'Orientale'),
(13, 'Citrus Garden EDT', 'Bergamote, Citron vert, Thé blanc', 115.00, 'Parfums', 'https://images.unsplash.com/photo-1541643600914-78b084683702?w=400&h=400&fit=crop', '', 'Fraîche'),
(14, 'Jasmin de Nuit EDP', 'Jasmin sambac, Tubéreuse, Vanille', 140.00, 'Parfums', 'https://images.unsplash.com/photo-1588405748880-12d1d2a59f75?w=400&h=400&fit=crop', 'bestseller', 'Florale'),
(15, 'Oud Précieux EDP', 'Oud, Rose damascena, Safran', 195.00, 'Parfums', 'https://images.unsplash.com/photo-1592945403244-b3fbafd7f539?w=400&h=400&fit=crop', 'new', 'Boisée'),
(16, 'Huile Soyeuse Corps', 'Mélange précieux d\'huiles florales', 44.00, 'Soins Visage', 'https://images.unsplash.com/photo-1583241475880-083f84372725?w=400&h=400&fit=crop', '', 'Sérums'),
(17, 'Masque Pétale', 'Extrait de pétale de rose et acide hyaluronique', 29.00, 'Soins Visage', 'https://images.unsplash.com/photo-1598440947619-2c35fc9aa908?w=400&h=400&fit=crop', '', 'Masques'),
(18, 'Contour des Yeux', 'Réduit les cernes et les poches', 48.00, 'Soins Visage', 'https://images.unsplash.com/photo-1571781926291-c477ebfd024b?w=400&h=400&fit=crop', 'new', 'Contour yeux'),
(19, 'Gommage Douceur', 'Exfoliant doux aux perles de jojoba', 25.00, 'Soins Visage', 'https://images.unsplash.com/photo-1556228578-8c89e6adf883?w=400&h=400&fit=crop', '', 'Gommages'),
(20, 'BB Cream Perfectrice', 'Hydrate, couvre et protège en un geste', 32.00, 'Maquillage', '', '', 'Teint'),
(21, 'Primer Lissant', 'Prépare la peau et tient le maquillage', 29.90, 'Maquillage', '', '', 'Teint'),
(22, 'Enlumineur Doré', 'Illumine le teint avec un éclat doré', 34.20, 'Maquillage', '', 'bestseller', 'Teint'),
(23, 'Baume Lèvres Teinté', 'Hydrate et colore les lèvres', 9.90, 'Maquillage', '', '', 'Lèvres'),
(24, 'Rouge à Lèvres Satiné', 'Couleur intense et confort toute la journée', 18.90, 'Maquillage', '', '', 'Lèvres'),
(25, 'Lip Liner Longue Tenue', 'Contour net et précis des lèvres', 12.90, 'Maquillage', '', '', 'Lèvres'),
(26, 'Plumping Gloss', 'Lèvres pulpeuses et brillantes', 13.50, 'Maquillage', '', 'bestseller', 'Lèvres'),
(27, 'Palette Smoky 12 Ombres', '12 teintes intenses pour un regard smoky', 48.00, 'Maquillage', '', '', 'Yeux'),
(28, 'Mascara Allongeant', 'Allonge et courbe les cils', 18.00, 'Maquillage', '', '', 'Yeux'),
(29, 'Fard à Paupières Shimmer', 'Teinte scintillante pour les yeux', 19.00, 'Maquillage', '', '', 'Yeux'),
(30, 'Fard à Paupières Shimmer', 'Teinte scintillante pour les yeux', 11.30, 'Maquillage', '', '', 'Yeux'),
(31, 'Gel Sourcils Fixant', 'Fixe et structure les sourcils', 10.90, 'Maquillage', '', '', 'Yeux'),
(32, 'Crayon Kajal Intense', 'Regard intense et envoûtant', 7.30, 'Maquillage', '', '', 'Yeux'),
(33, 'Blush Pêche Douce', 'Teinte naturelle et fraîche', 22.20, 'Maquillage', '', '', 'Joues'),
(34, 'Highlighter Perle', 'Éclat lumineux sur les pommettes', 26.00, 'Maquillage', '', 'new', 'Joues'),
(35, 'Contour Visage', 'Sculptez et affinez votre visage', 23.90, 'Maquillage', '', '', 'Joues'),
(36, 'Pinceau Blush', 'Application précise du blush', 18.20, 'Maquillage', '', 'sale', 'Pinceaux'),
(37, 'Pinceau Contour', 'Sculpte et définit les traits', 11.30, 'Maquillage', '', '', 'Pinceaux'),
(38, 'Pinceau Yeux Précision', 'Pose précise des fards à paupières', 11.30, 'Maquillage', '', 'bestseller', 'Pinceaux'),
(39, 'Shampooing Anti-Chute', 'Renforce les cheveux et réduit la chute', 18.90, 'Soins Cheveux', '', '', 'Shampoings'),
(40, 'Shampooing Purifiant', 'Élimine l\'excès de sébum en douceur', 14.30, 'Soins Cheveux', '', 'bestseller', 'Shampoings'),
(41, 'Shampooing Boucles', 'Définit et hydrate les cheveux bouclés', 18.00, 'Soins Cheveux', 'https://images.unsplash.com/photo-1611930022073-b7a4ba5fcccd?auto=format&fit=crop&w=500&q=80', '', 'Shampoings'),
(42, 'Après-Shampooing Volume', 'Légèreté et volume sans alourdir', 18.20, 'Soins Cheveux', 'https://images.unsplash.com/photo-1598440947619-2c35fc9aa908?auto=format&fit=crop&w=500&q=80', 'bestseller', 'Après-shampoings'),
(43, 'Après-Shampooing Boucles', 'Définit et nourrit les boucles', 26.00, 'Soins Cheveux', '', 'bestseller', 'Après-shampoings'),
(44, 'Masque Protéine Kératine', 'Reconstruit les cheveux abîmés', 46.90, 'Soins Cheveux', '', 'new', 'Masques'),
(45, 'Masque Hydratation Intense', 'Hydratation profonde pour cheveux secs', 38.00, 'Soins Cheveux', '', '', 'Masques'),
(46, 'Masque Anti-Casse', 'Renforce et protège les cheveux fragiles', 38.00, 'Soins Cheveux', '', 'bestseller', 'Masques'),
(47, 'Huile de Ricin Fortifiante', 'Stimule la pousse et fortifie', 15.90, 'Soins Cheveux', '', 'bestseller', 'Huiles'),
(48, 'Huile Sèche Brillance', 'Brillance intense sans résidu gras', 34.00, 'Soins Cheveux', '', '', 'Huiles'),
(49, 'Huile d\'Avocat Nourrissante', 'Nourrit intensément les cheveux secs', 30.00, 'Soins Cheveux', '', '', 'Huiles'),
(50, 'Sérum Brillance', 'Apporte brillance et légèreté', 22.00, 'Soins Cheveux', '', 'bestseller', 'Sérums'),
(51, 'Sérum Thermoprotecteur', 'Protège des outils chauffants', 25.90, 'Soins Cheveux', '', 'new', 'Sérums'),
(52, 'Traitement Anti-Pelliculaire', 'Élimine les pellicules durablement', 32.00, 'Soins Cheveux', '', 'new', 'Traitements'),
(53, 'Traitement Lissant', 'Lisse et discipline les cheveux rebelles', 48.00, 'Soins Cheveux', '', 'new', 'Traitements'),
(54, 'Pivoine Sauvage EDP', 'Pivoine, Muguet, Poudré doux', 118.00, 'Parfums', '', 'sale', 'Florale'),
(55, 'Fleur de Cerisier EDT', 'Légère et romantique pour le quotidien', 85.00, 'Parfums', '', '', 'Florale'),
(56, 'Gardénia Blanc EDP', 'Gardénia, Jasmin, Vanille légère', 110.00, 'Parfums', '', '', 'Florale'),
(57, 'Musc Précieux EDP', 'Musc blanc, Bois de santal, Ambre', 120.00, 'Parfums', '', '', 'Orientale'),
(58, 'Épices d\'Orient EDP', 'Cannelle, Cardamome, Patchouli', 105.00, 'Parfums', '', 'new', 'Orientale'),
(59, 'Iris et Cèdre EDP', 'Iris, Cèdre, Vétiver sophistiqué', 142.00, 'Parfums', '', '', 'Boisée'),
(60, 'Forêt Enchantée EDP', 'Pin, Mousse de chêne, Musc boisé', 128.00, 'Parfums', '', '', 'Boisée'),
(61, 'Aqua Marina EDT', 'Notes marines, Thé vert, Concombre', 98.00, 'Parfums', '', '', 'Fraîche'),
(62, 'Agrumes Pétillants EDT', 'Orange, Pamplemousse, Menthe fraîche', 88.00, 'Parfums', '', '', 'Fraîche'),
(63, 'Sérum Rétinol Nuit', 'Anti-âge puissant pour une peau lissée', 55.00, 'Soins Visage', '', 'new', 'Sérums'),
(64, 'Sérum Éclat Rose', 'Hydratation intense et teint lumineux', 38.00, 'Soins Visage', '', 'new', 'Sérums'),
(65, 'Sérum Anti-Taches', 'Réduit visiblement les taches brunes', 46.00, 'Soins Visage', '', '', 'Sérums'),
(66, 'Gommage Sucre Lèvres', 'Exfolie et adoucit les lèvres', 14.00, 'Soins Visage', '', 'new', 'Gommages'),
(67, 'Gommage Enzymatique', 'Exfoliation douce sans grains abrasifs', 38.00, 'Soins Visage', '', '', 'Gommages'),
(68, 'Masque Tissu Hydratant', 'Hydratation express en 15 minutes', 12.00, 'Soins Visage', '', 'new', 'Masques'),
(69, 'Masque Charbon Détox', 'Nettoie les pores en profondeur', 11.00, 'Soins Visage', '', 'sale', 'Masques'),
(70, 'Masque Éclat Vitamine C', 'Teint lumineux et unifié', 24.00, 'Soins Visage', '', '', 'Masques'),
(71, 'Crème Nuit Régénérante', 'Répare et régénère la peau pendant le sommeil', 43.90, 'Soins Visage', '', 'new', 'Crèmes'),
(72, 'Crème Solaire SPF50', 'Protège et hydrate au quotidien', 18.90, 'Soins Visage', '', '', 'Crèmes'),
(73, 'Crème Anti-Âge Fermeté', 'Raffermit et repulpe la peau mature', 48.90, 'Soins Visage', '', 'sale', 'Crèmes'),
(74, 'Sérum Rétinol Nuit', 'Anti-âge puissant pour une peau lissée', 48.90, 'Soins Visage', '', '', 'Sérums'),
(75, 'Sérum Anti-Taches', 'Réduit visiblement les taches brunes', 44.90, 'Soins Visage', '', '', 'Sérums');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `produits`
--
ALTER TABLE `produits`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `produits`
--
ALTER TABLE `produits`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=76;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
