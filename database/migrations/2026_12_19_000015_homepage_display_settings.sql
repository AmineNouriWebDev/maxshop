-- =============================================================================
-- 2026_12_19_000015_homepage_display_settings.sql
-- Réglages globaux d'affichage de la page d'accueil, portés par le thème actif.
--
-- Objectif : centraliser dans le Thème Manager le rythme vertical des blocs,
-- la largeur du conteneur, l'animation d'apparition et l'affichage des
-- séparateurs. Le front lit ces colonnes avec des valeurs par défaut sûres :
-- un thème existant reste compatible avant migration.
-- =============================================================================

ALTER TABLE `site_theme`
    ADD COLUMN IF NOT EXISTS `home_spacing`   VARCHAR(12) NOT NULL DEFAULT 'compact' AFTER `dark_text_secondary`,
    ADD COLUMN IF NOT EXISTS `home_container` VARCHAR(12) NOT NULL DEFAULT 'wide'    AFTER `home_spacing`,
    ADD COLUMN IF NOT EXISTS `home_anim`      VARCHAR(12) NOT NULL DEFAULT 'slide'   AFTER `home_container`,
    ADD COLUMN IF NOT EXISTS `home_dividers`  TINYINT(1) NOT NULL DEFAULT 0          AFTER `home_anim`;
