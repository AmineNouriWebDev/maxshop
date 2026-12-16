-- ============================================================
-- Tables manquantes : points_forts et recherches
--
-- Ces deux tables n'existent pas dans la base (héritage d'un autre
-- environnement) : leurs pages admin mouraient sur une erreur SQL
-- en plein milieu de la page (executeRequete -> die). Schémas
-- déduits des formulaires et fonctions existantes.
-- ============================================================

CREATE TABLE IF NOT EXISTS points_forts (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    titre        VARCHAR(255) NOT NULL DEFAULT '',
    ordre        INT NOT NULL DEFAULT 0,
    photo        VARCHAR(255) NULL,
    etat         ENUM('0', '1') NOT NULL DEFAULT '1',
    datecreation VARCHAR(25) NULL,
    auteur       INT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS recherches (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    `ville/commune` VARCHAR(255) NULL,
    `date`         VARCHAR(25) NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
