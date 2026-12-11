-- ============================================================
-- Mode d'affichage du menu principal du site (header public)
--
-- nav_layout : classique | compact | burger | vertical
-- Réglable depuis Administration > Paramètres généraux.
-- ============================================================

ALTER TABLE site_configuration
    ADD COLUMN IF NOT EXISTS nav_layout VARCHAR(20) NOT NULL DEFAULT 'classique';
