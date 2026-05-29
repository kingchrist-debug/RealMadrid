-- ================================================
-- REAL MADRID CF — BASE DE DONNÉES COMPLÈTE
-- Importer dans phpMyAdmin → base "realmadrid"
-- ================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ------------------------------------------------
-- TABLE : joueurs
-- ------------------------------------------------
CREATE TABLE IF NOT EXISTS `joueurs` (
  `id`          INT AUTO_INCREMENT PRIMARY KEY,
  `numero`      INT NOT NULL,
  `prenom`      VARCHAR(100) DEFAULT '',
  `nom`         VARCHAR(100) NOT NULL,
  `poste`       VARCHAR(100) NOT NULL,
  `categorie`   ENUM('Gardien','Défenseur','Milieu','Attaquant') NOT NULL,
  `nationalite` VARCHAR(10)  DEFAULT '',
  `image`       VARCHAR(255) DEFAULT '',
  `buts`        INT DEFAULT 0,
  `passes`      INT DEFAULT 0,
  `matchs`      INT DEFAULT 0,
  `description` TEXT,
  `actif`       TINYINT(1) DEFAULT 1,
  `ordre`       INT DEFAULT 0,
  `created_at`  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at`  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------
-- TABLE : matchs
-- ------------------------------------------------
CREATE TABLE IF NOT EXISTS `matchs` (
  `id`          INT AUTO_INCREMENT PRIMARY KEY,
  `competition` VARCHAR(150) NOT NULL,
  `adversaire`  VARCHAR(150) NOT NULL,
  `date_match`  DATETIME NOT NULL,
  `lieu`        VARCHAR(200) DEFAULT '',
  `domicile`    TINYINT(1) DEFAULT 1,
  `score_rm`    INT DEFAULT NULL,
  `score_adv`   INT DEFAULT NULL,
  `statut`      ENUM('programme','termine','annule') DEFAULT 'programme',
  `created_at`  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------
-- TABLE : trophees
-- ------------------------------------------------
CREATE TABLE IF NOT EXISTS `trophees` (
  `id`          INT AUTO_INCREMENT PRIMARY KEY,
  `competition` VARCHAR(200) NOT NULL,
  `nombre`      INT DEFAULT 0,
  `dernier`     YEAR DEFAULT NULL,
  `icone`       VARCHAR(50) DEFAULT 'ucl',
  `ordre`       INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------
-- TABLE : admins
-- ------------------------------------------------
CREATE TABLE IF NOT EXISTS `admins` (
  `id`          INT AUTO_INCREMENT PRIMARY KEY,
  `username`    VARCHAR(100) NOT NULL UNIQUE,
  `password`    VARCHAR(255) NOT NULL,
  `created_at`  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------
-- TABLE : galerie
-- ------------------------------------------------
CREATE TABLE IF NOT EXISTS `galerie` (
  `id`          INT AUTO_INCREMENT PRIMARY KEY,
  `titre`       VARCHAR(200) DEFAULT '',
  `image`       VARCHAR(255) NOT NULL,
  `ordre`       INT DEFAULT 0,
  `actif`       TINYINT(1) DEFAULT 1,
  `created_at`  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ================================================
-- DONNÉES : Joueurs 2025-2026
-- ================================================
INSERT INTO `joueurs` (`numero`,`prenom`,`nom`,`poste`,`categorie`,`nationalite`,`image`,`buts`,`passes`,`matchs`,`description`,`ordre`) VALUES
(1,  'Thibaut',  'Courtois',         'Gardien',          'Gardien',   '🇧🇪', 'player-courtois.png',  0,  0, 38, 'Meilleur gardien du monde, mur infranchissable.',         1),
(13, 'Andriy',   'Lunin',            'Gardien',          'Gardien',   '🇺🇦', 'player-lunin.png',     0,  0, 12, 'Doublure fiable et solide.',                              2),
(3,  'Éder',     'Militão',          'Défenseur central','Défenseur', '🇧🇷', 'player-militao.png',   3,  2, 34, 'Puissance et vitesse au cœur de la défense.',            3),
(22, 'Antonio',  'Rüdiger',          'Défenseur central','Défenseur', '🇩🇪', 'player-rudiger.png',   3,  1, 32, 'Leader défensif, redoutable aérien.',                     4),
(4,  'David',    'Alaba',            'Défenseur central','Défenseur', '🇦🇹', 'player-alaba.png',     1,  2, 20, 'Défenseur polyvalent d\'une élégance rare.',              5),
(24, 'Dean',     'Huijsen',          'Défenseur central','Défenseur', '🇳🇱', 'player-huijsen.png',   2,  1, 28, 'Jeune talent défensif au grand avenir.',                  6),
(17, 'Raúl',     'Asencio',          'Défenseur central','Défenseur', '🇪🇸', 'player-asencio.png',   2,  0, 22, 'Produit de la Castilla, défenseur prometteur.',           7),
(12, 'Trent',    'Alexander-Arnold', 'Latéral droit',    'Défenseur', '🏴󠁧󠁢󠁥󠁮󠁧󠁿', 'player-trent.png',     2,  6, 30, 'Latéral droit avec une vision de jeu exceptionnelle.',   8),
(18, 'Álvaro',   'Carreras',         'Latéral gauche',   'Défenseur', '🇪🇸', 'player-carreras.png',  1,  4, 26, 'Latéral gauche dynamique et offensif.',                   9),
(23, 'Ferland',  'Mendy',            'Latéral gauche',   'Défenseur', '🇫🇷', 'player-mendy.png',     1,  3, 24, 'Latéral gauche puissant et rapide.',                      10),
(5,  'Jude',     'Bellingham',       'Milieu offensif',  'Milieu',    '🏴󠁧󠁢󠁥󠁮󠁧󠁿', 'player-bellingham.png',18, 12, 40, 'Prodige anglais, moteur créatif du Real Madrid.',        11),
(6,  'Eduardo',  'Camavinga',        'Milieu',           'Milieu',    '🇫🇷', 'player-camavinga.png', 4,  7, 36, 'Milieu box-to-box d\'une maturité impressionnante.',      12),
(8,  'Federico', 'Valverde',         'Milieu',           'Milieu',    '🇺🇾', 'player-valverde.png',  9, 10, 38, 'Moteur infatigable, frappe de loin redoutable.',          13),
(14, 'Aurélien', 'Tchouaméni',       'Milieu défensif',  'Milieu',    '🇫🇷', 'player-tchouameni.png',3,  4, 32, 'Sentinelle défensive, récupérateur de balles.',           14),
(15, 'Arda',     'Güler',            'Milieu offensif',  'Milieu',    '🇹🇷', 'player-guler.png',     7,  9, 28, 'Pépite turque, technique et vision de jeu bluffantes.',   15),
(30, 'Franco',   'Mastantuono',      'Milieu offensif',  'Milieu',    '🇦🇷', 'player-mastantuono.png',5, 6, 22, 'Nouveau Messi argentin, prodige de River Plate.',         16),
(21, '',         'Brahim Díaz',      'Milieu offensif',  'Milieu',    '🇪🇸', 'player-brahim.png',    6,  7, 30, 'Milieu offensif technique, dribbleur imprévisible.',      17),
(10, 'Kylian',   'Mbappé',           'Attaquant',        'Attaquant', '🇫🇷', 'player-mbappe.png',   32, 11, 42, 'Le joueur le plus rapide du monde, machine à buts.',      18),
(7,  '',         'Vinicius Jr',      'Ailier gauche',    'Attaquant', '🇧🇷', 'player-vinicius.png', 25, 16, 40, 'Dribbleur hors pair, l\'un des meilleurs au monde.',      19),
(11, '',         'Rodrygo',          'Ailier droit',     'Attaquant', '🇧🇷', 'player-rodrygo.png',  12,  8, 36, 'Joueur des grands soirs, clutch player européen.',        20),
(9,  '',         'Endrick',          'Attaquant',        'Attaquant', '🇧🇷', 'player-endrick.png',  10,  5, 28, 'Phénomène brésilien, futur Ballon d\'Or potentiel.',      21);

-- ================================================
-- DONNÉES : Matchs
-- ================================================
INSERT INTO `matchs` (`competition`,`adversaire`,`date_match`,`lieu`,`domicile`,`score_rm`,`score_adv`,`statut`) VALUES
('LaLiga',              'FC Barcelone',    '2026-06-15 21:00:00', 'Santiago Bernabéu',   1, NULL, NULL, 'programme'),
('Ligue des Champions', 'Manchester City', '2026-06-18 21:00:00', 'Etihad Stadium',      0, NULL, NULL, 'programme'),
('LaLiga',              'Atlético Madrid', '2026-06-22 20:00:00', 'Metropolitano',       0, NULL, NULL, 'programme'),
('LaLiga',              'Villarreal',      '2026-05-10 16:15:00', 'Santiago Bernabéu',   1, 3,    1,    'termine'),
('LaLiga',              'Sevilla FC',      '2026-05-03 18:30:00', 'Ramón Sánchez-Pizjuán',0,2,   0,    'termine'),
('LaLiga',              'Athletic Bilbao', '2026-04-26 16:15:00', 'Santiago Bernabéu',   1, 2,    1,    'termine'),
('Ligue des Champions', 'Bayern Munich',   '2026-04-22 21:00:00', 'Allianz Arena',       0, 1,    0,    'termine'),
('LaLiga',              'Valencia CF',     '2026-04-19 16:15:00', 'Mestalla',            0, 3,    1,    'termine');

-- ================================================
-- DONNÉES : Trophées
-- ================================================
INSERT INTO `trophees` (`competition`,`nombre`,`dernier`,`icone`,`ordre`) VALUES
('Ligue des Champions', 15, 2024, 'ucl',    1),
('LaLiga',              36, 2024, 'laliga', 2),
('Copa del Rey',        20, 2023, 'copa',   3),
('Coupe du Monde Clubs', 5, 2022, 'mundial',4);

-- ================================================
-- ADMIN : mot de passe = Admin1234!
-- (bcrypt hashé)
-- ================================================
INSERT INTO `admins` (`username`, `password`) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

SET FOREIGN_KEY_CHECKS = 1;
