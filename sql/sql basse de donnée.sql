-- basse de donnees 

CREATE DATABASE IF NOT EXISTS cinephile CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE cinephile;

-- users --> données des utilisateurs vis-a-vis de leur inscriptions et achats 
CREATE TABLE IF NOT EXISTS utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pseudo VARCHAR(60) NOT NULL UNIQUE,
    email VARCHAR(150) NOT NULL UNIQUE,
    mot_de_passe_hash VARCHAR(255) NOT NULL,
    cree_le DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- movies --> les filmes proposées 
CREATE TABLE IF NOT EXISTS films (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(150) NOT NULL,
    directeur VARCHAR(120) NOT NULL,
    acteurs VARCHAR(255) NOT NULL,
    categorie ENUM('action', 'drame') NOT NULL,
    prix DECIMAL(6,2) NOT NULL,
    image VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    ajoute_le DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- articles + panier --> panier persistant 
CREATE TABLE IF NOT EXISTS articles_panier (
    id INT AUTO_INCREMENT PRIMARY KEY,
    utilisateur_id INT NOT NULL,
    film_id INT NOT NULL,
    quantite INT NOT NULL DEFAULT 1,
    UNIQUE KEY uq_utilisateur_film (utilisateur_id, film_id),
    CONSTRAINT fk_panier_utilisateur FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE,
    CONSTRAINT fk_panier_film FOREIGN KEY (film_id) REFERENCES films(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- achats --> l'historique des achats du client 
CREATE TABLE IF NOT EXISTS achats (
    id INT AUTO_INCREMENT PRIMARY KEY,
    utilisateur_id INT NOT NULL,
    film_id INT NOT NULL,
    prix_paye DECIMAL(6,2) NOT NULL,
    achete_le DATETIME DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_achat_utilisateur FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE,
    CONSTRAINT fk_achat_film FOREIGN KEY (film_id) REFERENCES films(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- films = 10  action + 10  drame 
INSERT INTO films (titre, directeur, acteurs, categorie, prix, image, description) VALUES
('Extraction Nocturne', 'Marcus Vance', 'Elena Rostova, Liam Kerr', 'action', 9.99, 'assets/placeholder.svg', 'Un convoi clandestin traverse une métropole sous haute tension.'),
('Ligne de Feu 09', 'Marcus Vance', 'Liam Kerr, Sofia Chen', 'action', 7.99, 'assets/placeholder.svg', 'Une unité d''intervention doit sécuriser un port avant l''aube.'),
('Vitesse Critique', 'Claire Moreau', 'David Park, Nadia Benali', 'action', 8.50, 'assets/placeholder.svg', 'Courses poursuites à haut risque sur les routes de montagne.'),
('Protocole Omega', 'Claire Moreau', 'David Park, Thomas Reed', 'action', 11.00, 'assets/placeholder.svg', 'Un agent de terrain découvre une faille dans un système de défense.'),
('Canyon Rouge', 'Kenji Takahashi', 'Sofia Chen, Lucas Meyer', 'action', 6.99, 'assets/placeholder.svg', 'Survie et embuscade au cœur d''un désert isolé.'),
('Dernier Rempart', 'Kenji Takahashi', 'Lucas Meyer, Elena Rostova', 'action', 9.50, 'assets/placeholder.svg', 'Défense d''une station isolée face à une attaque coordonnée.'),
('Sillage d''Acier', 'Henrik Lind', 'Thomas Reed, Nadia Benali', 'action', 10.50, 'assets/placeholder.svg', 'Opération maritime en mer du Nord sous météo extrême.'),
('Frappe Sèche', 'Henrik Lind', 'Nadia Benali, Liam Kerr', 'action', 7.50, 'assets/placeholder.svg', 'Infiltration éclair dans un complexe industriel sécurisé.'),
('Horizon Blindé', 'Samira Haddad', 'Elena Rostova, David Park', 'action', 8.99, 'assets/placeholder.svg', 'Escorte d''un témoin clé à travers une zone bouclée.'),
('Chute Libre', 'Samira Haddad', 'Lucas Meyer, Sofia Chen', 'action', 9.99, 'assets/placeholder.svg', 'Mission de sauvetage en haute altitude avec un temps limité.'),

('L''Hiver des Tilleuls', 'Camille Laurent', 'Clara Beaumont, Julien Mercier', 'drame', 7.99, 'assets/placeholder.svg', 'Deux sœurs se retrouvent dans la maison familiale après dix ans d''absence.'),
('Lettres de Novembre', 'Camille Laurent', 'Julien Mercier, Amira Mansouri', 'drame', 6.50, 'assets/placeholder.svg', 'Un échange épistolaire bouleverse le quotidien d''un archiviste.'),
('La Maison sur la Falaise', 'Pauline Girard', 'Amira Mansouri, Noah Klein', 'drame', 8.50, 'assets/placeholder.svg', 'Un peintre cherche un nouveau départ dans un village côtier.'),
('Le Dernier Accord', 'Pauline Girard', 'Noah Klein, Clara Beaumont', 'drame', 9.00, 'assets/placeholder.svg', 'Les tensions d''un quatuor à cordes la veille d''un grand concert.'),
('Les Voix du Port', 'Antoine Delacroix', 'Sarah Dupont, Julien Mercier', 'drame', 7.50, 'assets/placeholder.svg', 'La reconversion d''ouvriers face à la fermeture d''un chantier naval.'),
('Sous le Même Toit', 'Antoine Delacroix', 'Clara Beaumont, Sarah Dupont', 'drame', 8.00, 'assets/placeholder.svg', 'Trois générations apprennent à cohabiter dans un appartement ancien.'),
('Un Été à Verre', 'Inès Benjelloun', 'Amira Mansouri, David Park', 'drame', 6.99, 'assets/placeholder.svg', 'Une jeune diplômée retourne dans sa ville natale le temps d''un été.'),
('Les Pas Légers', 'Inès Benjelloun', 'Sarah Dupont, Noah Klein', 'drame', 8.99, 'assets/placeholder.svg', 'Le chemin de reconstruction d''une athlète après une blessure.'),
('L''Encre et la Pierre', 'Sébastien Roche', 'Julien Mercier, Inès Benjelloun', 'drame', 7.99, 'assets/placeholder.svg', 'La restauration d''un bâtiment ancien révèle une histoire oubliée.'),
('Demain à L''Aube', 'Sébastien Roche', 'Noah Klein, Amira Mansouri', 'drame', 9.50, 'assets/placeholder.svg', 'Une nuit d''attente et de confidences avant un départ définitif.');


-- URL filmes 
UPDATE films
SET
    categorie = 'action',
    image = 'https://exemple.com/affiche-film1.jpg',
    description = 'Résumé détaillé du film ici...'
WHERE id = 1;



