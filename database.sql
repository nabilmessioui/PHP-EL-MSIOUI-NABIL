CREATE DATABASE IF NOT EXISTS bibliotheque CHARACTER SET utf8mb4;
USE bibliotheque;

CREATE TABLE utilisateurs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  login VARCHAR(50) NOT NULL UNIQUE,
  mot_de_passe VARCHAR(255) NOT NULL
);
CREATE TABLE livres (
  id INT AUTO_INCREMENT PRIMARY KEY,
  titre VARCHAR(150) NOT NULL,
  auteur VARCHAR(100) NOT NULL,
  quantite INT UNSIGNED NOT NULL DEFAULT 1
);
CREATE TABLE adherents (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE
);
CREATE TABLE emprunts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  livre_id INT NOT NULL,
  adherent_id INT NOT NULL,
  date_emprunt DATE NOT NULL,
  date_prevue DATE NOT NULL,
  date_retour DATE NULL,
  FOREIGN KEY (livre_id) REFERENCES livres(id),
  FOREIGN KEY (adherent_id) REFERENCES adherents(id)
);
INSERT INTO livres (titre, auteur, quantite) VALUES
('La Boîte à merveilles','Ahmed Sefrioui',4),
('Antigone','Jean Anouilh',3),
('Le Dernier Jour d''un condamné','Victor Hugo',2);
INSERT INTO adherents (nom, email) VALUES ('Adhérent Test','test@example.com');
