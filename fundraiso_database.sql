-- ================================================================
--  FUNDRAISO – Base de données complète v2
--  Serveur : XAMPP (MySQL 5.7+ / MariaDB 10.3+)
--  Encodage : utf8mb4
--  Note : Les visiteurs n'ont PAS besoin de compte pour demander
--         un prêt. L'admin reçoit un e-mail à chaque soumission.
-- ================================================================

-- Supprimer et recréer la base proprement
DROP DATABASE IF EXISTS `fundraiso_db`;
CREATE DATABASE `fundraiso_db`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `fundraiso_db`;

-- ----------------------------------------------------------------
-- 1. TABLE : admins
--    Comptes administrateurs qui gèrent les dossiers via le back-office
-- ----------------------------------------------------------------
CREATE TABLE `admins` (
  `id`           INT          NOT NULL AUTO_INCREMENT,
  `nom`          VARCHAR(100) NOT NULL,
  `prenom`       VARCHAR(100) NOT NULL,
  `email`        VARCHAR(150) NOT NULL UNIQUE,
  `mot_de_passe` VARCHAR(255) NOT NULL COMMENT 'Hash bcrypt',
  `role`         ENUM('super_admin','admin') NOT NULL DEFAULT 'admin',
  `actif`        TINYINT(1)   NOT NULL DEFAULT 1,
  `derniere_connexion` TIMESTAMP NULL DEFAULT NULL,
  `created_at`   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Admin par défaut  (mot de passe : Admin@Fundraiso2024 — à changer !)
INSERT INTO `admins` (`nom`, `prenom`, `email`, `mot_de_passe`, `role`)
VALUES (
  'Admin', 'Fundraiso',
  'admin@fundraiso.com',
  '$2y$12$eImiTXuWVxfM37uY4JANjOekYqRk9dCTFKE2v/9JTGaS5eFQoJCLm',
  'super_admin'
);

-- ----------------------------------------------------------------
-- 2. TABLE : parametres
--    Configuration globale (taux, e-mail admin, etc.)
-- ----------------------------------------------------------------
CREATE TABLE `parametres` (
  `cle`    VARCHAR(100) NOT NULL,
  `valeur` TEXT         NOT NULL,
  `label`  VARCHAR(200) DEFAULT NULL COMMENT 'Description lisible',
  PRIMARY KEY (`cle`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `parametres` (`cle`, `valeur`, `label`) VALUES
  ('taux_interet_annuel',  '2',                        'Taux d\'intérêt annuel fixe (%)'),
  ('email_admin',          'admin@fundraiso.com',       'Adresse e-mail de notification admin'),
  ('email_expediteur',     'noreply@fundraiso.com',     'Adresse expéditeur des e-mails auto'),
  ('nom_site',             'Fundraiso',                 'Nom du site'),
  ('montant_min_pret',     '500',                       'Montant minimum de prêt (€)'),
  ('montant_max_pret',     '500000',                    'Montant maximum de prêt (€)'),
  ('duree_min_mois',       '6',                         'Durée minimum (mois)'),
  ('duree_max_mois',       '120',                       'Durée maximum (mois)'),
  ('notifications_actives','1',                         '1 = envoyer e-mails admin, 0 = désactivé');

-- ----------------------------------------------------------------
-- 3. TABLE : demandes_pret
--    Formulaire de demande soumis SANS compte utilisateur.
--    Toutes les infos du demandeur sont stockées ici directement.
-- ----------------------------------------------------------------
CREATE TABLE `demandes_pret` (
  `id`                  INT            NOT NULL AUTO_INCREMENT,

  -- Identifiant dossier lisible
  `numero_dossier`      VARCHAR(30)    NOT NULL UNIQUE COMMENT 'Ex: FND-2024-000001',

  -- ── Informations personnelles ──────────────────────────────
  `type_demandeur`      ENUM('particulier','entreprise') NOT NULL DEFAULT 'particulier',
  `nom_entreprise`      VARCHAR(200)   DEFAULT NULL COMMENT 'Rempli si entreprise',
  `nom`                 VARCHAR(100)   NOT NULL,
  `prenom`              VARCHAR(100)   NOT NULL,
  `email`               VARCHAR(150)   NOT NULL,
  `telephone`           VARCHAR(30)    NOT NULL,
  `adresse`             VARCHAR(255)   NOT NULL,
  `ville`               VARCHAR(100)   NOT NULL,
  `pays`                VARCHAR(100)   NOT NULL,
  `code_postal`         VARCHAR(20)    NOT NULL,
  `profession`          VARCHAR(150)   NOT NULL,
  `revenu_mensuel`      DECIMAL(15,2)  NOT NULL DEFAULT 0.00,

  -- ── Informations bancaires ─────────────────────────────────
  `numero_compte`       VARCHAR(150)   NOT NULL COMMENT 'Compte récepteur des fonds',
  `nom_banque`          VARCHAR(150)   DEFAULT NULL,
  `iban`                VARCHAR(50)    DEFAULT NULL,
  `swift_bic`           VARCHAR(20)    DEFAULT NULL,

  -- ── Détails du prêt demandé ────────────────────────────────
  `montant_demande`     DECIMAL(15,2)  NOT NULL,
  `duree_mois`          INT            NOT NULL,
  `taux_interet`        DECIMAL(5,2)   NOT NULL DEFAULT 2.00 COMMENT 'Taux au moment de la soumission',
  `objet_pret`          TEXT           NOT NULL COMMENT 'Motif de la demande',

  -- ── Champs calculés (mis à jour à la soumission) ──────────
  `montant_interet`     DECIMAL(15,2)  NOT NULL DEFAULT 0.00,
  `montant_total`       DECIMAL(15,2)  NOT NULL DEFAULT 0.00,
  `mensualite`          DECIMAL(15,2)  NOT NULL DEFAULT 0.00,

  -- ── Documents joints ──────────────────────────────────────
  `fichier_cni_recto`   VARCHAR(500)   DEFAULT NULL,
  `fichier_cni_verso`   VARCHAR(500)   DEFAULT NULL,
  `fichier_photo`       VARCHAR(500)   DEFAULT NULL,

  -- ── Gestion du dossier ────────────────────────────────────
  `statut`              ENUM(
                          'en_attente',
                          'en_cours_examen',
                          'approuve',
                          'refuse',
                          'decaisse',
                          'cloture'
                        ) NOT NULL DEFAULT 'en_attente',
  `commentaire_admin`   TEXT           DEFAULT NULL,
  `admin_id`            INT            DEFAULT NULL,

  -- ── Consentement & traçabilité ────────────────────────────
  `ip_soumission`       VARCHAR(45)    DEFAULT NULL,
  `consentement`        TINYINT(1)     NOT NULL DEFAULT 0 COMMENT 'Case CGU cochée',
  `notification_envoyee` TINYINT(1)   NOT NULL DEFAULT 0 COMMENT '1 = email admin envoyé',

  -- ── Horodatages ───────────────────────────────────────────
  `date_soumission`     TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `date_examen`         TIMESTAMP      NULL DEFAULT NULL,
  `date_decision`       TIMESTAMP      NULL DEFAULT NULL,
  `date_decaissement`   TIMESTAMP      NULL DEFAULT NULL,
  `updated_at`          TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP
                        ON UPDATE CURRENT_TIMESTAMP,

  PRIMARY KEY (`id`),
  INDEX `idx_statut`          (`statut`),
  INDEX `idx_email`           (`email`),
  INDEX `idx_numero_dossier`  (`numero_dossier`),
  INDEX `idx_admin`           (`admin_id`),
  INDEX `idx_date_soumission` (`date_soumission`),

  CONSTRAINT `fk_dp_admin`
    FOREIGN KEY (`admin_id`) REFERENCES `admins`(`id`)
    ON DELETE SET NULL ON UPDATE CASCADE

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------
-- 4. TABLE : contacts
--    Messages du formulaire de contact.
--    L'admin reçoit également un e-mail à chaque soumission.
-- ----------------------------------------------------------------
CREATE TABLE `contacts` (
  `id`                   INT          NOT NULL AUTO_INCREMENT,
  `nom`                  VARCHAR(150) NOT NULL,
  `email`                VARCHAR(150) NOT NULL,
  `telephone`            VARCHAR(30)  DEFAULT NULL,
  `sujet`                VARCHAR(255) NOT NULL,
  `message`              TEXT         NOT NULL,
  `lu`                   TINYINT(1)   NOT NULL DEFAULT 0  COMMENT '0 = non lu, 1 = lu',
  `repondu`              TINYINT(1)   NOT NULL DEFAULT 0  COMMENT '0 = non répondu',
  `reponse_admin`        TEXT         DEFAULT NULL,
  `date_reponse`         TIMESTAMP    NULL DEFAULT NULL,
  `admin_id`             INT          DEFAULT NULL,
  `ip_address`           VARCHAR(45)  DEFAULT NULL,
  `notification_envoyee` TINYINT(1)   NOT NULL DEFAULT 0,
  `created_at`           TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,

  PRIMARY KEY (`id`),
  INDEX `idx_lu`      (`lu`),
  INDEX `idx_repondu` (`repondu`),

  CONSTRAINT `fk_contact_admin`
    FOREIGN KEY (`admin_id`) REFERENCES `admins`(`id`)
    ON DELETE SET NULL ON UPDATE CASCADE

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------
-- 5. TABLE : notifications_email
--    Journal de tous les e-mails envoyés (débogage & audit)
-- ----------------------------------------------------------------
CREATE TABLE `notifications_email` (
  `id`           INT          NOT NULL AUTO_INCREMENT,
  `destinataire` VARCHAR(150) NOT NULL,
  `sujet`        VARCHAR(255) NOT NULL,
  `corps`        TEXT         NOT NULL,
  `type`         ENUM(
                   'nouvelle_demande',
                   'contact',
                   'statut_change',
                   'confirmation_demandeur',
                   'autre'
                 ) NOT NULL DEFAULT 'autre',
  `reference_id` INT          DEFAULT NULL COMMENT 'ID demande ou contact',
  `statut`       ENUM('envoye','echec','en_attente') NOT NULL DEFAULT 'en_attente',
  `erreur`       TEXT         DEFAULT NULL,
  `envoye_le`    TIMESTAMP    NULL DEFAULT NULL,
  `created_at`   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,

  PRIMARY KEY (`id`),
  INDEX `idx_statut_mail` (`statut`),
  INDEX `idx_type`        (`type`)

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------
-- 6. TABLE : historique_statuts
--    Trace chaque changement de statut d'un dossier
-- ----------------------------------------------------------------
CREATE TABLE `historique_statuts` (
  `id`           INT          NOT NULL AUTO_INCREMENT,
  `demande_id`   INT          NOT NULL,
  `ancien_statut` VARCHAR(50) DEFAULT NULL,
  `nouveau_statut` VARCHAR(50) NOT NULL,
  `commentaire`  TEXT         DEFAULT NULL,
  `admin_id`     INT          DEFAULT NULL,
  `created_at`   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,

  PRIMARY KEY (`id`),
  INDEX `idx_demande_hist` (`demande_id`),

  CONSTRAINT `fk_hist_demande`
    FOREIGN KEY (`demande_id`) REFERENCES `demandes_pret`(`id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_hist_admin`
    FOREIGN KEY (`admin_id`) REFERENCES `admins`(`id`)
    ON DELETE SET NULL ON UPDATE CASCADE

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------
-- 7. TABLE : langues
-- ----------------------------------------------------------------
CREATE TABLE `langues` (
  `code`   VARCHAR(5)  NOT NULL,
  `libelle` VARCHAR(50) NOT NULL,
  `actif`  TINYINT(1)  NOT NULL DEFAULT 1,
  PRIMARY KEY (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `langues` (`code`, `libelle`) VALUES
  ('en', 'English'),
  ('it', 'Italiano'),
  ('de', 'Deutsch'),
  ('hr', 'Hrvatski'),
  ('es', 'Español');

-- ----------------------------------------------------------------
-- 8. TABLE : logs_activite
--    Trace les actions importantes dans le back-office
-- ----------------------------------------------------------------
CREATE TABLE `logs_activite` (
  `id`          INT          NOT NULL AUTO_INCREMENT,
  `admin_id`    INT          DEFAULT NULL,
  `action`      VARCHAR(255) NOT NULL,
  `details`     TEXT         DEFAULT NULL,
  `ip_address`  VARCHAR(45)  DEFAULT NULL,
  `created_at`  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,

  PRIMARY KEY (`id`),
  INDEX `idx_admin_log` (`admin_id`)

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------
-- 9. PROCÉDURE : générer le numéro de dossier automatiquement
-- ----------------------------------------------------------------
DELIMITER $$

CREATE PROCEDURE `generer_numero_dossier`(OUT p_numero VARCHAR(30))
BEGIN
  DECLARE v_annee   CHAR(4);
  DECLARE v_seq     INT;
  SET v_annee = YEAR(CURDATE());
  SELECT IFNULL(MAX(CAST(SUBSTRING_INDEX(numero_dossier, '-', -1) AS UNSIGNED)), 0) + 1
    INTO v_seq
    FROM demandes_pret
   WHERE numero_dossier LIKE CONCAT('FND-', v_annee, '-%');
  SET p_numero = CONCAT('FND-', v_annee, '-', LPAD(v_seq, 6, '0'));
END$$

DELIMITER ;

-- ----------------------------------------------------------------
-- 10. TRIGGER : numéro de dossier automatique à l'insertion
-- ----------------------------------------------------------------
DELIMITER $$

CREATE TRIGGER `before_insert_demande`
BEFORE INSERT ON `demandes_pret`
FOR EACH ROW
BEGIN
  DECLARE v_num VARCHAR(30);
  IF NEW.numero_dossier IS NULL OR NEW.numero_dossier = '' THEN
    CALL generer_numero_dossier(v_num);
    SET NEW.numero_dossier = v_num;
  END IF;
  -- Calcul automatique des montants au taux 2%
  SET NEW.montant_interet = ROUND(NEW.montant_demande * (NEW.taux_interet / 100) * (NEW.duree_mois / 12), 2);
  SET NEW.montant_total   = ROUND(NEW.montant_demande + NEW.montant_interet, 2);
  SET NEW.mensualite      = ROUND(NEW.montant_total / NEW.duree_mois, 2);
END$$

DELIMITER ;

-- ----------------------------------------------------------------
-- 11. TRIGGER : historique automatique sur changement de statut
-- ----------------------------------------------------------------
DELIMITER $$

CREATE TRIGGER `after_update_statut_demande`
AFTER UPDATE ON `demandes_pret`
FOR EACH ROW
BEGIN
  IF OLD.statut <> NEW.statut THEN
    INSERT INTO `historique_statuts`
      (`demande_id`, `ancien_statut`, `nouveau_statut`, `admin_id`)
    VALUES
      (NEW.id, OLD.statut, NEW.statut, NEW.admin_id);
  END IF;
END$$

DELIMITER ;

-- ================================================================
-- FIN DU SCRIPT — Base de données FUNDRAISO v2
-- Résumé des tables :
--   admins               → comptes back-office
--   parametres           → config globale (taux, email admin…)
--   demandes_pret        → dossiers de prêt sans compte requis
--   contacts             → messages formulaire de contact
--   notifications_email  → journal des e-mails envoyés
--   historique_statuts   → audit des changements de statut
--   langues              → langues disponibles (en/it/de/hr/es)
--   logs_activite        → journal back-office
-- ================================================================
