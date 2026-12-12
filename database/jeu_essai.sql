-- JEU D'ESSAI - MON COACH SANTE
-- Base de données : mon_coach_sante_test
-- 3 utilisateurs, 6 mesures, 3 objectifs,
-- 2 invitations, 2 relations et 2 encouragements.

USE mon_coach_sante_test;

-- 1. UTILISATEURS
INSERT INTO utilisateurs
(id_utilisateur, email, pseudonyme, mot_de_passe, date_de_naissance, taille_reference)
VALUES
(1, 'alice.test@example.com', 'AliceTest', '$2y$10$jeuEssaiAliceHashInutilisable000000000000000000000000000', '1995-04-12', 1.68),
(2, 'benoit.test@example.com', 'BenoitTest', '$2y$10$jeuEssaiBenoitHashInutilisable000000000000000000000000', '1988-09-23', 1.80),
(3, 'claire.test@example.com', 'ClaireTest', '$2y$10$jeuEssaiClaireHashInutilisable000000000000000000000000', '2000-01-30', 1.62);

-- 2. MESURES
INSERT INTO mesures
(id_mesure, id_utilisateur, date_de_mesure, poids, taille, commentaire)
VALUES
(1, 1, '2026-11-20', 70.00, 1.68, 'Mesure initiale'),
(2, 1, '2026-11-27', 69.50, 1.68, 'Bonne progression'),
(3, 1, '2026-12-04', 69.00, 1.68, 'Objectif en bonne voie'),
(4, 2, '2026-11-25', 85.00, 1.80, 'Première mesure'),
(5, 2, '2026-12-05', 84.50, 1.80, 'Suivi régulier'),
(6, 3, '2026-12-01', 58.00, 1.62, 'Mesure de départ');

-- 3. OBJECTIFS
INSERT INTO objectifs
(id_objectif, id_utilisateur, type_objectif, valeur_depart, valeur_cible,
 date_debut, date_echeance, statut, est_partage)
VALUES
(1, 1, 'poids', 70.00, 67.00, '2026-11-20', '2027-03-20', 'en_cours', TRUE),
(2, 2, 'imc', 26.20, 24.90, '2026-11-25', '2027-04-25', 'atteint', TRUE),
(3, 3, 'regularite', NULL, 3.00, '2026-12-01', '2027-02-01', 'abandonne', FALSE);

-- 4. INVITATIONS
INSERT INTO invitations
(id_invitation, expediteur_id, destinataire_id, type_lien,
 date_envoi, date_expiration, statut)
VALUES
(1, 1, 2, 'ami', '2026-12-01 10:00:00', '2027-01-01 10:00:00', 'acceptee'),
(2, 3, 1, 'famille', '2026-12-05 14:30:00', '2027-01-05 14:30:00', 'en_attente');

-- 5. RELATIONS
INSERT INTO relations
(id_relation, utilisateur_a_id, utilisateur_b_id,
 niveau_a_vers_b, niveau_b_vers_a, date_creation, type_lien)
VALUES
(1, 1, 2, 'complet', 'tendance', '2026-12-01 10:15:00', 'ami'),
(2, 1, 3, 'objectifs', 'aucun', '2026-12-05 14:45:00', 'famille');

-- 6. ENCOURAGEMENTS
INSERT INTO encouragements
(id_encouragement, id_objectif, id_auteur, message, date_envoi)
VALUES
(1, 1, 2, 'Bravo Alice, continue tes efforts !', '2026-12-06 09:00:00'),
(2, 2, 1, 'Félicitations pour tes progrès !', '2026-12-06 09:30:00');