-- ============================================================
-- Migration : table des modules optionnels du site
-- Date      : 2026-12-11
-- ID roadmap: P3-11 (modules activables par le super admin)
-- ============================================================
-- Objectif : permettre d'activer/désactiver des modules (configurateur
-- caméra, configurateur PC, blog, abonnements…) sans déploiement.
-- Les définitions (libellé, description, défaut) restent dans le code
-- (includes/modules.php) ; la base ne stocke que l'état par site.
-- ============================================================

CREATE TABLE IF NOT EXISTS `site_modules` (
  `code`        VARCHAR(64)  NOT NULL,
  `actif`       TINYINT(1)   NOT NULL DEFAULT 0,
  `config_json` JSON         NULL,
  `updated_at`  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Valeurs par défaut : les configurateurs sont volontairement désactivés
-- pour un nouveau site générique. Le super admin les active à l'installation.
INSERT INTO `site_modules` (`code`, `actif`) VALUES
  ('configurateur_camera', 0),
  ('configurateur_pc',     0),
  ('diagnostic',           0),
  ('abonnements',          0),
  ('applications',         0),
  ('blog',                 1),
  ('avis_clients',         1),
  ('comparateur',          0),
  ('promotions',           1),
  ('popups',               1),
  ('services',             1),
  ('whatsapp',             1)
ON DUPLICATE KEY UPDATE `code` = VALUES(`code`);
