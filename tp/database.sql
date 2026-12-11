CREATE DATABASE IF NOT EXISTS tp_php CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tp_php;

-- TP01 : CRUD
CREATE TABLE IF NOT EXISTS etudiants (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(60) NOT NULL,
  prenom VARCHAR(60) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  filiere VARCHAR(80) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
INSERT IGNORE INTO etudiants (nom, prenom, email, filiere) VALUES
 ('Alaoui','Sara','sara@exemple.ma','Informatique'),
 ('Bennani','Youssef','youssef@exemple.ma','Réseaux'),
 ('Idrissi','Salma','salma@exemple.ma','Gestion');

-- TP03 : CHAT
CREATE TABLE IF NOT EXISTS chat_messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  pseudo VARCHAR(20) NOT NULL,
  message VARCHAR(500) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- TP05 : SESSION (comptes de démo créés par tp05_session/setup.php)
CREATE TABLE IF NOT EXISTS membres (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  email VARCHAR(100) NOT NULL,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- TP06 : UPLOAD
CREATE TABLE IF NOT EXISTS fichiers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom_original VARCHAR(255) NOT NULL,
  nom_stocke VARCHAR(64) NOT NULL UNIQUE,
  mime VARCHAR(100) NOT NULL,
  taille INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
