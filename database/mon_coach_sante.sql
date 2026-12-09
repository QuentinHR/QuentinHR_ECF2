
-- MON COACH SANTE

-- Script de création de la base de données

CREATE DATABASE IF NOT EXISTS mon_coach_sante
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE mon_coach_sante;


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
        CHECK (
            taille_reference IS NULL
            OR taille_reference BETWEEN 0.50 AND 2.50
        )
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

    UNIQUE KEY uq_mesures_utilisateur_date
        (id_utilisateur, date_de_mesure),

    CONSTRAINT fk_mesures_utilisateurs
        FOREIGN KEY (id_utilisateur)
        REFERENCES utilisateurs(id_utilisateur)
        ON DELETE CASCADE,

    CONSTRAINT chk_mesures_poids
        CHECK (poids BETWEEN 20 AND 350),

    CONSTRAINT chk_mesures_taille
        CHECK (taille BETWEEN 0.50 AND 2.50)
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
    statut ENUM(
        'en_cours',
        'atteint',
        'expire',
        'abandonne'
    ) NOT NULL DEFAULT 'en_cours',
    est_partage BOOLEAN NOT NULL DEFAULT FALSE,

    PRIMARY KEY (id_objectif),

    CONSTRAINT fk_objectifs_utilisateurs
        FOREIGN KEY (id_utilisateur)
        REFERENCES utilisateurs(id_utilisateur)
        ON DELETE CASCADE,

    CONSTRAINT chk_objectifs_dates
        CHECK (date_echeance >= date_debut)
) ENGINE=InnoDB;


-- TABLE : invitations

CREATE TABLE invitations (
    id_invitation BIGINT UNSIGNED AUTO_INCREMENT,
    expediteur_id BIGINT UNSIGNED NOT NULL,
    destinataire_id BIGINT UNSIGNED NOT NULL,
    type_lien ENUM('famille', 'ami') NOT NULL,
    date_envoi DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    date_expiration DATETIME NOT NULL,
    statut ENUM(
        'en_attente',
        'acceptee',
        'refusee',
        'expiree'
    ) NOT NULL DEFAULT 'en_attente',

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
    niveau_a_vers_b ENUM(
        'aucun',
        'objectifs',
        'tendance',
        'complet'
    ) NOT NULL DEFAULT 'aucun',
    niveau_b_vers_a ENUM(
        'aucun',
        'objectifs',
        'tendance',
        'complet'
    ) NOT NULL DEFAULT 'aucun',
    date_creation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    type_lien ENUM('famille', 'ami') NOT NULL,

    PRIMARY KEY (id_relation),

    UNIQUE KEY uq_relations_utilisateurs
        (utilisateur_a_id, utilisateur_b_id),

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