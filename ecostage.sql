-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : ven. 30 août 2024 à 19:52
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
-- Base de données : ecostage
--

-- --------------------------------------------------------

--
-- Structure de la table categories
--

CREATE TABLE categories (
  id int(11) NOT NULL,
  abreviation varchar(255) NOT NULL,
  nom varchar(255) NOT NULL
);

--
-- Déchargement des données de la table categories
--

INSERT INTO categories (id, abreviation, nom) VALUES
(4, 'lc', 'Laptops & Computers'),
(5, 'st', 'Smartphones & Tablets'),
(6, 'gs', 'Gaming consoles'),
(7, 'wt', 'Wearable Technology'),
(8, 'shd', 'Smart Home Devices'),
(9, 'ex', 'exemple'),
(10, 'iiii', 'jjjjj');

-- --------------------------------------------------------

--
-- Structure de la table products
--

CREATE TABLE products (
  name varchar(255) NOT NULL,
  description text NOT NULL,
  price double NOT NULL,
  category text NOT NULL,
  image varchar(1000) NOT NULL,
  id int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table products
--

INSERT INTO products (name, description, price, category, image, id) VALUES
('Samsung Galaxy A15', '4G LTE Bands: 1, 3, 5, 7, 8, 20, 28, 38, 40, 41 (GSM ONLY)\r\nPackaging contains the cell phone, a USB C to USB C cable, and a sim tray ejector tool. Seller provides a USB C wall adapter.\r\nDisplay: Super AMOLED, 90Hz, 800 nits (HBM) | 6.5 inches, 103.7 cm2 (~84.3% screen-to-body ratio) | 1080 x 2340 pixels, 19.5:9 ratio (~396 ppi density)\r\nCameras: 50 MP, f/1.8, (wide), AF | 5 MP, f/2.2, (ultrawide) | 2 MP, f/2.4, (macro)\r\nThis device is compatible with any GSM carrier outside of the United States. In the United States, this device is only compatible with T-Mobile and their MVNOs(Mint, Ultra, Ting, Tello, etc.)', 1400,' gs', 'https://m.media-amazon.com/images/I/31bNhi6E3eL._AC_UY327_FMwebp_QL65_.jpg', 21),
('Motorola Moto G 5G ', 'Compatible with T-Mobile 5G and Verizon 5G. Ready for 5G on other select networks dependent on availability; contact your service provider for details. Compatible with all major 4G U.S. carriers, including Verizon, ATandT, and T-Mobile. It also works with prepaid carriers, including Cricket Wireless, Metro by T-Mobile, Simple Mobile, Total Wireless, Tracfone, Net10, Mint, TracFone, and H2O.\r\nSuperfast 5G Performance. Get the speed you need to make the most of 5G connection with a Snapdragon 480 plus 5G processor.\r\nAdvanced 48MP camera system. Capture beautifully detailed photos day or night, and explore up close with a dedicated Macro Vision lens.\r\nIncredibly fluid 120HZ display. Enjoy smooth gameplay and seamless scrolling on a large 6.5\" display that still fits comfortably in your hand.\r\nDolby Atmos and stereo speakers. Immerse yourself in multidimensional sound, listening with improved bass, cleaner vocals, and more clarity.\r\n5G-friendly battery life. Go more than a full day on a singel charge of the massive capacity 5000mAh battery.\r\nExplore up close. The dedicated Macro Vision camera brings you incredibly close to your subject, so you capture the tiny details you d miss with a standard lens.', 1500, 'st', 'https://m.media-amazon.com/images/I/61vgbLrWDyL._AC_UY327_FMwebp_QL65_.jpg', 22),
('yrtryt', 'trtuy', 5544, 'shd', 'uploads/contact-mail.png', 26),
('hghf', 'gffyhg', 65566, 'hello', 'uploads/Profile-Transparent.png', 27),
('hghf', 'gffyhg', 65566, 'gs', 'uploads/Profile-Transparent.png', 28),
('hghf', 'gffyhg', 65566, 'lc', 'uploads/Profile-Transparent.png', 29),
('gg', 'gg', 66, 'wt', 'uploads/téléchargement.png', 30);

-- --------------------------------------------------------

--
-- Structure de la table users
--

CREATE TABLE users (
  username varchar(255) NOT NULL,
  email varchar(255) NOT NULL,
  password varchar(255) NOT NULL,
  id int(11) NOT NULL,
  resp enum('admin','user') NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table users
--

INSERT INTO users (username, email, password, id, resp) VALUES
('issam', 'issam1@gmail.com', '$2y$10$W4YlEIb0NSC93Je/s4Gqwe6L1NxcUWsconUVf3re8pOm7ja5KzIjS', 1, 'admin'),
('yassine', 'yassine@gmail.com', '$2y$10$cykUzD/tW3unLBlIK9nCpOSdaPd.8T8ZtQR3fYUDDfpeNHZY9oXTa', 3, 'user'),
('hghbjb', 'ff@gmail.com', '$2y$10$arIzUhO.6W3wBfIAvsprWuY7paq4NsZN./TfOx981wjnetabQ6PHW', 4, 'user'),
('issam', 'issam1@gmail.com', '$2y$10$z6AAEIOiAKObcINqsDQW2OFucQTBU7fR8NlirTZrrzSEg3OQxDSJi', 5, 'user'),
('issam 123', 'issamissam@gmail.com', '$2y$10$Jw.jsfF.uL68Xvn/TYXoK.4J9nRZNBV1iboj60FehL2ZmEM0LYfvW', 6, 'user'),
('issam hhhh', 'aaaaa@gmail.com', '$2y$10$qczF2a20nnG2WUceF3v20ekU.XadqWo4YGtQ8KHKFyA8UIG6mDHuC', 7, 'user'),
('issam bbb', 'ddddd@gmail.com', '$2y$10$4O8m5QIuw82BPxSqObAyOOrS.bqIgMtEe/rlDdmdyfmYJHGuBcFdy', 8, 'user'),
('issamjjjj', 'ffff@gmail.com', '$2y$10$Tb0aerbhBk25FQ3sp063YuSMKAc9rM.qqpq1OcTnKioFbPyGw4fhi', 9, 'user');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table categories
--
ALTER TABLE categories
  ADD PRIMARY KEY (id);

--
-- Index pour la table products
--
ALTER TABLE products
  ADD PRIMARY KEY (id);

--
-- Index pour la table users
--
ALTER TABLE users
  ADD PRIMARY KEY (id);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table categories
--
ALTER TABLE categories
  MODIFY id int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT pour la table products
--
ALTER TABLE products
  MODIFY id int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT pour la table users
--
ALTER TABLE users
  MODIFY id int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!401
