-- Création de la base de données de test
CREATE DATABASE IF NOT EXISTS mon_coach_sante_test
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE mon_coach_sante_test;

-- TABLE : utilisateurs
CREATE TABLE utilisateurs (
    id_utilisateur BIGINT UNSIGNED AUTO_INCREMENT,
    email VARCHAR(254) NOT NULL,
    pseudonyme VARCHAR(50) NOT NULL,
    mot_de_passe VARCHAR(255) NOT NULL,
    date_de_naissance DATE NULL,
    taille_reference DECIMAL(3,2) NULL,
    date_de_creation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_utilisateur),
    UNIQUE KEY uq_utilisateurs_email (email),
    UNIQUE KEY uq_utilisateurs_pseudonyme (pseudonyme),
    CONSTRAINT chk_utilisateurs_taille
        CHECK (taille_reference IS NULL OR taille_reference BETWEEN 0.50 AND 2.50)
) ENGINE=InnoDB;

-- TABLE : mesures
CREATE TABLE mesures (
    id_mesure BIGINT UNSIGNED AUTO_INCREMENT,
    id_utilisateur BIGINT UNSIGNED NOT NULL,
    date_de_mesure DATE NOT NULL,
    poids DECIMAL(5,2) NOT NULL,
    taille DECIMAL(3,2) NOT NULL,
    commentaire VARCHAR(500) NULL,
    PRIMARY KEY (id_mesure),
    UNIQUE KEY uq_mesures_utilisateur_date (id_utilisateur, date_de_mesure),
    CONSTRAINT fk_mesures_utilisateurs
        FOREIGN KEY (id_utilisateur)
        REFERENCES utilisateurs(id_utilisateur)
        ON DELETE CASCADE,
    CONSTRAINT chk_mesures_poids CHECK (poids BETWEEN 20 AND 350),
    CONSTRAINT chk_mesures_taille CHECK (taille BETWEEN 0.50 AND 2.50)
) ENGINE=InnoDB;

-- TABLE : objectifs
CREATE TABLE objectifs (
    id_objectif BIGINT UNSIGNED AUTO_INCREMENT,
    id_utilisateur BIGINT UNSIGNED NOT NULL,
    type_objectif ENUM('poids', 'imc', 'regularite') NOT NULL,
    valeur_depart DECIMAL(8,2) NULL,
    valeur_cible DECIMAL(8,2) NOT NULL,
    date_debut DATE NOT NULL,
    date_echeance DATE NOT NULL,
    statut ENUM('en_cours', 'atteint', 'expire', 'abandonne')
        NOT NULL DEFAULT 'en_cours',
    est_partage BOOLEAN NOT NULL DEFAULT FALSE,
    PRIMARY KEY (id_objectif),
    CONSTRAINT fk_objectifs_utilisateurs
        FOREIGN KEY (id_utilisateur)
        REFERENCES utilisateurs(id_utilisateur)
        ON DELETE CASCADE,
    CONSTRAINT chk_objectifs_dates CHECK (date_echeance >= date_debut)
) ENGINE=InnoDB;

-- TABLE : invitations
CREATE TABLE invitations (
    id_invitation BIGINT UNSIGNED AUTO_INCREMENT,
    expediteur_id BIGINT UNSIGNED NOT NULL,
    destinataire_id BIGINT UNSIGNED NOT NULL,
    type_lien ENUM('famille', 'ami') NOT NULL,
    date_envoi DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    date_expiration DATETIME NOT NULL,
    statut ENUM('en_attente', 'acceptee', 'refusee', 'expiree')
        NOT NULL DEFAULT 'en_attente',
    PRIMARY KEY (id_invitation),
    CONSTRAINT fk_invitations_expediteur
        FOREIGN KEY (expediteur_id)
        REFERENCES utilisateurs(id_utilisateur)
        ON DELETE CASCADE,
    CONSTRAINT fk_invitations_destinataire
        FOREIGN KEY (destinataire_id)
        REFERENCES utilisateurs(id_utilisateur)
        ON DELETE CASCADE,
    CONSTRAINT chk_invitations_utilisateurs
        CHECK (expediteur_id <> destinataire_id),
    CONSTRAINT chk_invitations_dates
        CHECK (date_expiration > date_envoi)
) ENGINE=InnoDB;

-- TABLE : relations
CREATE TABLE relations (
    id_relation BIGINT UNSIGNED AUTO_INCREMENT,
    utilisateur_a_id BIGINT UNSIGNED NOT NULL,
    utilisateur_b_id BIGINT UNSIGNED NOT NULL,
    niveau_a_vers_b ENUM('aucun', 'objectifs', 'tendance', 'complet')
        NOT NULL DEFAULT 'aucun',
    niveau_b_vers_a ENUM('aucun', 'objectifs', 'tendance', 'complet')
        NOT NULL DEFAULT 'aucun',
    date_creation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    type_lien ENUM('famille', 'ami') NOT NULL,
    PRIMARY KEY (id_relation),
    UNIQUE KEY uq_relations_utilisateurs (utilisateur_a_id, utilisateur_b_id),
    CONSTRAINT fk_relations_utilisateur_a
        FOREIGN KEY (utilisateur_a_id)
        REFERENCES utilisateurs(id_utilisateur)
        ON DELETE CASCADE,
    CONSTRAINT fk_relations_utilisateur_b
        FOREIGN KEY (utilisateur_b_id)
        REFERENCES utilisateurs(id_utilisateur)
        ON DELETE CASCADE,
    CONSTRAINT chk_relations_utilisateurs
        CHECK (utilisateur_a_id < utilisateur_b_id)
) ENGINE=InnoDB;

-- TABLE : encouragements
CREATE TABLE encouragements (
    id_encouragement BIGINT UNSIGNED AUTO_INCREMENT,
    id_objectif BIGINT UNSIGNED NOT NULL,
    id_auteur BIGINT UNSIGNED NOT NULL,
    message VARCHAR(280) NOT NULL,
    date_envoi DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_encouragement),
    CONSTRAINT fk_encouragements_objectifs
        FOREIGN KEY (id_objectif)
        REFERENCES objectifs(id_objectif)
        ON DELETE CASCADE,
    CONSTRAINT fk_encouragements_auteur
        FOREIGN KEY (id_auteur)
        REFERENCES utilisateurs(id_utilisateur)
        ON DELETE CASCADE
) ENGINE=InnoDB;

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
-- L'utilisateur A doit toujours avoir un identifiant inférieur à B.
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