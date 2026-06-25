SET NAMES utf8mb4;

INSERT INTO agences (ville) VALUES
('Paris'), ('Lyon'), ('Marseille'), ('Toulouse'), ('Nice'), ('Nantes'),
('Strasbourg'), ('Montpellier'), ('Bordeaux'), ('Lille'), ('Rennes'), ('Reims');

-- Mot de passe admin : Admin123! - Mot de passe utilisateurs : User123!
INSERT INTO utilisateurs (nom, prenom, email, telephone, password, role) VALUES
('Admin', 'Mehdi', 'admin@tpak.fr', '0600000000', '$2y$12$6fSHIwFLn7rz0CNgGs7C9eIbcDMS/6GBd5ZljK7Js9.Tr6K75NeQq', 'admin'),
('Martin', 'Alexandre', 'alexandre.martin@email.fr', '0612345678', '$2y$12$oHSA7xSfuYNjpryT4FIr2OAeRKtCMedwbVhaQacY1isdlsesZh3W6', 'user'),
('Dubois', 'Sophie', 'sophie.dubois@email.fr', '0698765432', '$2y$12$oHSA7xSfuYNjpryT4FIr2OAeRKtCMedwbVhaQacY1isdlsesZh3W6', 'user'),
('Bernard', 'Julien', 'julien.bernard@email.fr', '0622446688', '$2y$12$oHSA7xSfuYNjpryT4FIr2OAeRKtCMedwbVhaQacY1isdlsesZh3W6', 'user'),
('Moreau', 'Camille', 'camille.moreau@email.fr', '0611223344', '$2y$12$oHSA7xSfuYNjpryT4FIr2OAeRKtCMedwbVhaQacY1isdlsesZh3W6', 'user'),
('Lefèvre', 'Lucie', 'lucie.lefevre@email.fr', '0777889900', '$2y$12$oHSA7xSfuYNjpryT4FIr2OAeRKtCMedwbVhaQacY1isdlsesZh3W6', 'user');

INSERT INTO trajets (agence_depart_id, agence_arrivee_id, date_depart, date_arrivee, places_totales, places_disponibles, utilisateur_id) VALUES
(1, 2, DATE_ADD(CURRENT_DATE, INTERVAL 1 DAY) + INTERVAL 8 HOUR, DATE_ADD(CURRENT_DATE, INTERVAL 1 DAY) + INTERVAL 13 HOUR, 4, 3, 2),
(2, 3, DATE_ADD(CURRENT_DATE, INTERVAL 2 DAY) + INTERVAL 9 HOUR, DATE_ADD(CURRENT_DATE, INTERVAL 2 DAY) + INTERVAL 13 HOUR, 5, 2, 3),
(3, 5, DATE_ADD(CURRENT_DATE, INTERVAL 3 DAY) + INTERVAL 7 HOUR, DATE_ADD(CURRENT_DATE, INTERVAL 3 DAY) + INTERVAL 10 HOUR, 4, 1, 4),
(4, 9, DATE_ADD(CURRENT_DATE, INTERVAL 4 DAY) + INTERVAL 14 HOUR, DATE_ADD(CURRENT_DATE, INTERVAL 4 DAY) + INTERVAL 17 HOUR, 3, 2, 5),
(6, 10, DATE_ADD(CURRENT_DATE, INTERVAL 5 DAY) + INTERVAL 8 HOUR, DATE_ADD(CURRENT_DATE, INTERVAL 5 DAY) + INTERVAL 15 HOUR, 6, 4, 6),
(7, 8, DATE_ADD(CURRENT_DATE, INTERVAL 6 DAY) + INTERVAL 10 HOUR, DATE_ADD(CURRENT_DATE, INTERVAL 6 DAY) + INTERVAL 17 HOUR, 4, 3, 2),
(9, 1, DATE_ADD(CURRENT_DATE, INTERVAL 7 DAY) + INTERVAL 6 HOUR, DATE_ADD(CURRENT_DATE, INTERVAL 7 DAY) + INTERVAL 12 HOUR, 5, 0, 3),
(10, 11, DATE_ADD(CURRENT_DATE, INTERVAL 8 DAY) + INTERVAL 11 HOUR, DATE_ADD(CURRENT_DATE, INTERVAL 8 DAY) + INTERVAL 14 HOUR, 4, 2, 4),
(11, 12, DATE_ADD(CURRENT_DATE, INTERVAL 9 DAY) + INTERVAL 13 HOUR, DATE_ADD(CURRENT_DATE, INTERVAL 9 DAY) + INTERVAL 15 HOUR, 3, 1, 5),
(12, 1, DATE_ADD(CURRENT_DATE, INTERVAL 10 DAY) + INTERVAL 7 HOUR, DATE_ADD(CURRENT_DATE, INTERVAL 10 DAY) + INTERVAL 10 HOUR, 4, 3, 6);
