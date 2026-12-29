-- ------------------------------------------------------------
-- PrêtTech : jeu de données de démonstration
-- À lancer APRÈS les migrations :
--   mysql -u root prettech < data/demo.sql
-- Les dates sont calculées à partir d'aujourd'hui (CURDATE())
-- pour qu'il y ait toujours des emprunts en cours et en retard.
-- ------------------------------------------------------------
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;
TRUNCATE TABLE emprunt;
TRUNCATE TABLE emprunteur;
TRUNCATE TABLE materiel;
TRUNCATE TABLE categorie;
SET FOREIGN_KEY_CHECKS = 1;

INSERT INTO categorie (id, libelle) VALUES
(1, 'Ordinateur portable'),
(2, 'Caméra'),
(3, 'Vidéoprojecteur'),
(4, 'Kit réseau'),
(5, 'Tablette');

INSERT INTO materiel (id, reference, nom, description, date_achat, valeur, etat, categorie_id) VALUES
(1,  'PC-001',  'Dell Latitude 5440',        'Intel i5, 16 Go RAM, SSD 512 Go',         '2024-09-02', 950.00,  'en_service',    1),
(2,  'PC-002',  'Dell Latitude 5440',        'Intel i5, 16 Go RAM, SSD 512 Go',         '2024-09-02', 950.00,  'en_service',    1),
(3,  'PC-003',  'MacBook Air M2',            'Écran fissuré, envoyé au SAV',            '2023-10-15', 1199.00, 'en_reparation', 1),
(4,  'PC-004',  'Lenovo ThinkPad E14',       'Ryzen 5, 8 Go RAM',                       '2022-01-10', 720.00,  'en_service',    1),
(5,  'CAM-001', 'Canon EOS M50',             'Avec objectif 15-45 mm et sacoche',       '2022-03-10', 650.00,  'en_service',    2),
(6,  'CAM-002', 'GoPro Hero 12',             'Avec perche et 2 batteries',              '2025-04-18', 399.00,  'en_service',    2),
(7,  'VP-001',  'Epson EB-W51',              'Lampe grillée, non réparable',            '2020-01-20', 480.00,  'hors_service',  3),
(8,  'VP-002',  'BenQ MW560',                'Câble HDMI fourni',                       '2023-06-01', 520.00,  'en_service',    3),
(9,  'NET-001', 'Kit Cisco (switch + câbles)', 'Switch 8 ports, 10 câbles RJ45',        '2025-02-05', 320.00,  'en_service',    4),
(10, 'NET-002', 'Kit routeur TP-Link',       'Routeur + point d''accès Wi-Fi',          '2024-11-12', 180.00,  'en_service',    4),
(11, 'TAB-001', 'iPad 10e génération',       '64 Go, avec coque',                       '2025-01-08', 399.00,  'en_service',    5),
(12, 'TAB-002', 'Samsung Galaxy Tab S9 FE',  NULL,                                      '2025-01-08', 449.00,  'en_service',    5);

INSERT INTO emprunteur (id, nom, prenom, email) VALUES
(1, 'Durand',   'Léa',     'lea.durand@ecole.fr'),
(2, 'Martin',   'Tom',     'tom.martin@ecole.fr'),
(3, 'Nguyen',   'Sarah',   'sarah.nguyen@ecole.fr'),
(4, 'Benali',   'Yanis',   'yanis.benali@ecole.fr'),
(5, 'Lefèvre',  'Claire',  'claire.lefevre@ecole.fr'),
(6, 'Moreau',   'Julien',  'julien.moreau@ecole.fr');

INSERT INTO emprunt (materiel_id, emprunteur_id, date_emprunt, date_retour_prevue, date_retour) VALUES
-- emprunts terminés (historique)
(1,  1, CURDATE() - INTERVAL 60 DAY, CURDATE() - INTERVAL 53 DAY, CURDATE() - INTERVAL 54 DAY),
(5,  2, CURDATE() - INTERVAL 40 DAY, CURDATE() - INTERVAL 35 DAY, CURDATE() - INTERVAL 33 DAY),
(8,  5, CURDATE() - INTERVAL 20 DAY, CURDATE() - INTERVAL 19 DAY, CURDATE() - INTERVAL 19 DAY),
(3,  4, CURDATE() - INTERVAL 90 DAY, CURDATE() - INTERVAL 80 DAY, CURDATE() - INTERVAL 82 DAY),
-- emprunts en cours, dans les temps
(2,  3, CURDATE() - INTERVAL 2 DAY,  CURDATE() + INTERVAL 5 DAY,  NULL),
(6,  4, CURDATE() - INTERVAL 1 DAY,  CURDATE() + INTERVAL 6 DAY,  NULL),
(11, 6, CURDATE(),                   CURDATE() + INTERVAL 14 DAY, NULL),
-- emprunts en cours, EN RETARD
(5,  1, CURDATE() - INTERVAL 15 DAY, CURDATE() - INTERVAL 8 DAY,  NULL),
(9,  2, CURDATE() - INTERVAL 10 DAY, CURDATE() - INTERVAL 3 DAY,  NULL);
