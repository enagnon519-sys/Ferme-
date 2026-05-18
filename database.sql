-- Base de données pour la Ferme ENAGNON
-- Créée le 03/05/2026

CREATE DATABASE IF NOT EXISTS ferme_enagnon CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ferme_enagnon;

-- Table administrateurs
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('super_admin', 'admin') DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Table formations
CREATE TABLE IF NOT EXISTS formations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(200) NOT NULL,
    description TEXT,
    contenu TEXT,
    duree VARCHAR(50),
    prix DECIMAL(10,2),
    image VARCHAR(255),
    statut ENUM('actif', 'inactif') DEFAULT 'actif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Table inscriptions aux formations
CREATE TABLE IF NOT EXISTS inscriptions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    formation_id INT NOT NULL,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    telephone VARCHAR(20),
    message TEXT,
    statut ENUM('nouveau', 'confirmé', 'annulé') DEFAULT 'nouveau',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (formation_id) REFERENCES formations(id) ON DELETE CASCADE
);

-- Table partenariats
CREATE TABLE IF NOT EXISTS partenariats (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom_entreprise VARCHAR(200) NOT NULL,
    nom_contact VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    telephone VARCHAR(20),
    type_partenariat ENUM('investissement', 'distribution', 'commercial', 'autre') NOT NULL,
    description TEXT,
    statut ENUM('nouveau', 'en_cours', 'accepté', 'refusé') DEFAULT 'nouveau',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Table messages contact
CREATE TABLE IF NOT EXISTS messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    telephone VARCHAR(20),
    sujet VARCHAR(200),
    message TEXT NOT NULL,
    statut ENUM('non_lu', 'lu', 'traité') DEFAULT 'non_lu',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table galerie
CREATE TABLE IF NOT EXISTS galerie (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(200),
    description TEXT,
    image VARCHAR(255) NOT NULL,
    categorie ENUM('ferme', 'animaux', 'formations', 'pdg', 'installations') NOT NULL,
    statut ENUM('actif', 'inactif') DEFAULT 'actif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table produits/élevages
CREATE TABLE IF NOT EXISTS produits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(200) NOT NULL,
    categorie ENUM('porcs', 'aulacodes', 'volailles', 'agricole') NOT NULL,
    description TEXT,
    prix DECIMAL(10,2),
    image VARCHAR(255),
    caracteristiques TEXT,
    statut ENUM('disponible', 'indisponible') DEFAULT 'disponible',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Table newsletter
CREATE TABLE IF NOT EXISTS newsletter (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) UNIQUE NOT NULL,
    statut ENUM('actif', 'inactif') DEFAULT 'actif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table témoignages
CREATE TABLE IF NOT EXISTS temoignages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    fonction VARCHAR(100),
    message TEXT NOT NULL,
    note INT DEFAULT 5,
    image VARCHAR(255),
    statut ENUM('actif', 'inactif') DEFAULT 'actif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table statistiques
CREATE TABLE IF NOT EXISTS statistiques (
    id INT AUTO_INCREMENT PRIMARY KEY,
    type_stat VARCHAR(50) NOT NULL,
    valeur INT NOT NULL,
    date_stat DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insertion des données initiales

-- Administrateur par défaut
INSERT INTO admins (nom, email, password, role) VALUES 
('Administrateur ENAGNON', 'admin@enagnon.bj', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'super_admin');

-- Formations initiales
INSERT INTO formations (titre, description, contenu, duree, prix, statut) VALUES 
('Formation en Élevage Porcin Moderne', 'Apprenez les techniques modernes d élevage de porcs', 'Formation complète sur l élevage porcin moderne avec les dernières techniques', '3 semaines', 50000, 'actif'),
('Formation en Élevage d Aulacodes', 'Maîtrisez l élevage des aulacodes (grands rongeurs)', 'Formation pratique sur l élevage des aulacodes pour la production de viande', '2 semaines', 35000, 'actif'),
('Formation Avicole Spécialisée', 'Élevage moderne de volailles', 'Formation complète sur l élevage de poulets de chair et pondeuses', '4 semaines', 60000, 'actif'),
('Agriculture Moderne et Durable', 'Techniques agricoles innovantes', 'Formation sur les techniques agricoles modernes et durables', '3 semaines', 45000, 'actif');

-- Produits initiaux
INSERT INTO produits (nom, categorie, description, prix, caracteristiques, statut) VALUES 
('Porcs de race améliorée', 'porcs', 'Porcs de haute qualité pour reproduction et engraissement', 15000, 'Race Large White, croissance rapide, bonne conversion alimentaire', 'disponible'),
('Aulacodes sélectionnés', 'aulacodes', 'Aulacodes de grande taille pour production de viande', 8000, 'Poids adulte 2-3kg, reproduction rapide', 'disponible'),
('Poulets de chair ISA', 'volailles', 'Poulets de chair à croissance rapide', 2500, 'Prêt en 45 jours, poids 2.5kg', 'disponible'),
('Poules pondeuses Lohmann', 'volailles', 'Pondeuses à haute production', 3500, '300 œufs/an, qualité supérieure', 'disponible'),
('Maïs hybride improved', 'agricole', 'Semences de maïs à haut rendement', 1500, 'Rendement 8-10 tonnes/ha, résistant aux maladies', 'disponible');

-- Témoignages initiaux
INSERT INTO temoignages (nom, fonction, message, note, statut) VALUES 
('Koffi Akpovi', 'Éleveur', 'La formation en élevage porcin a transformé mon activité. Je recommande vivement !', 5, 'actif'),
('Adjoua Maria', 'Agricultrice', 'Les techniques agricoles modernes apprises à ENAGNON m ont permis d augmenter mes rendements de 60%', 5, 'actif'),
('Sylvain Gbaguidi', 'Entrepreneur', 'Excellent partenariat avec ENAGNON. Professionnalisme et qualité garantis', 5, 'actif');

-- Statistiques initiales
INSERT INTO statistiques (type_stat, valeur, date_stat) VALUES 
('visites', 1250, '2026-05-03'),
('formations', 45, '2026-05-03'),
('partenariats', 12, '2026-05-03'),
('produits_vendus', 289, '2026-05-03');

-- Index pour optimiser les performances
CREATE INDEX idx_formations_statut ON formations(statut);
CREATE INDEX idx_inscriptions_statut ON inscriptions(statut);
CREATE INDEX idx_partenariats_statut ON partenariats(statut);
CREATE INDEX idx_messages_statut ON messages(statut);
CREATE INDEX idx_galerie_categorie ON galerie(categorie);
CREATE INDEX idx_produits_categorie ON produits(categorie);
CREATE INDEX idx_produits_statut ON produits(statut);
CREATE INDEX idx_temoignages_statut ON temoignages(statut);
CREATE INDEX idx_statistiques_date ON statistiques(date_stat);
