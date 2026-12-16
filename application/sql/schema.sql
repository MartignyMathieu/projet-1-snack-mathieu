-- Base de données de l'application Snack Ti-Payet (MySQL / MariaDB)
-- À importer une fois avec phpMyAdmin, en local (WampServer) puis sur l'hébergeur.

SET NAMES utf8mb4;

CREATE TABLE barquette (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nom VARCHAR(80) NOT NULL,
    description VARCHAR(255) NOT NULL DEFAULT '',
    prix DECIMAL(6,2) NOT NULL,
    photo VARCHAR(120) NULL,
    aucun_allergene TINYINT(1) NOT NULL DEFAULT 0,
    disponible TINYINT(1) NOT NULL DEFAULT 1,
    publiee TINYINT(1) NOT NULL DEFAULT 1,
    ordre INT NOT NULL DEFAULT 0,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Liste fixe des 14 allergènes réglementaires (règlement INCO, RG15)
CREATE TABLE allergene (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nom VARCHAR(40) NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE barquette_allergene (
    barquette_id INT UNSIGNED NOT NULL,
    allergene_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (barquette_id, allergene_id),
    FOREIGN KEY (barquette_id) REFERENCES barquette(id) ON DELETE CASCADE,
    FOREIGN KEY (allergene_id) REFERENCES allergene(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE commande (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    date_commande DATETIME NOT NULL,
    service VARCHAR(5) NOT NULL,              -- midi ou soir
    nom_client VARCHAR(60) NOT NULL,
    prenom_client VARCHAR(60) NOT NULL,
    telephone VARCHAR(10) NOT NULL,
    total DECIMAL(7,2) NOT NULL,
    statut VARCHAR(12) NOT NULL DEFAULT 'en_attente', -- en_attente, prete, retiree, non_retiree
    PRIMARY KEY (id),
    KEY idx_commande_date (date_commande)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE ligne_commande (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    commande_id INT UNSIGNED NOT NULL,
    barquette_id INT UNSIGNED NOT NULL,
    nom_plat VARCHAR(80) NOT NULL,
    quantite INT UNSIGNED NOT NULL,
    prix_unitaire DECIMAL(6,2) NOT NULL,
    PRIMARY KEY (id),
    FOREIGN KEY (commande_id) REFERENCES commande(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE gerant (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    identifiant VARCHAR(40) NOT NULL,
    mot_de_passe_hache VARCHAR(255) NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_gerant_identifiant (identifiant)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO allergene (id, nom) VALUES
(1, 'Gluten'), (2, 'Crustacés'), (3, 'Œufs'), (4, 'Poisson'), (5, 'Arachides'),
(6, 'Soja'), (7, 'Lait'), (8, 'Fruits à coque'), (9, 'Céleri'), (10, 'Moutarde'),
(11, 'Sésame'), (12, 'Sulfites'), (13, 'Lupin'), (14, 'Mollusques');

-- Plats d'exemple (le gérant les modifie ensuite depuis « Ma carte »)
INSERT INTO barquette (id, nom, description, prix, aucun_allergene, disponible, ordre) VALUES
(1, 'Carri poulet', 'Poulet au curcuma, riz, grains et rougail', 8.00, 0, 1, 1),
(2, 'Rougail saucisse', 'Saucisses fumées, riz, grains et rougail', 8.00, 1, 1, 2),
(3, 'Carri porc', 'Porc mijoté, riz, grains et rougail', 8.50, 0, 1, 3),
(4, 'Carri poisson', 'Poisson au curcuma, riz, grains (le vendredi)', 9.00, 0, 1, 4);

INSERT INTO barquette_allergene (barquette_id, allergene_id) VALUES (1, 9), (3, 9), (4, 4);

-- Le compte gérant n'est pas créé ici : au premier passage sur /gerant/connexion,
-- l'application propose de le créer (mot de passe haché avec password_hash).
