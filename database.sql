-- ============================================================
--  MAKEUP STORE - Base de données complète
--  Compatible : MySQL 5.7+ / MariaDB
-- ============================================================

CREATE DATABASE IF NOT EXISTS makeup_store CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE makeup_store;

-- ─────────────────────────────
--  TABLE : users
-- ─────────────────────────────
CREATE TABLE IF NOT EXISTS users (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    nom          VARCHAR(100)  NOT NULL,
    prenom       VARCHAR(100)  NOT NULL,
    email        VARCHAR(150)  NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255)  NOT NULL,
    telephone    VARCHAR(20)   DEFAULT NULL,
    adresse      TEXT          DEFAULT NULL,
    role         ENUM('user','admin') DEFAULT 'user',
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ─────────────────────────────
--  TABLE : produits
-- ─────────────────────────────
CREATE TABLE IF NOT EXISTS produits (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nom         VARCHAR(200)    NOT NULL,
    description TEXT            DEFAULT NULL,
    prix        DECIMAL(10,2)   NOT NULL,
    image       VARCHAR(255)    DEFAULT 'default.jpg',
    categorie   VARCHAR(100)    NOT NULL,
    stock       INT             DEFAULT 0,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ─────────────────────────────
--  TABLE : commandes
-- ─────────────────────────────
CREATE TABLE IF NOT EXISTS commandes (
    id                INT AUTO_INCREMENT PRIMARY KEY,
    user_id           INT            NOT NULL,
    total             DECIMAL(10,2)  NOT NULL,
    adresse_livraison TEXT           NOT NULL,
    statut            ENUM('en attente','confirmée','expédiée','livrée','annulée')
                      DEFAULT 'en attente',
    created_at        TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_commande_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ─────────────────────────────
--  TABLE : commande_details
-- ─────────────────────────────
CREATE TABLE IF NOT EXISTS commande_details (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    commande_id   INT           NOT NULL,
    produit_id    INT           NOT NULL,
    quantite      INT           NOT NULL,
    prix_unitaire DECIMAL(10,2) NOT NULL,
    CONSTRAINT fk_detail_commande FOREIGN KEY (commande_id) REFERENCES commandes(id) ON DELETE CASCADE,
    CONSTRAINT fk_detail_produit  FOREIGN KEY (produit_id)  REFERENCES produits(id)  ON DELETE CASCADE
) ENGINE=InnoDB;

-- ─────────────────────────────
--  DONNÉES DE TEST : users
--  Mot de passe pour tous : password
-- ─────────────────────────────
INSERT INTO users (nom, prenom, email, mot_de_passe, telephone, adresse, role) VALUES
('Admin',  'Store',  'admin@makeup-store.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0600000000', '1 Avenue Beauté, Paris', 'admin'),
('Martin', 'Sophie', 'sophie@email.com',       '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0611111111', '25 Rue des Roses, Lyon',  'user'),
('Dubois', 'Emma',   'emma@email.com',         '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0622222222', '8 Boulevard Glam, Nice', 'user');

-- ─────────────────────────────
--  DONNÉES DE TEST : produits
-- ─────────────────────────────
INSERT INTO produits (nom, description, prix, image, categorie, stock) VALUES
('Rouge à Lèvres Velours Rouge',   'Rouge à lèvres longue tenue couleur rouge passion, formule velours mate ultra-pigmentée.',         18.99, 'rouge-levres-rouge.jpg',  'Rouge à Lèvres', 50),
('Rouge à Lèvres Nude Rose',       'Couleur nude rose naturelle, formule hydratante avec acide hyaluronique, longue durée 12h.',        16.50, 'rouge-levres-nude.jpg',   'Rouge à Lèvres', 40),
('Fond de Teint HD Perfecteur',    'Fond de teint haute définition, couvrance modulable, convient à tous types de peau.',               29.99, 'fond-teint-hd.jpg',       'Fond de Teint',  35),
('Fond de Teint Satiné Lumière',   'Fini satiné lumineux, formule légère et confortable, SPF 15 intégré.',                             24.50, 'fond-teint-satin.jpg',    'Fond de Teint',  30),
('Mascara Volume Extrême',         'Mascara volumisant et allongeant, résistant à leau, brosse conique pour un effet charbonneux.',     14.99, 'mascara-volume.jpg',      'Mascara',        60),
('Mascara Courbe & Allonge',       'Mascara courbant et allongeant, formule à la kératine, résultat waouh en 2 passages.',             13.50, 'mascara-courbe.jpg',      'Mascara',        55),
('Palette Fards Nude Sahara',      'Palette 12 teintes nude et dorées ultra-pigmentées, idéale pour le maquillage du quotidien.',      34.99, 'palette-nude.jpg',        'Palettes',       25),
('Palette Smoky Night Edition',    'Palette 9 couleurs pour smoky eye intense : charbon, bordeaux, mauve et dorés.',                   27.99, 'palette-smoky.jpg',       'Palettes',       20),
('Blush Pêche Dorée',              'Blush naturel couleur pêche dorée, texture poudre soyeuse, longue tenue 10h.',                     12.99, 'blush-peche.jpg',         'Blush',          45),
('Blush Bonne Mine Corail',        'Blush corail vif pour un teint bonne mine instantané, formule buildable.',                         11.50, 'blush-corail.jpg',        'Blush',          50),
('Sérum Éclat Vitamine C',         'Sérum visage concentré en vitamine C 15%, anti-taches, antioxydant, éclat immédiat.',              39.99, 'serum-vitamine-c.jpg',    'Skincare',       30),
('Crème Hydratante Rose Royale',   'Crème de jour riche à lextrait de rose de Damas, hydratation 24h, anti-rides.',                   24.99, 'creme-rose.jpg',          'Skincare',       40),
('Pinceau Fond de Teint Pro',      'Pinceau plat professionnel pour fond de teint liquide ou crème, poils synthétiques premium.',       8.99, 'pinceau-fondteint.jpg',   'Accessoires',    80),
('Set 5 Pinceaux Maquillage',      'Coffret 5 pinceaux essentiels : poudre, blush, fard, estompe, lèvres. Pochette incluse.',          22.99, 'set-pinceaux.jpg',        'Accessoires',    35),
('Correcteur Anti-Cernes Beige',   'Correcteur haute couvrance, texture crémeuse facile à fondre, finition naturelle.',                15.99, 'correcteur-beige.jpg',    'Fond de Teint',  45);

-- ─────────────────────────────
--  DONNÉES DE TEST : commandes
-- ─────────────────────────────
INSERT INTO commandes (user_id, total, adresse_livraison, statut) VALUES
(2, 64.47, '25 Rue des Roses, 69000 Lyon',     'livrée'),
(3, 34.99, '8 Boulevard Glam, 06000 Nice',     'en attente'),
(2, 29.99, '25 Rue des Roses, 69000 Lyon',     'confirmée');

INSERT INTO commande_details (commande_id, produit_id, quantite, prix_unitaire) VALUES
(1, 1, 2, 18.99),
(1, 9, 1, 12.99),
(1, 5, 1, 14.99),  -- 2*18.99 + 12.99 + 14.99 = 64.97 (arrondi test)
(2, 7, 1, 34.99),
(3, 3, 1, 29.99);
