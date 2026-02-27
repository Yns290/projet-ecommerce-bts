    -- ============================================================
    -- Base de données : TechShop - E-commerce Matériel Informatique
    -- BTS SIO SLAM
    -- ============================================================

    DROP DATABASE IF EXISTS techshop;
    CREATE DATABASE techshop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
    USE techshop;

    -- ============================================================
    -- Table : categories
    -- ============================================================
    CREATE TABLE categories (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nom VARCHAR(100) NOT NULL,
        description TEXT
    ) ENGINE=InnoDB;

    -- ============================================================
    -- Table : produits
    -- ============================================================
    CREATE TABLE produits (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nom VARCHAR(255) NOT NULL,
        description TEXT,
        prix DECIMAL(10, 2) NOT NULL,
        image VARCHAR(255) DEFAULT 'default.jpg',
        id_categorie INT NOT NULL,
        date_ajout DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (id_categorie) REFERENCES categories(id) ON DELETE CASCADE
    ) ENGINE=InnoDB;

    -- ============================================================
    -- Table : utilisateurs
    -- ============================================================
    CREATE TABLE utilisateurs (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nom VARCHAR(100) NOT NULL,
        prenom VARCHAR(100) NOT NULL,
        email VARCHAR(255) NOT NULL UNIQUE,
        mot_de_passe VARCHAR(255) NOT NULL,
        role ENUM('client', 'admin') DEFAULT 'client',
        date_inscription DATETIME DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB;

    -- ============================================================
    -- Table : adresses
    -- ============================================================
    CREATE TABLE adresses (
        id INT AUTO_INCREMENT PRIMARY KEY,
        id_utilisateur INT NOT NULL,
        nom VARCHAR(100) NOT NULL,
        rue VARCHAR(255) NOT NULL,
        complement VARCHAR(255) NULL,
        code_postal VARCHAR(20) NOT NULL,
        ville VARCHAR(100) NOT NULL,
        pays VARCHAR(100) NOT NULL DEFAULT 'France',
        FOREIGN KEY (id_utilisateur) REFERENCES utilisateurs(id) ON DELETE CASCADE
    ) ENGINE=InnoDB;

    -- ============================================================
    -- Table : livreurs
    -- ============================================================
    CREATE TABLE livreurs (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nom VARCHAR(100) NOT NULL,
        telephone VARCHAR(50) NULL,
        cout DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
        actif TINYINT(1) NOT NULL DEFAULT 1
    ) ENGINE=InnoDB;

    -- ============================================================
    -- Table : commandes
    -- ============================================================
    CREATE TABLE commandes (
        id INT AUTO_INCREMENT PRIMARY KEY,
        id_utilisateur INT NOT NULL,
        id_adresse INT NULL,
        id_livreur INT NULL,
        date_commande DATETIME DEFAULT CURRENT_TIMESTAMP,
        statut ENUM('en_attente', 'validee', 'expediee', 'livree', 'annulee') DEFAULT 'en_attente',
        frais_livraison DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
        total DECIMAL(10, 2) NOT NULL,
        FOREIGN KEY (id_utilisateur) REFERENCES utilisateurs(id) ON DELETE CASCADE,
        FOREIGN KEY (id_adresse) REFERENCES adresses(id) ON DELETE SET NULL,
        FOREIGN KEY (id_livreur) REFERENCES livreurs(id) ON DELETE SET NULL
    ) ENGINE=InnoDB;

    -- ============================================================
    -- Table : lignes_commande
    -- ============================================================
    CREATE TABLE lignes_commande (
        id INT AUTO_INCREMENT PRIMARY KEY,
        id_commande INT NOT NULL,
        id_produit INT NOT NULL,
        quantite INT NOT NULL DEFAULT 1,
        prix_unitaire DECIMAL(10, 2) NOT NULL,
        FOREIGN KEY (id_commande) REFERENCES commandes(id) ON DELETE CASCADE,
        FOREIGN KEY (id_produit) REFERENCES produits(id) ON DELETE CASCADE
    ) ENGINE=InnoDB;

    -- ============================================================
    -- Données de démonstration
    -- ============================================================

    -- Catégories
    INSERT INTO categories (nom, description) VALUES
    ('Claviers', 'Claviers mécaniques, sans fil et gaming'),
    ('Souris', 'Souris ergonomiques, gaming et bureautique'),
    ('Casques', 'Casques audio, gaming et professionnels'),
    ('Écrans', 'Moniteurs PC, gaming et bureautique'),
    ('Accessoires', 'Tapis de souris, hubs USB, webcams et autres accessoires');

    -- Produits
    INSERT INTO produits (nom, description, prix, image, id_categorie) VALUES
    -- Claviers (catégorie 1)
    ('Clavier Mécanique RGB Pro', 'Clavier mécanique avec switches Cherry MX Red, rétroéclairage RGB personnalisable et repose-poignet magnétique.', 89.99, 'clavier-mecanique-rgb.jpg', 1),
    ('Clavier Sans Fil Compact', 'Clavier sans fil Bluetooth, format compact 75%, compatible Windows et Mac. Autonomie 3 mois.', 59.99, 'clavier-sans-fil.jpg', 1),
    ('Clavier Gaming TKL', 'Clavier TKL (sans pavé numérique) avec switches optiques, rétroéclairage par touche et châssis aluminium.', 119.99, 'clavier-gaming-tkl.jpg', 1),

    -- Souris (catégorie 2)
    ('Souris Gaming Ultra-Légère', 'Souris gaming 63g, capteur optique 25600 DPI, câble paracord flexible. Idéale pour le FPS.', 69.99, 'souris-gaming-legere.jpg', 2),
    ('Souris Ergonomique Verticale', 'Souris verticale sans fil, design ergonomique pour réduire la fatigue. 6 boutons programmables.', 39.99, 'souris-ergonomique.jpg', 2),
    ('Souris Sans Fil Bureautique', 'Souris sans fil silencieuse, 3 boutons, molette crantée. Pile AA incluse, portée 10 mètres.', 19.99, 'souris-bureautique.jpg', 2),

    -- Casques (catégorie 3)
    ('Casque Gaming 7.1 Surround', 'Casque gaming avec son surround 7.1 virtuel, micro détachable et coussinets mémoire de forme.', 79.99, 'casque-gaming-71.jpg', 3),
    ('Casque Audio Studio', 'Casque circum-aural fermé, réponse en fréquence 10Hz-40kHz. Idéal pour le monitoring et la musique.', 129.99, 'casque-studio.jpg', 3),
    ('Écouteurs Bluetooth ANC', 'Écouteurs intra-auriculaires Bluetooth 5.3 avec réduction de bruit active. Autonomie 8h.', 49.99, 'ecouteurs-bluetooth.jpg', 3),

    -- Écrans (catégorie 4)
    ('Écran Gaming 27" 144Hz', 'Moniteur IPS 27 pouces, résolution QHD 2560x1440, 144Hz, temps de réponse 1ms, FreeSync.', 299.99, 'ecran-gaming-27.jpg', 4),
    ('Écran Bureautique 24" Full HD', 'Moniteur IPS 24 pouces, Full HD 1080p, anti-reflet, ports HDMI et DisplayPort.', 149.99, 'ecran-bureautique-24.jpg', 4),

    -- Accessoires (catégorie 5)
    ('Tapis de Souris XXL', 'Tapis de souris étendu 900x400mm, surface en tissu micro-texturé, base antidérapante.', 24.99, 'tapis-xxl.jpg', 5),
    ('Hub USB-C 7-en-1', 'Hub USB-C avec HDMI 4K, 3x USB 3.0, lecteur SD/microSD et charge Power Delivery 100W.', 44.99, 'hub-usb-c.jpg', 5),
    ('Webcam Full HD 1080p', 'Webcam 1080p 30fps avec micro intégré, correction automatique de luminosité et clip universel.', 34.99, 'webcam-1080p.jpg', 5);

    -- Administrateur par défaut (mot de passe : admin123)
    INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, role) VALUES
    ('Admin', 'TechShop', 'admin@techshop.fr', '$2y$10$8JrUXNZg.3/BpFdyeh0l2.Z5oO8D7/LBF18v5EOSVojIFaFNLsJGi', 'admin');

    -- Client de test (mot de passe : client123)
    INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, role) VALUES
    ('Dupont', 'Jean', 'jean.dupont@email.fr', '$2y$10$Q.ENFwKUlXBv/9IMlIXIWe0kYkOhqzjZbLEawi3WKng7n8gnJxKj.', 'client');

    -- Livreurs par défaut
    INSERT INTO livreurs (nom, telephone, cout, actif) VALUES
    ('Livraison standard', '0100000000', 0.00, 1),
    ('Express 24h', '0200000000', 9.90, 1);

    -- Adresses de démonstration pour le client de test
    INSERT INTO adresses (id_utilisateur, nom, rue, complement, code_postal, ville, pays) VALUES
    (2, 'Maison', '12 Rue de la Paix', 'Appartement 4B', '75002', 'Paris', 'France'),
    (2, 'Bureau', '45 Avenue des Champs-Élysées', '3ème étage', '75008', 'Paris', 'France');
